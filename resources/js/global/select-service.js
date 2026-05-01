$(document).ready(function () {
    let selectedMeetingTimes = {};
    let currentConsultantAvailability = { unavailable_days: [], unavailable_times: [] };
    const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const config = window.visaVerseConfig;
    let elements, stripe;

    let purchaseState = config.purchaseState || {
        current_tab: config.startTab,
        consultants: null,
        consultantsname: null,
        child_service: null,
        coupon_code: null,
        discount: null,
        delivery_details: {},
        dependency_data: {},
        meeting_times: {},
        uploaded_files: [],
        services: []
    };

    let currentTab = parseInt(config.startTab, 10);

    function getSelectedServiceIds() {
        const selectedChildServices = document.querySelectorAll('.child-service-item.selected');
        if (selectedChildServices.length > 0) {
            return Array.from(selectedChildServices)
                .map(service => service.getAttribute('data-service-id'))
                .filter(id => id !== null);
        }
        const selectedCards = [
            ...document.querySelectorAll('.selected-service-container .service-card.selected'),
            ...document.querySelectorAll('.selected-service-container .service-card.seleted'),
            ...document.querySelectorAll('.select-service-container .service-card.selected')
        ];
        return Array.from(selectedCards)
            .map(card => card.getAttribute('data-key'))
            .filter(id => id !== null);
    }

    function getSelectedParentServiceIds() {
        const selectedCards = [
            ...document.querySelectorAll('.selected-service-container .service-card.selected'),
            ...document.querySelectorAll('.selected-service-container .service-card.seleted'),
            ...document.querySelectorAll('.select-service-container .service-card.selected')
        ];
        return Array.from(selectedCards)
            .map(card => card.getAttribute('data-key'))
            .filter(id => id !== null);
    }

    function updateTab1() {
        const selectedServicesContainer = $('.selected-service-container');
        if (purchaseState.services && purchaseState.services.length > 0) {
            selectedServicesContainer.addClass('active');

            // Check if we need to select a sub-service
            const isSubServiceType = $('.selected-service-container .service-card').first().data('service-type') === 'sub-service';

            console.log('isSubServiceType:', isSubServiceType);

            if (isSubServiceType) {
                // For sub-service type, ensure a sub-service is selected before allowing continue
                // AND show the sub-service container
                $('.sub-service-items-tab1').removeClass('hidden');
                // Also ensure the #sub-services-container inside Tab 1 is visible
                // (it may have been hidden by Tab 2's logic)
                $('.sub-service-items-tab1 #sub-services-container').removeClass('hidden');
                // Ensure items inside are visible and not hidden by other tabs
                $('.sub-service-items-tab1 .child-service-item').removeClass('hidden').show();

                // Check if a child service is selected
                if ($('.child-service-item.selected').length > 0) {
                    $('.continue-btn').show();
                } else {
                    $('.continue-btn').hide();
                }
            } else {
                $('.sub-service-items-tab1').addClass('hidden');
                $('.continue-btn').show();
            }

            $('.empty-state').hide();
            $('.btn-primary[href="/immigration-services"]').hide();
        } else {
            selectedServicesContainer.removeClass('active');
            $('.sub-service-items-tab1').addClass('hidden');
            $('.continue-btn').hide();
            $('.empty-state').show();
            $('.btn-primary[href="/immigration-services"]').show();
        }
    }

    //
    function updateTab2() {
        // const emptyText = document.querySelector('[data-tab="2"] .empty-text');
        // const continueButton = document.querySelector('[data-tab="2"] .empty-text .continue-btn[disabled]');
        // console.log('updateTab2 called');
        // Hide sub-services if no RCIC consultant is selected
        if ($('.rcic-consultant-card')) {
            // console.log('No consultant selected');
            const selectedServiceIds = getSelectedParentServiceIds();
            // console.log('selectedServiceIds:', selectedServiceIds);

            $('.rcic-consultant-card').each(function () {
                const rcicServiceIds = $(this).data('service-id').toString().split(',');
                let shouldShow = false;

                // Check if any of the selected service IDs match any of the consultant's service IDs
                const isSubServiceType = $('.selected-service-container .service-card').first().data('service-type') === 'sub-service';

                if (isSubServiceType) {
                    // For sub-service type, filter based on the SELECTED CHILD SERVICE
                    // We need to check if the consultant has the child service ID in their data-service-id
                    const selectedChildServiceId = purchaseState.child_service;
                    if (selectedChildServiceId && rcicServiceIds.includes(String(selectedChildServiceId))) {
                        shouldShow = true;
                    }
                } else {
                    // Normal behavior: Filter by parent service ID
                    selectedServiceIds.forEach(selectedId => {
                        if (rcicServiceIds.includes(selectedId)) {
                            shouldShow = true;
                        }
                    });
                }


                if (shouldShow) {
                    $(this).removeClass('hidden');
                } else {
                    $(this).addClass('hidden');
                }
            });

            const emptyText = $('[data-tab="2"] .empty-text');
            const continueButton = $('[data-tab="2"] .continue-btn');

            // console.log(emptyText, continueButton)
            // Auto-select if only one RCIC card is visible and none is selected
            const visibleConsultants = $('.rcic-consultant-card:not(.hidden)');
            const selectedConsultants = $('.rcic-consultant-card.selected');

            if (visibleConsultants.length === 1) {
                // Automatically select the single visible consultant
                const singleConsultant = visibleConsultants.first();
                if (!singleConsultant.hasClass('selected')) {
                    $('.rcic-consultant-card').removeClass('selected');
                    singleConsultant.addClass('selected');
                    purchaseState.consultants = singleConsultant.data('consultant-key');
                    purchaseState.consultantsname = singleConsultant.data('consultant-name');
                    $('#sub-services-container').removeClass('hidden');

                    saveState();
                    updateSummaryDisplay();
                }
            }

            const parentid = getSelectedParentServiceIds();
            const requiresConsultation = parentid.some(id => ['15', '16', '17', '74', '76'].includes(id));

            if (
                requiresConsultation &&
                (!purchaseState.meeting_times[purchaseState.consultants] || $('.edit-meeting-btn').hasClass('active')) &&
                !window.suppressCalendarOnce
            ) {
                $('#selected-times-container').toggleClass('hidden', !purchaseState.meeting_times || Object.keys(purchaseState.meeting_times).length === 0);
                // $('#calendar-container').removeClass('hidden');
                initTimeSelection(purchaseState.consultants, purchaseState.consultantsname);
                updateMeetingTimesDisplay();
            } else {
                $('#calendar-container').addClass('hidden');
            }

            // Reset one-time suppression flag if it was set
            if (window.suppressCalendarOnce) {
                window.suppressCalendarOnce = false;
            }

            const selectedConsultantsCount = $('.rcic-consultant-card.selected').length;
            if (selectedConsultantsCount >= 1) {
                $('.child-service-item').not('.selected').removeClass('hidden');
                $('#sub-services-container').removeClass('hidden');
                $('[data-tab="2"] .empty-text').addClass('hidden');

                const showingConsultantId = $('.rcic-consultant-card:not(.hidden)').first().data('consultant-key');
                const isConsultant34 = Number(showingConsultantId) === 34;

                const hasSavedMeeting = !!(purchaseState.meeting_times && purchaseState.consultants && purchaseState.meeting_times[purchaseState.consultants]);
                
                if (isConsultant34) {
                    // Force hide continue button and show Browse Services if consultant 34 is showing
                    $('[data-tab="2"] .continue-btn').addClass('hidden disabled').attr('disabled', true).hide();
                    $('.btn-primary[href="/immigration-services"]').show().removeClass('hidden');
                } else if (requiresConsultation && !hasSavedMeeting) {
                    // Timeslot required but not saved yet: hide/disable Continue
                    $('[data-tab="2"] .continue-btn').addClass('hidden disabled').attr('disabled', true).hide();
                    $('.btn-primary[href="/immigration-services"]').hide().addClass('hidden');
                } else {
                    // Either not required or already saved: allow Continue
                    $('[data-tab="2"] .continue-btn').removeClass('hidden disabled').removeAttr('disabled').show();
                    $('.btn-primary[href="/immigration-services"]').hide().addClass('hidden');
                }
            } else {
                $('#sub-services-container').addClass('hidden');
                $('.btn-primary[href="/immigration-services"]').hide().addClass('hidden');
            }

            const selectedConsultant = $('.rcic-consultant-card.selected').data('consultant-key');

            $('.child-service-item').not('.sub-service-items-tab1 .child-service-item').each(function () {
                const serviceConsultantId = $(this).data('member-id');
                const serviceConsultantIds = String(serviceConsultantId).split(',').map(Number);
                if (serviceConsultantIds.includes(Number(selectedConsultant))) {
                    $(this).show(); 
                } else {
                    $(this).hide(); 
                }
            });
        }
    }

    function updateTab3() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('.selected-rcic-info').toggleClass('hidden', !purchaseState.consultants);
        if (purchaseState.consultants) {
            // Clear existing content first
            $('.selected-rcic-info').empty();

            // Check if card already exists
            if (!$('.selected-rcic-info').find(`.rcic-consultant-card[data-consultant-key="${purchaseState.consultants}"]`).length) {
                const selectedConsultantCard = $(`.rcic-consultant-card[data-consultant-key="${purchaseState.consultants}"]`).clone();
                $('.selected-rcic-info').append(selectedConsultantCard);
                selectedConsultantCard.addClass('selected');
            }
        } else {
            $('.selected-rcic-info').empty().text('No consultant selected');
        }

        $('.child-service-item').not('.selected').addClass('hidden');
        if (purchaseState.child_service) {

            $(`.child-service-item[data-service-id="${purchaseState.child_service}"]`).addClass('selected').removeClass('hidden');

            // Toggle custom form visibility
            const childId = purchaseState.child_service;
            const specificForm = $(`#sub-service-form-${childId}`);

            // Hide all specific forms and the generic one first
            $('.sub-service-specific-form').addClass('hidden');
            $('#sub-service-form-generic').addClass('hidden');

            if (specificForm.length) {
                specificForm.removeClass('hidden');
            } else {
                $('#sub-service-form-generic').removeClass('hidden');
            }
        }

        const parentServiceIds = getSelectedParentServiceIds().map(String);
        // Show the continue button if any of the required parent IDs are selected
        const requiredIds = ['13', '14', '16', '26', '28'];
        const hasRequiredId = parentServiceIds.some(id => requiredIds.includes(id));
        if (hasRequiredId) {

            $('[data-tab="3"] .continue-btn').removeClass('hidden');
        } else {
            $('[data-tab="3"] .continue-btn').addClass('hidden');
        }

        $('#selected-times-container').toggleClass('hidden', !purchaseState.meeting_times || Object.keys(purchaseState.meeting_times).length === 0);
        if (
            purchaseState.consultants &&
            currentTab === 3 &&
            (!purchaseState.meeting_times[purchaseState.consultants] || $('.edit-meeting-btn').hasClass('active')) &&
            !window.suppressCalendarOnce
        ) {
            $('#calendar-container').removeClass('hidden');
            initTimeSelection(purchaseState.consultants, purchaseState.consultantsname);
        } else {
            $('[data-tab="3"] .continue-btn').removeClass('hidden');
            $('#calendar-container').addClass('hidden');
        }


        updateMeetingTimesDisplay();

        // Reset one-time suppression flag if it was set
        if (window.suppressCalendarOnce) {
            window.suppressCalendarOnce = false;
        }
    }

    function updateTab4() {
        $('#summary-btn').removeAttr('disabled').removeClass('disabled hidden').text('Continue');
        const form = $('#delivery-details-form');
        Object.keys(purchaseState.delivery_details).forEach(key => {
            form.find(`[name="${key}"]`).val(purchaseState.delivery_details[key]);
        });

        // Restore dependency_data for service 28 (if present in purchaseState)
        if (purchaseState.dependency_data && purchaseState.dependency_data['28'] && purchaseState.dependency_data['28'].form !== undefined) {
            $('select[name="service_28_form"]').val(purchaseState.dependency_data['28'].form);
        } else {
            // If not present, initialize structure
            if (!purchaseState.dependency_data) {
                purchaseState.dependency_data = {};
            }
            if (!purchaseState.dependency_data['28']) {
                purchaseState.dependency_data['28'] = {};
            }
        }

        // On every update, sync the current select value to purchaseState
        const service28FormValue = $('select[name="service_28_form"]').val();
        purchaseState.dependency_data['28'].form = service28FormValue;

        saveState();
    }


    function updateTab5() {
        if (currentTab === 5) {
            // Disable confirm button initially when entering payment tab
            const summaryBtn = document.getElementById("summary-btn");
            if (summaryBtn) {
                summaryBtn.disabled = true;
                summaryBtn.textContent = "Initializing...";
            }

            // Only initialize payment elements if we haven't already processed this tab
            if (!window.paymentTabInitialized) {

                initializePaymentElements(config);
                window.paymentTabInitialized = true;
            } else {

            }
        }
    }

    function updateMeetingTimesDisplay() {
        const selectedTimesList = $('#selected-times-list');
        selectedTimesList.empty();
        if (purchaseState.meeting_times && Object.keys(purchaseState.meeting_times).length > 0) {
            Object.entries(purchaseState.meeting_times).forEach(([consultantId, meetingData]) => {
                selectedTimesList.append(`
                   
                    <div class="meeting-confirmation"
                                                        data-consultant-id="{{ $consultantId }}"
                                                        data-consultant-time="{{ $meetingData['timeConsultant'] ?? '' }}">
                                                        <div class="meeting-confirmation-inner">
                                                            <div>
                                                                <p class="confirmation-title">Meeting Scheduled!</p>
                                                                <p class="confirmation-description">With
                                                                    <span>${meetingData.name}</span>
                                                                    <br>
                                                                   ${meetingData.time} (your time zone: ${userTimezone})
                                                                </p>
                                                               
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                `);
            });
        } else {
            selectedTimesList.html('<p class="empty-state">No meeting times selected yet.</p>');
        }
    }

    function updateSummaryDisplay() {
        const summaryContainer = $('.service-summary');
        if (!summaryContainer.length) return;

        $('.consultant-section').toggleClass('hidden', !purchaseState.consultants);
        $('.selected-rcic-info').toggleClass('hidden', !purchaseState.consultants);
        if (purchaseState.consultants) {
            $('.consultant-name').text(purchaseState.consultantsname || 'Not selected');
        } else {
            $('.consultant-name').text('Not selected');
        }

        $('.selected-items-summary-list').empty();

        let subtotal = 0;
        if (purchaseState.services && purchaseState.services.length > 0) {
            purchaseState.services.forEach(serviceId => {
                const serviceElement = $(`.child-service-item.selected[data-parent-service-id="${serviceId}"]`).first();

                if (serviceElement.length) {
                    let serviceName = serviceElement.find('.service-name').text().trim();

                    const servicePriceText = serviceElement.find('.service-price').text().replace('$', '').trim() || '0';
                    const servicePrice = parseFloat(servicePriceText) || 0;

                    $('.selected-items-summary-list').append(`
                        <div class="item flex justify-between">
                            <span class="title">${serviceName || 'Service'}</span>
                            <span class="price">$${servicePrice.toFixed(2)}</span>
                        </div>
                    `);
                    subtotal += servicePrice;
                }
            });
            $('.services-section').removeClass('hidden');
        } else {
            $('.services-section').addClass('hidden');
        }

        const taxRateElement = $('.tax');
        const taxRate = taxRateElement.length ? parseFloat(taxRateElement.text().match(/\d+(\.\d+)?/)[0]) / 100 : 0;
        const tax = subtotal * taxRate;
        let total = subtotal + tax;

        if (purchaseState.coupon_code && purchaseState.discount) {
            $('.coupon-discount-item').css('display', 'flex');
            $('.coupon-amount').text(`-$${parseFloat(purchaseState.discount).toFixed(2)}`);
            total -= parseFloat(purchaseState.discount);
        } else {
            $('.coupon-discount-item').css('display', 'none');
        }

        $('.sub-total-price').text(`$${subtotal.toFixed(2)}`);
        $('.tax-price').text(`$${tax.toFixed(2)}`);
        $('.total-price').text(`$${total.toFixed(2)}`);
    }

    function showTab(tabIndex) {
        $('.service-tab').removeClass('active').filter(`[data-tab="${tabIndex}"]`).addClass('active');
        $('.back-button-container').toggle(tabIndex > 1);
        currentTab = tabIndex;
        purchaseState.current_tab = tabIndex;
        saveState();

        if ($(`[data-tab="${tabIndex}"]`).data('class') === 'needs-summary') {
            $('.service-summary').removeClass('hidden');
            // updateSummaryDisplay();
        } else {
            $('.service-summary').addClass('hidden');
        }



        if (tabIndex === 1) updateTab1();
        if (tabIndex === 2) updateTab2();
        if (tabIndex === 3) updateTab3();
        if (tabIndex === 4) updateTab4();
        if (tabIndex === 5) updateTab5();
    }

    async function initializePaymentElements(config) {

        const paymentElementContainer = document.getElementById("payment-element");
        if (!paymentElementContainer) {
            console.error("Payment element container #payment-element not found.");
            return;
        }

        // Disable confirm button and show loading state while determining order type
        const summaryBtn = document.getElementById("summary-btn");
        if (summaryBtn) {
            summaryBtn.disabled = true;
            summaryBtn.textContent = "Initializing...";
        }

        // Show loading state in payment container
        paymentElementContainer.innerHTML = `
            <div style="text-align: center; padding: 40px 20px; background-color: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
                <div style="font-size: 32px; margin-bottom: 16px; animation: spin 1s linear infinite;">🔄</div>
                <h4 style="color: #495057; margin-bottom: 8px;">Initializing Payment System</h4>
                <p style="color: #6c757d; margin: 0; font-size: 14px;">Please wait while we determine your order type...</p>
                <style>
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            </div>
        `;

        // Set a timeout to prevent infinite loading
        const timeoutPromise = new Promise((_, reject) => {
            setTimeout(() => reject(new Error('Payment initialization timeout')), 30000); // 30 seconds
        });

        try {
            // Race between order type determination and timeout
            const orderType = await Promise.race([
                determineOrderType(config),
                timeoutPromise
            ]);



            if (orderType === 'free') {
                await initializeFreeOrder(config, paymentElementContainer);
            } else {
                await initializePaidOrder(config, paymentElementContainer);
            }
        } catch (error) {
            console.error('Error during payment initialization:', error);
            // Fallback to free order on any error
            await initializeFreeOrder(config, paymentElementContainer);
        }
    }

    async function determineOrderType(config) {
        // If no Stripe key, definitely free
        if (!config.stripePublicKey) {
            return 'free';
        }

        try {
            // Check with server to determine if payment is required
            const response = await fetch(config.routes.createPaymentIntent, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify({ services: getSelectedServiceIds().map(Number) })
            });

            if (!response.ok) {

                return 'free';
            }

            const { clientSecret } = await response.json();
            return clientSecret ? 'paid' : 'free';
        } catch (error) {
            console.error('Error determining order type:', error);
            return 'free'; // Default to free on error
        }
    }

    async function initializeFreeOrder(config, paymentElementContainer) {


        // Clear any existing payment elements
        elements = null;
        stripe = null;

        // Update payment container
        paymentElementContainer.innerHTML = `
            <div class="free-payment-success">
               <svg width="290" height="221" viewBox="0 0 290 221" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M39.7457 118.191C43.8218 122.267 47.8979 126.343 51.9741 130.419C56.5495 134.995 61.125 139.57 65.7006 144.146C68.9606 147.406 72.2206 150.666 75.4806 153.926C76.7473 155.192 78.0143 156.459 79.2815 157.727C83.4962 161.941 87.7109 166.156 91.9256 170.371C93.807 172.252 95.6884 174.133 97.5698 176.015C98.3482 176.793 99.3791 178.252 100.571 178.307C101.684 178.359 102.812 178.307 103.926 178.307H144.385C144.587 178.307 144.786 178.266 144.972 178.188C144.989 178.182 145.004 178.175 145.021 178.168C145.068 178.147 145.113 178.124 145.157 178.098C145.29 178.03 145.413 177.942 145.52 177.838C149.033 174.325 152.546 170.812 156.059 167.299C159.918 163.44 163.776 159.582 167.635 155.723L170.847 152.511L180.072 143.286C184.537 138.821 189.002 134.356 193.467 129.891L209.034 114.324L224.903 98.4552L239.209 84.1493C242.79 80.5677 246.372 76.9865 249.953 73.4054C251.699 71.6598 253.473 69.9383 255.192 68.1666C255.268 68.088 255.347 68.0115 255.424 67.9339C255.571 67.7959 255.687 67.6295 255.767 67.445C255.847 67.2604 255.889 67.0616 255.89 66.8605C255.891 66.8391 255.891 66.8179 255.892 66.7965C255.891 66.7774 255.892 66.7586 255.89 66.7398C255.889 66.5383 255.848 66.3389 255.768 66.154C255.688 65.969 255.571 65.8023 255.424 65.664C252.919 63.1591 250.414 60.654 247.909 58.1487C243.938 54.1773 239.967 50.2059 235.995 46.2344C235.076 45.3154 234.157 44.3962 233.238 43.4769C233.088 43.3422 232.919 43.2305 232.737 43.1454C232.721 43.1391 232.707 43.1323 232.692 43.1266C232.505 43.0479 232.305 43.0071 232.103 43.0066H189.107C188.823 43.0066 188.535 42.9918 188.251 43.0066C187.746 43.0389 187.275 43.2693 186.939 43.6475C186.354 44.2128 185.787 44.7987 185.212 45.3737C182.536 48.0505 179.859 50.7271 177.182 53.4037C173.107 57.4797 169.031 61.5555 164.955 65.6312C160.274 70.3122 155.593 74.9931 150.912 79.6739C146.429 84.1575 141.945 88.6412 137.461 93.125L126.898 103.688C125.418 105.168 123.937 106.649 122.457 108.129C121.206 106.879 119.955 105.628 118.704 104.377L108.056 93.729C106.326 91.9983 104.648 90.1809 102.849 88.5211C102.823 88.4978 102.8 88.4722 102.775 88.4479C102.626 88.3134 102.457 88.2017 102.275 88.1164C102.26 88.1102 102.245 88.1031 102.23 88.0974C102.043 88.0188 101.843 87.978 101.641 87.9774H58.4891C58.1661 87.9257 57.836 87.9408 57.5191 88.0218C57.2022 88.1027 56.9053 88.2478 56.6467 88.4481C55.533 89.445 54.5167 90.5781 53.4598 91.6349C51.1393 93.9557 48.8187 96.2763 46.4981 98.5967L34.6668 110.428L34.4601 110.635C34.165 110.939 34 111.346 34 111.77C34 112.194 34.165 112.601 34.4601 112.905L39.7457 118.191ZM88.103 105.39L88.1106 105.382C92.0812 101.412 96.0516 97.4411 100.022 93.4708L101.64 91.8528L104.77 94.9828C108.163 98.3761 111.556 101.769 114.949 105.162L121.321 111.534C123.798 114.01 126.275 116.487 128.751 118.964L137.97 128.182C139.7 129.913 141.378 131.73 143.177 133.39C143.203 133.413 143.226 133.439 143.251 133.463C143.389 133.61 143.555 133.726 143.739 133.806C143.924 133.886 144.123 133.928 144.324 133.928C144.346 133.93 144.367 133.929 144.389 133.93C144.407 133.929 144.426 133.93 144.445 133.929C144.646 133.928 144.845 133.887 145.03 133.807C145.215 133.727 145.382 133.61 145.521 133.463C146.303 132.68 147.086 131.898 147.869 131.115L154.251 124.733L154.259 124.725C157.404 121.58 160.549 118.435 163.694 115.289L163.71 115.273C167.545 111.439 171.38 107.604 175.215 103.768L175.24 103.744C179.433 99.5504 183.626 95.3571 187.82 91.1638L187.835 91.1484L200.512 78.4714C204.472 74.5114 208.433 70.551 212.393 66.5903C214.069 64.9145 215.745 63.2387 217.421 61.5629C219.096 59.8871 220.773 58.2108 222.449 56.5342C224.853 54.1301 227.258 51.7259 229.662 49.3216C230.468 48.5149 231.323 47.7296 232.132 46.9109C234.249 49.0277 236.366 51.1445 238.482 53.2615C242.454 57.2327 246.425 61.2041 250.397 65.1757L252.02 66.7985C251.188 67.6295 250.357 68.4606 249.526 69.2919L239.932 78.8859L226.366 92.4517L210.655 108.163C205.364 113.455 200.072 118.747 194.78 124.038L180.727 138.091L170.349 148.47C168.751 150.068 167.153 151.667 165.554 153.265C162.912 155.907 160.27 158.549 157.629 161.191L144.386 174.433L141.128 171.175L132.08 162.127L131.996 162.043L122.68 152.727C118.491 148.538 114.302 144.348 110.112 140.159L103.891 133.938C102.838 132.885 101.785 131.832 100.733 130.779C97.6978 127.745 94.6632 124.71 91.6286 121.675C89.2308 119.278 86.8329 116.88 84.4348 114.482C83.5377 113.585 82.6655 112.635 81.7535 111.74C83.87 109.623 85.9865 107.507 88.103 105.39Z" fill="#283AFF"/>
<path d="M30.4287 52.7285C30.2697 52.7285 30.1172 52.6653 30.0048 52.5529C29.8923 52.4404 29.8291 52.2879 29.8291 52.1289C29.8291 43.5479 27.8564 41.5752 19.2754 41.5752C19.1164 41.5752 18.9639 41.512 18.8514 41.3996C18.739 41.2871 18.6758 41.1346 18.6758 40.9756C18.6758 40.8166 18.739 40.664 18.8514 40.5516C18.9639 40.4391 19.1164 40.376 19.2754 40.376C27.8564 40.376 29.8291 38.4033 29.8291 29.8223C29.8291 29.6632 29.8923 29.5107 30.0047 29.3983C30.1172 29.2858 30.2697 29.2227 30.4287 29.2227C30.5877 29.2227 30.7403 29.2858 30.8527 29.3983C30.9651 29.5107 31.0283 29.6632 31.0283 29.8223C31.0283 38.4033 33.001 40.376 41.582 40.376C41.7411 40.376 41.8936 40.4391 42.006 40.5516C42.1185 40.664 42.1816 40.8166 42.1816 40.9756C42.1816 41.1346 42.1185 41.2871 42.006 41.3996C41.8936 41.512 41.7411 41.5752 41.582 41.5752C33.001 41.5752 31.0283 43.5479 31.0283 52.1289C31.0283 52.2879 30.9651 52.4404 30.8527 52.5529C30.7402 52.6653 30.5877 52.7285 30.4287 52.7285ZM25.2402 40.9756C26.5177 41.2383 27.6901 41.8698 28.6123 42.792C29.5345 43.7142 30.166 44.8866 30.4287 46.1641C30.6914 44.8866 31.3229 43.7142 32.2451 42.792C33.1673 41.8698 34.3397 41.2383 35.6172 40.9756C34.3397 40.7129 33.1673 40.0814 32.2451 39.1592C31.3229 38.237 30.6914 37.0646 30.4287 35.7871C30.166 37.0646 29.5345 38.237 28.6123 39.1592C27.6901 40.0814 26.5177 40.7129 25.2402 40.9756Z" fill="#97BAFF"/>
<path d="M42.0742 36.1191C41.9152 36.1191 41.7627 36.0559 41.6503 35.9435C41.5378 35.831 41.4746 35.6786 41.4746 35.5195C41.4746 31.1562 40.5918 30.2734 36.2285 30.2734C36.0695 30.2734 35.917 30.2103 35.8045 30.0978C35.6921 29.9854 35.6289 29.8329 35.6289 29.6738C35.6289 29.5148 35.6921 29.3623 35.8045 29.2498C35.917 29.1374 36.0695 29.0742 36.2285 29.0742C40.5918 29.0742 41.4746 28.1914 41.4746 23.8281C41.4746 23.6691 41.5378 23.5166 41.6502 23.4041C41.7627 23.2917 41.9152 23.2285 42.0742 23.2285C42.2332 23.2285 42.3858 23.2917 42.4982 23.4041C42.6107 23.5166 42.6738 23.6691 42.6738 23.8281C42.6738 28.1914 43.5566 29.0742 47.9199 29.0742C48.0789 29.0742 48.2315 29.1374 48.3439 29.2498C48.4564 29.3623 48.5195 29.5148 48.5195 29.6738C48.5195 29.8329 48.4564 29.9854 48.3439 30.0978C48.2315 30.2103 48.0789 30.2734 47.9199 30.2734C43.5566 30.2734 42.6738 31.1562 42.6738 35.5195C42.6738 35.6785 42.6106 35.831 42.4982 35.9435C42.3857 36.0559 42.2332 36.1191 42.0742 36.1191ZM40.2148 29.6738C41.0536 30.0272 41.7209 30.6945 42.0742 31.5332C42.4276 30.6945 43.0949 30.0272 43.9336 29.6738C43.0949 29.3205 42.4276 28.6532 42.0742 27.8145C41.7209 28.6532 41.0535 29.3205 40.2148 29.6738Z" fill="#97BAFF"/>
<path d="M236.429 176.729C236.27 176.728 236.117 176.665 236.005 176.553C235.892 176.44 235.829 176.288 235.829 176.129C235.829 167.548 233.856 165.575 225.275 165.575C225.116 165.575 224.964 165.512 224.851 165.4C224.739 165.287 224.676 165.135 224.676 164.976C224.676 164.817 224.739 164.664 224.851 164.552C224.964 164.439 225.116 164.376 225.275 164.376C233.856 164.376 235.829 162.403 235.829 153.822C235.829 153.663 235.892 153.511 236.005 153.398C236.117 153.286 236.27 153.223 236.429 153.223C236.588 153.223 236.74 153.286 236.853 153.398C236.965 153.511 237.028 153.663 237.028 153.822C237.028 162.403 239.001 164.376 247.582 164.376C247.741 164.376 247.894 164.439 248.006 164.552C248.118 164.664 248.182 164.817 248.182 164.976C248.182 165.135 248.118 165.287 248.006 165.4C247.894 165.512 247.741 165.575 247.582 165.575C239.001 165.575 237.028 167.548 237.028 176.129C237.028 176.288 236.965 176.44 236.853 176.553C236.74 176.665 236.588 176.728 236.429 176.729ZM231.24 164.976C232.518 165.238 233.69 165.87 234.612 166.792C235.534 167.714 236.166 168.887 236.429 170.164C236.691 168.887 237.323 167.714 238.245 166.792C239.167 165.87 240.34 165.238 241.617 164.976C240.34 164.713 239.167 164.081 238.245 163.159C237.323 162.237 236.691 161.065 236.429 159.787C236.166 161.065 235.535 162.237 234.612 163.159C233.69 164.081 232.518 164.713 231.24 164.976Z" fill="#97BAFF"/>
<path d="M248.074 160.119C247.915 160.119 247.763 160.056 247.65 159.943C247.538 159.831 247.475 159.679 247.475 159.52C247.475 155.156 246.592 154.273 242.229 154.273C242.069 154.273 241.917 154.21 241.805 154.098C241.692 153.985 241.629 153.833 241.629 153.674C241.629 153.515 241.692 153.362 241.805 153.25C241.917 153.137 242.069 153.074 242.229 153.074C246.592 153.074 247.475 152.191 247.475 147.828C247.475 147.669 247.538 147.517 247.65 147.404C247.763 147.292 247.915 147.229 248.074 147.229C248.233 147.229 248.386 147.292 248.498 147.404C248.611 147.517 248.674 147.669 248.674 147.828C248.674 152.191 249.557 153.074 253.92 153.074C254.079 153.074 254.231 153.137 254.344 153.25C254.456 153.362 254.52 153.515 254.52 153.674C254.52 153.833 254.456 153.985 254.344 154.098C254.231 154.21 254.079 154.273 253.92 154.273C249.557 154.273 248.674 155.156 248.674 159.52C248.674 159.679 248.611 159.831 248.498 159.943C248.386 160.056 248.233 160.119 248.074 160.119ZM246.215 153.674C247.054 154.027 247.721 154.694 248.074 155.533C248.428 154.694 249.095 154.027 249.934 153.674C249.095 153.32 248.428 152.653 248.074 151.814C247.721 152.653 247.054 153.32 246.215 153.674Z" fill="#97BAFF"/>
</svg>

                <h4>Payment Successful!</h4>
                <p>Your service request has been confirmed and is now being processed.</p>
            </div>
        `;

        // Update button text and enable for free order
        const summaryBtn = document.getElementById("summary-btn");
        if (summaryBtn) {
            summaryBtn.textContent = "Confirm Order";
            summaryBtn.disabled = false;
        }


    }

    async function initializePaidOrder(config, paymentElementContainer) {


        // Show loading state
        paymentElementContainer.innerHTML = `
            <div id="stripe-loader" style="text-align: center; padding: 40px 20px; background-color: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
                <div style="font-size: 32px; margin-bottom: 16px; animation: spin 1s linear infinite;">🔄</div>
                <h4 style="color: #495057; margin-bottom: 8px;">Initializing Secure Payment</h4>
                <p style="color: #6c757d; margin: 0; font-size: 14px;">Setting up secure payment form...</p>
                <style>
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            </div>
        `;

        try {
            // Initialize Stripe
            stripe = Stripe(config.stripePublicKey);

            // Create payment intent (we know this will succeed since we determined it's a paid order)
            const response = await fetch(config.routes.createPaymentIntent, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify({
                    services: getSelectedServiceIds().map(Number),
                    coupon_code: document.querySelector('.coupon-input-field')?.value || null
                })
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || 'Could not create payment intent.');
            }

            const { clientSecret } = await response.json();

            // Double-check that we have a client secret
            if (!clientSecret) {

                await initializeFreeOrder(config, paymentElementContainer);
                return;
            }

            // Create Stripe Elements
            elements = stripe.elements({
                clientSecret,
                appearance: {
                    theme: 'stripe',
                    variables: {
                        colorPrimary: '#007bff',
                    }
                }
            });

            const paymentElement = elements.create("payment");
            paymentElementContainer.innerHTML = '';
            paymentElement.mount(paymentElementContainer);

            // Update button text and enable for paid order
            const summaryBtn = document.getElementById("summary-btn");
            if (summaryBtn) {
                summaryBtn.textContent = "Confirm and Pay";
                summaryBtn.disabled = false;
            }


        } catch (error) {
            console.error('Error initializing paid order:', error);
            // Fallback to free order on error
            await initializeFreeOrder(config, paymentElementContainer);
        }
    }


    async function handleFinalSubmission(config) {


        // Prevent automatic submission
        if (!window.userInitiatedSubmission) {

            return;
        }

        const summaryBtn = document.getElementById("summary-btn");
        summaryBtn.disabled = true;
        summaryBtn.textContent = "Processing Payment...";

        // Validate payment system state
        if (!stripe || !elements) {
            console.error('Payment system not properly initialized for paid order');
            Swal.fire('Error', 'Payment system is not properly initialized. Please refresh the page and try again.', 'error');
            summaryBtn.disabled = false;
            summaryBtn.textContent = "Confirm and Pay";
            return;
        }

        try {
            const { error, paymentIntent } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    return_url: window.location.href,
                },
                redirect: 'if_required'
            });

            if (error) {
                console.error('Payment confirmation error:', error);
                Swal.fire('Payment Failed', error.message || 'An unexpected error occurred during payment processing.', 'error');
                summaryBtn.disabled = false;
                summaryBtn.textContent = "Confirm and Pay";
                return;
            }

            if (paymentIntent && paymentIntent.status === 'succeeded') {

                summaryBtn.textContent = "Finalizing Your Order...";

                const payload = buildOrderPayload(config, paymentIntent.id);
                const response = await fetch(config.routes.submitPurchase, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken
                    },
                    body: JSON.stringify({
                        ...payload,
                        ...purchaseState
                    })
                });

                const responseData = await response.json();
                if (response.ok && responseData.success) {
                    // Check if service id 26 is selected
                    const selectedServiceIds = getSelectedParentServiceIds().map(Number);

                    if (selectedServiceIds.includes(26)) {
                        // Hide all main sections and show file upload section
                        // Hide all .service-tab, .service-summary, etc.
                        document.querySelectorAll('.service-tab, .service-summary').forEach(el => {
                            el.classList.add('hidden');
                        });

                        // Also hide the back button when showing the file upload section
                        const backBtn = document.getElementById('step-back-btn');
                        if (backBtn) {
                            backBtn.classList.add('hidden');
                        }
                        // Show the file upload section
                        const fileUploadSection = document.querySelector('.file-upload-section');
                        if (fileUploadSection) {
                            fileUploadSection.classList.remove('hidden');
                        }
                        // Optionally scroll to the upload section
                        if (fileUploadSection) {
                            fileUploadSection.scrollIntoView({ behavior: 'smooth' });
                        }
                        // Optionally show a message
                        Swal.fire('Payment Successful!', 'Please upload your required documents to complete your order.', 'success');
                    } else {
                        // Default: redirect as before
                        Swal.fire('Success!', 'Your purchase is confirmed.', 'success').then(() => {
                            window.location.href = responseData.redirect_url || '/user/dashboard';
                        });
                    }
                } else {
                    throw new Error(responseData.message || "An error occurred while saving your order.");
                }
            } else {

                Swal.fire('Payment Incomplete', 'Your payment is still processing. Please follow any instructions from your bank or payment provider.', 'info');
                summaryBtn.disabled = false;
                summaryBtn.textContent = "Confirm and Pay";
            }
        } catch (serverError) {
            console.error('Server error during order finalization:', serverError);
            Swal.fire('Order Error', `Your payment was successful, but we couldn't finalize your order. Please contact support. Error: ${serverError.message}`, 'error');
            summaryBtn.disabled = false;
            summaryBtn.textContent = "Confirm and Pay";
        } finally {
            // Reset the flag
            window.userInitiatedSubmission = false;
        }
    }

    function buildOrderPayload(config, paymentIntentId = null) {
        const payload = {
            _token: config.csrfToken,
            coupon_code: document.querySelector('.coupon-input-field')?.value || null,
        };

        if (paymentIntentId) {
            payload.payment_intent_id = paymentIntentId;
        }

        return payload;
    }

    async function submitFreeOrder(config) {


        // Prevent automatic submission
        if (!window.userInitiatedSubmission) {

            return;
        }

        const summaryBtn = document.getElementById("summary-btn");
        summaryBtn.disabled = true;
        summaryBtn.textContent = "Finalizing Your Order...";

        try {
            const payload = {
                ...buildOrderPayload(config),
                ...purchaseState
            };


            const response = await fetch(config.routes.submitFreePurchase, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: JSON.stringify(payload)
            });

            const responseData = await response.json();


            if (response.ok && responseData.success) {
                Swal.fire('Success!', 'Your free order is confirmed.', 'success').then(() => {
                    window.location.href = responseData.redirect_url || '/user/dashboard';
                });
            } else {
                throw new Error(responseData.message || "An error occurred while saving your free order.");
            }
        } catch (serverError) {
            console.error('Error during free order submission:', serverError);
            Swal.fire('Order Error', `We couldn't finalize your free order. Please contact support. Error: ${serverError.message}`, 'error');
            summaryBtn.disabled = false;
            summaryBtn.textContent = "Confirm Order";
        } finally {
            // Reset the flag
            window.userInitiatedSubmission = false;
        }
    }



    function initializeCouponHandling(config) {
        const applyBtn = document.querySelector('.apply-coupon-btn');
        const couponInput = document.querySelector('.coupon-input-field');
        const messageDiv = document.getElementById('coupon-message');
        const displayCouponBtn = document.querySelector('.display-coupon-input-btn');
        const couponInputContainer = document.querySelector('.coupon-input');
        const closeCouponBtn = document.querySelector('.close-coupon-input');

        if (!applyBtn || !couponInput || !displayCouponBtn || !couponInputContainer || !closeCouponBtn) return;

        displayCouponBtn.addEventListener('click', function () {
            displayCouponBtn.style.display = 'none';
            couponInputContainer.style.display = 'flex';
        });

        closeCouponBtn.addEventListener('click', function () {
            couponInputContainer.style.display = 'none';
            displayCouponBtn.style.display = 'block';
            couponInput.value = '';
            if (messageDiv) messageDiv.textContent = '';
            // Reset payment tab initialization when coupon is removed

            window.paymentTabInitialized = false;
        });

        applyBtn.addEventListener('click', function () {
            const couponCode = couponInput.value;
            if (!couponCode) {
                messageDiv.textContent = 'Please enter a coupon code.';
                messageDiv.style.color = 'red';
                return;
            }

            applyBtn.disabled = true;
            applyBtn.textContent = 'Applying...';

            fetch(config.routes.applyCoupon, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    coupon_code: couponCode,
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const couponItem = document.querySelector('.coupon-discount-item');
                        const couponAmount = document.querySelector('.coupon-amount');
                        const subTotalPrice = document.querySelector('.sub-total-price');
                        const gst = document.querySelector('.tax-price');
                        const totalPrice = document.querySelector('.total-price');
                        const gstPercentage = parseFloat(document.querySelector('.tax').textContent.match(/\d+(\.\d+)?/)[0]);

                        couponItem.style.display = 'flex';
                        const discountAmount = parseFloat(data.discount || 0);
                        couponAmount.textContent = `-$${discountAmount.toFixed(2)}`;
                        const originalSubTotal = parseFloat(subTotalPrice.textContent.replace('$', ''));

                        const newSubTotal = originalSubTotal - discountAmount;

                        subTotalPrice.textContent = `$${newSubTotal.toFixed(2)}`;
                        const newGst = newSubTotal * (gstPercentage / 100);
                        gst.textContent = `$${newGst.toFixed(2)}`;
                        const finalTotal = newSubTotal + newGst;
                        totalPrice.textContent = `$${finalTotal.toFixed(2)}`;

                        couponInputContainer.style.display = 'none';
                        purchaseState.coupon_code = couponCode;
                        purchaseState.discount = discountAmount;

                        $('#coupon-message').hide();
                        saveState();
                        // Reset payment tab initialization when coupon is applied
                        // console.log('Resetting payment tab initialization flag (coupon applied)');
                        window.paymentTabInitialized = false;
                        initializePaymentElements(config);
                        // updateSummaryDisplay();
                    } else {
                        messageDiv.textContent = data.message || 'Invalid coupon code.';
                        messageDiv.style.color = 'red';
                    }
                })
                .catch(error => {
                    messageDiv.textContent = 'An error occurred while applying the coupon.';
                    messageDiv.style.color = 'red';
                })
                .finally(() => {
                    const newApplyBtn = document.querySelector('.apply-coupon-btn');
                    if (newApplyBtn) {
                        newApplyBtn.disabled = false;
                        newApplyBtn.textContent = 'Apply';
                    }
                });
        });
    }

    function saveState() {
        $.ajax({
            url: config.routes.saveState,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': config.csrfToken },
            data: JSON.stringify(purchaseState),
            contentType: 'application/json',
            success: function (response) {

            },
            error: function (xhr) {
                console.error('Failed to save state:', xhr.responseText);
            }
        });
    }

    $('.rcic-consultant-card').on('click', function (e) {
        // Ignore clicks on the "View Details" link inside the card
        if ($(e.target).closest('.view-details-btn, .read-more-btn').length) {
            return; // do not select card when clicking the link
        }
        $('.rcic-consultant-card').removeClass('selected');
        $(this).addClass('selected');
        const previousConsultant = purchaseState.consultants;
        purchaseState.consultants = $(this).data('consultant-key');
        purchaseState.consultantsname = $(this).data('consultant-name');
        $('#sub-services-container').removeClass('hidden');
        // If consultant changed, clear any previously saved meeting time(s)
        if (previousConsultant && previousConsultant !== purchaseState.consultants) {
            selectedMeetingTimes = {};
            purchaseState.meeting_times = {};
            $('#selected-times-container').addClass('hidden');
        }
        saveState();
        // Reset payment tab initialization when consultant changes

        window.paymentTabInitialized = false;
        updateTab2();
        updateSummaryDisplay();
    });

    $('.child-service-item').on('click', function () {
        const serviceId = $(this).data('service-id');
        $('.child-service-item').removeClass('selected');
        $(this).addClass('selected');
        purchaseState.child_service = serviceId;
        // On member change, clear any saved meeting time to enforce re-selection
        if (purchaseState.meeting_times && Object.keys(purchaseState.meeting_times).length > 0) {
            selectedMeetingTimes = {};
            purchaseState.meeting_times = {};
            $('#selected-times-container').addClass('hidden');
        }
        saveState();
        // Reset payment tab initialization when services change

        window.paymentTabInitialized = false;

        // If we are in Tab 1 (new flow), update Tab 1 UI (e.g. show continue button)
        if (currentTab === 1) {
            updateTab1();
        }

        if (currentTab === 3) {
            updateTab3();
        }
        updateSummaryDisplay();
    });

    $(document).on('click', '.edit-meeting-btn', function () {
        const consultantId = $(this).closest('.meeting-confirmation').data('consultant-id');
        $(this).addClass('active');
        $('#selected-times-container').addClass('hidden');
        initTimeSelection(consultantId, purchaseState.consultantsname);
    });

    async function initTimeSelection(consultantId, consultantName) {
        const calendarContainer = document.getElementById('calendar-container');
        if (!calendarContainer) return;

        // Fix: Add a guard clause to ensure a consultant is selected before proceeding.
        if (!consultantId) {
            // Display a clear message if no consultant is selected.
            calendarContainer.innerHTML = '<p style="text-align:center; color:red; padding:20px;">Please select a consultant to view available times.</p>';
            return;
        }

        calendarContainer.innerHTML = `
            <div class="calendar-loading">
                <div class="loading-spinner"></div>
                <p>Loading calendar...</p>
            </div>
        `;

        try {
            const availabilityUrl = `/teams/${consultantId}/availability`;
            const response = await fetch(availabilityUrl);
            if (!response.ok) {
                throw new Error(`Could not fetch availability. Status: ${response.status}`);
            }
            const availability = await response.json();
            currentConsultantAvailability = availability;
            renderCalendar(availability, consultantId, consultantName);
            // When calendar is shown for picking a slot, unhide save buttons and keep disabled until a valid pick
            $('#save-slot-btn-tab2').removeClass('hidden').prop('disabled', true);
            $('#save-slot-btn-tab3').removeClass('hidden').prop('disabled', true);
        } catch (error) {
            // Fix: Provide a more informative error message if the calendar fails to load for other reasons.
            console.error("Error fetching consultant availability:", error);
            calendarContainer.innerHTML = '<p style="text-align:center; color:red; padding:20px;">Could not load the calendar for this consultant. Please try again.</p>';
        }
    }
    function renderCalendar(availability, consultantId, consultantName) {
        const calendarContainer = document.getElementById('calendar-container');
        if (!calendarContainer) return;

        calendarContainer.classList.remove('hidden');
        const consultantTimezone = 'America/Toronto';
        calendarContainer.innerHTML = `
        <p class="calender-description hidden">Choose a date and time for the meeting with <strong>${consultantName}</strong>. Times are shown in your local time zone (${userTimezone}).</p>
        <div class="selector-container">
            <div class="date-selector">
                <h4 class="time-select-title">Select Date</h4>
                <div class="calendar-header">
                    <button class="nav-btn prev-month" id="prev-month-btn" aria-label="Previous month"></button>
                    <span class="current-month" id="current-month-display"></span>
                    <button class="nav-btn next-month" id="next-month-btn" aria-label="Next month"></button>
                </div>
                <div class="calendar-day-names"><div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div></div>
                <div class="calendar" id="calendar-grid"></div>
            </div>
            <div class="time-selector-wrapper">
                <h4 class="time-select-title">Select Time <br> <span>(time zone: ${userTimezone})</span></h4>
                <div class="time-selector no-scrollbar">
                    <div class="time-options" id="time-options-grid"><div class="select-time-placeholder">Please select a date to see available times.</div></div>
                </div>
            </div>
        </div>
    `;

        const prevMonthBtn = document.getElementById('prev-month-btn');
        const nextMonthBtn = document.getElementById('next-month-btn');
        const monthDisplay = document.getElementById('current-month-display');
        const calendarGrid = document.getElementById('calendar-grid');
        const timeGrid = document.getElementById('time-options-grid');

        // Fix: Select buttons using their new, unique IDs for reliability.
        const saveBtnTab2 = $('#save-slot-btn-tab2');
        const saveBtnTab3 = $('#save-slot-btn-tab3');

        let currentDate = DateTime.now().setZone(userTimezone).startOf('month');
        let selectedDate = null;
        let selectedTime = null;
        const weekdayMap = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

        function drawCalendarGrid() {
            calendarGrid.innerHTML = '';
            const year = currentDate.year;
            const month = currentDate.month;
            monthDisplay.textContent = currentDate.toLocaleString({ month: 'long', year: 'numeric' });
            const firstDayOfMonth = currentDate.startOf('month').weekday % 7;
            const daysInMonth = currentDate.daysInMonth;
            const today = DateTime.now().setZone(userTimezone).startOf('day');

            for (let i = 0; i < firstDayOfMonth; i++) {
                calendarGrid.insertAdjacentHTML('beforeend', `<div class="calendar-day empty"></div>`);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dayEl = document.createElement('div');
                dayEl.className = 'calendar-day';
                dayEl.textContent = day;
                const thisDate = currentDate.set({ day });
                const weekdayName = weekdayMap[thisDate.weekday % 7];

                // Check if date is before tomorrow (disabling today and past dates)
                const tomorrow = today.plus({ days: 1 }).startOf('day');
                if (thisDate < tomorrow || (availability && availability.unavailable_days && availability.unavailable_days.includes(weekdayName))) {
                    dayEl.classList.add('disabled');
                } else {
                    dayEl.addEventListener('click', () => {
                        if (selectedDate) selectedDate.element.classList.remove('selected');
                        selectedDate = { date: thisDate, element: dayEl };
                        dayEl.classList.add('selected');
                        drawTimeSlots(thisDate, availability.unavailable_times || []);
                        checkSaveButtonState();
                    });
                }
                calendarGrid.appendChild(dayEl);
            }
        }

        function drawTimeSlots(date, unavailableTimes) {
            timeGrid.innerHTML = '';
            selectedTime = null;
            // Re-check save button state when time list resets
            checkSaveButtonState();
            const startHour = 9;
            const endHour = 21;

            for (let hour = startHour; hour < endHour; hour++) {
                let isAvailable = true;
                for (const period of unavailableTimes) {
                    const start = parseInt(period.start.split(':')[0]);
                    const end = parseInt(period.end.split(':')[0]);
                    if (hour >= start && hour < end) {
                        isAvailable = false;
                        break;
                    }
                }
                if (isAvailable) {
                    const timeEl = document.createElement('div');
                    timeEl.className = 'time';
                    const slotTimeConsultant = DateTime.fromObject(
                        { year: date.year, month: date.month, day: date.day, hour },
                        { zone: consultantTimezone }
                    );
                    const slotTimeUser = slotTimeConsultant.setZone(userTimezone);
                    const timeString = slotTimeUser.toLocaleString({ hour: '2-digit', minute: '2-digit', hourCycle: 'h12' });
                    timeEl.textContent = timeString;
                    timeEl.dataset.time = timeString;
                    timeEl.dataset.timeConsultant = slotTimeConsultant.toISO();
                    timeEl.addEventListener('click', () => {
                        if (selectedTime) selectedTime.element.classList.remove('selected');
                        selectedTime = { time: slotTimeUser, element: timeEl, timeConsultant: slotTimeConsultant };
                        timeEl.classList.add('selected');
                        // Enable save button when both date and time are selected
                        checkSaveButtonState();
                    });
                    timeGrid.appendChild(timeEl);
                }
            }

            if (timeGrid.children.length === 0) {
                timeGrid.innerHTML = '<div class="select-time-placeholder">No available time slots for this date.</div>';
            }
        }

        function checkSaveButtonState() {
            const isEnabled = !!(selectedDate && selectedTime);
            const saveBtnTab2 = $('#save-slot-btn-tab2');
            const saveBtnTab3 = $('#save-slot-btn-tab3');
            saveBtnTab2.prop('disabled', !isEnabled);
            saveBtnTab3.prop('disabled', !isEnabled);
        }

        prevMonthBtn.addEventListener('click', () => {
            currentDate = currentDate.minus({ months: 1 });
            drawCalendarGrid();
        });

        nextMonthBtn.addEventListener('click', () => {
            currentDate = currentDate.plus({ months: 1 });
            drawCalendarGrid();
        });

        saveBtnTab2.on('click', () => {
            if (!selectedDate || !selectedTime) return;

            const formattedDateUser = selectedDate.date.toLocaleString({
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: userTimezone
            });
            const formattedTimeUser = selectedTime.time.toLocaleString({
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h12',
                timeZone: userTimezone
            });
            const formattedDateTimeStringUser = `${formattedDateUser} at ${formattedTimeUser}`;
            const formattedDateTimeStringConsultant = selectedTime.timeConsultant.toISO();

            // Keep only one meeting slot globally: clear previous then set new
            selectedMeetingTimes = {};
            purchaseState.meeting_times = {};
            selectedMeetingTimes[consultantId] = {
                time: formattedDateTimeStringUser,
                timeConsultant: formattedDateTimeStringConsultant,
                name: consultantName
            };

            purchaseState.meeting_times = selectedMeetingTimes;
            saveState();
            $('.edit-meeting-btn').removeClass('active');
            // Enable continue buttons after saving a valid slot
            $('[data-tab="3"] .continue-btn').removeClass('hidden disabled').removeAttr('disabled');
            $('[data-tab="2"] .continue-btn').removeClass('hidden disabled').removeAttr('disabled');
            // Hide Save buttons after saving the slot
            $('#save-slot-btn-tab2').addClass('hidden');
            $('#save-slot-btn-tab3').addClass('hidden');

            // Prevent calendar from reopening right after save
            window.suppressCalendarOnce = true;
            updateTab3();
            $('#calendar-container').addClass('hidden');
        });

        saveBtnTab3.on('click', () => {
            if (!selectedDate || !selectedTime) return;

            const formattedDateUser = selectedDate.date.toLocaleString({
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: userTimezone
            });
            const formattedTimeUser = selectedTime.time.toLocaleString({
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h12',
                timeZone: userTimezone
            });
            const formattedDateTimeStringUser = `${formattedDateUser} at ${formattedTimeUser}`;
            const formattedDateTimeStringConsultant = selectedTime.timeConsultant.toISO();

            // Keep only one meeting slot globally: clear previous then set new
            selectedMeetingTimes = {};
            purchaseState.meeting_times = {};
            selectedMeetingTimes[consultantId] = {
                time: formattedDateTimeStringUser,
                timeConsultant: formattedDateTimeStringConsultant,
                name: consultantName
            };

            purchaseState.meeting_times = selectedMeetingTimes;
            saveState();
            $('.edit-meeting-btn').removeClass('active');
            // Let Blade control button visibility/states
            $('[data-tab="3"] .continue-btn').removeClass('hidden');
            // Hide Save buttons after saving the slot
            $('#save-slot-btn-tab2').addClass('hidden');
            $('#save-slot-btn-tab3').addClass('hidden');
            // Prevent calendar from reopening right after save
            window.suppressCalendarOnce = true;
            updateTab3();
            $('#calendar-container').addClass('hidden');
        });

        drawCalendarGrid();
    }

    $(document).on('click', '.remove-time-btn', function () {
        const serviceId = $(this).data('service-id');
        purchaseState.meeting_times[serviceId] = purchaseState.meeting_times[serviceId].filter(t => t !== $(this).data('time'));
        if (purchaseState.meeting_times[serviceId].length === 0) {
            delete purchaseState.meeting_times[serviceId];
        }
        saveState();
        updateTab3();
    });

    $('#delivery-details-form input, #delivery-details-form textarea').on('change', function () {
        const field = $(this).attr('name');
        purchaseState.delivery_details[field] = $(this).val();
        saveState();
        updateTab4();
    });

    $('.continue-btn').on('click', function () {
        if (currentTab === 2 && !purchaseState.consultants) {
            Swal.fire({
                title: 'Required',
                text: 'Please select a consultant.',
                icon: 'warning',
                confirmButtonText: 'Ok'
            });
            return;
        }
        if (currentTab === 2 && !purchaseState.child_service && !getSelectedServiceIds().some(id => ['13', '14', '93', '97', '15', '16', '17', '74', '76'].includes(id))) {
            Swal.fire({
                title: 'Required',
                text: 'Please select a sub-service.',
                icon: 'warning',
                confirmButtonText: 'Ok'
            });
            return;
        }

        if (
            currentTab === 3 &&
            getSelectedParentServiceIds().includes('28') &&
            !$('select[name="service_28_form"]').val()
        ) {
            Swal.fire({
                title: 'Required',
                text: 'Please select the required form',
                icon: 'warning',
                confirmButtonText: 'Ok'
            });
            return;
        }
        if (currentTab === 3 && $('.child-service-item.selected').toArray().some(item => $(item).data('require-calender') && !purchaseState.meeting_times[purchaseState.consultants])) {
            Swal.fire({
                title: 'Required',
                text: 'Please select a meeting time',
                icon: 'warning',
                confirmButtonText: 'Ok'
            });
            return;
        }
        if (currentTab === 4) {
            const form = $('#delivery-details-form');
            if (!form[0].checkValidity()) {
                form[0].reportValidity();
                return;
            }
        }
        showTab(currentTab + 1);
    });

    $('#step-back-btn').on('click', function () {
        if (currentTab > 1) {
            // Reset payment tab initialization flag when going back
            if (currentTab === 5) {

                window.paymentTabInitialized = false;
                // Clear payment state when going back from payment tab
                resetPaymentState();
            }
            showTab(currentTab - 1);
        }
    });

    function resetPaymentState() {


        // Clear Stripe elements and instance
        if (elements) {
            // Stripe Elements don't have a clear() method, we just need to unmount them
            // The elements will be automatically cleaned up when we clear the container
            elements = null;
        }
        stripe = null;

        // Reset button text and disable until re-initialized
        const summaryBtn = document.getElementById("summary-btn");
        if (summaryBtn) {
            summaryBtn.textContent = "Confirm Order";
            summaryBtn.disabled = true;
        }

        // Clear payment container - this will automatically unmount any Stripe elements
        const paymentElementContainer = document.getElementById("payment-element");
        if (paymentElementContainer) {
            paymentElementContainer.innerHTML = '';
        }


    }

    // Single consolidated handler for summary button
    $(document).off('click', '#summary-btn').on('click', '#summary-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();


        form = document.getElementById('delivery-details-form');

        // Check if the "agree" checkbox is present and checked
        const agreeCheckbox = document.querySelector('input[name="agree"]');
        if (agreeCheckbox && !agreeCheckbox.checked) {
            Swal.fire(
                'Required',
                'You must accept the Terms & Conditions and Privacy Policy to proceed.',
                'warning'
            );
            return;
        }

        // Check if user is logged in first
        if (!config.isUserLoggedIn) {
            $(this).text('Redirecting...');
            const deliveryDetails = new FormData(form);
            purchaseState.delivery_details = {};
            deliveryDetails.forEach((value, key) => {
                purchaseState.delivery_details[key] = value;
            });
            setTimeout(function () {
                window.location.href = config.routes.loginPage;
            }, 100);
            return;
        }

        // Handle different tabs
        if (currentTab === 4) {
            // On tab 4, validate form and proceed to payment tab
            const form = document.getElementById('delivery-details-form');
            if (!form.checkValidity()) {
                form.reportValidity();
                return Swal.fire('Incomplete Details', 'Please fill out all required fields before proceeding to payment.', 'warning');
            }
            const deliveryDetails = new FormData(form);
            purchaseState.delivery_details = {};
            deliveryDetails.forEach((value, key) => {
                purchaseState.delivery_details[key] = value;
            });
            saveState();
            showTab(5);
        } else if (currentTab === 5) {
            // On payment tab, handle order submission


            // Check if payment system is still initializing
            const summaryBtn = document.getElementById("summary-btn");
            if (summaryBtn && summaryBtn.disabled) {

                Swal.fire('Please Wait', 'Payment system is still initializing. Please wait a moment and try again.', 'info');
                return;
            }

            // Set flag to indicate user-initiated submission
            window.userInitiatedSubmission = true;

            // Check if payment is required (elements will be null if no payment needed)
            if (!elements || !stripe) {
                // Free order: No Stripe Elements were created, so submit as a free order

                submitFreeOrder(config);
            } else {
                // Paid order: Use the Stripe payment handler

                handleFinalSubmission(config);
            }
        }
    });

    // Add event listener for the Confirm button to handle tab navigation and order submission
    $(document).on('click', '.confirm-btn', function (e) {
        e.preventDefault();

        // Handle different tabs
        if (currentTab === 3) {

            // Collect dependency data for services 13, 14, 93, 97, 15, 16, 17 if present
            let dependencyServiceIds = [13, 14, 93, 97, 15, 16, 17, 74, 76, 94];

            // Add any selected service with type 'sub-service' to the dependency check list
            const selectedParentIds = getSelectedParentServiceIds();
            selectedParentIds.forEach(id => {
                const card = $(`.service-card[data-key="${id}"]`);
                if (card.data('service-type') === 'sub-service') {
                    // Check if we should use the child ID (for specific forms) or parent ID (generic)
                    if (purchaseState.child_service && [85, 86, 87, 88, 89, 90, 91, 92, 95, 96].includes(Number(purchaseState.child_service))) {
                        const childId = parseInt(purchaseState.child_service);
                        if (!dependencyServiceIds.includes(childId)) {
                            dependencyServiceIds.push(childId);
                        }
                    } else {
                        // Avoid duplicates if for some reason it's already in the list
                        const numericId = parseInt(id);
                        if (!dependencyServiceIds.includes(numericId)) {
                            dependencyServiceIds.push(numericId);
                        }
                    }
                }
            });
            if (!purchaseState.dependency_data) {
                purchaseState.dependency_data = {};
            }
            let hasEmptyDependencyField = false;
            let hasInvalidEmailField = false;
            let invalidEmailFieldName = '';
            // Simple email regex for validation
            function isValidEmail(email) {
                // RFC 5322 Official Standard regex is too complex, so use a simple one
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }
            dependencyServiceIds.forEach(serviceId => {
                let $container = $(`#dependency-field-${serviceId}`);
                if ($container.length === 0) {
                    $container = $(`#sub-service-form-${serviceId}`);
                }

                const $fields = $container.find('input, select, textarea').filter(function () {
                    return $(this).is(':visible') && $(this).attr('name') && $(this).attr('name').startsWith(`service_${serviceId}_`);
                });
                if ($fields.length > 0) {
                    let dependencyObj = {};
                    $fields.each(function () {
                        const $field = $(this);
                        const name = $field.attr('name');
                        const key = name.replace(`service_${serviceId}_`, '');
                        let value;
                        if ($field.is(':checkbox')) {
                            value = $field.is(':checked');
                        } else if ($field.is(':radio')) {
                            if ($field.is(':checked')) {
                                value = $field.val();
                            } else {
                                return; // skip unchecked radios
                            }
                        } else {
                            value = $field.val();
                        }
                        // Check for empty/blank/unselected values only if field is required
                        if ($field.prop('required') && (
                            ($field.is('select') && (value === "" || value === null)) ||
                            ($field.is('input[type="radio"]') && !$field.is(':checked')) ||
                            ($field.is('input[type="text"], textarea') && (value === "" || value === null)) ||
                            ($field.is('input[type="number"]') && (value === "" || value === null)) ||
                            ($field.is('input[type="tel"]') && (value === "" || value === null)) ||
                            ($field.is('input[type="email"]') && (value === "" || value === null))
                        )) {
                            hasEmptyDependencyField = true;
                        }
                        // Additional check: if this is a required email field, validate format
                        if ($field.prop('required') && $field.is('input[type="email"]') && value) {
                            if (!isValidEmail(value)) {
                                hasInvalidEmailField = true;
                                invalidEmailFieldName = $field.attr('placeholder') || key;
                            }
                        }
                        dependencyObj[key] = value;
                    });
                    purchaseState.dependency_data[serviceId] = dependencyObj;
                }
            });

            if (hasEmptyDependencyField) {
                Swal.fire({
                    title: 'Required',
                    text: 'Please fill out all required fields before continuing.',
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            if (hasInvalidEmailField) {
                Swal.fire({
                    title: 'Invalid Email',
                    text: `Please enter a valid email address${invalidEmailFieldName ? ' for "' + invalidEmailFieldName + '"' : ''}.`,
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            saveState();

            // Perform AJAX request to submit dependency data for services 13-17
            Swal.fire({
                title: 'Submitting Order...',
                text: 'Please wait while we process your order.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData();

            // Get the file input
            let fileInput = document.getElementById('file-upload');

            // If default file input doesn't have a file, check for specific sub-service input
            if ((!fileInput || !fileInput.files || !fileInput.files.length) && purchaseState.child_service && [85, 86, 87, 88, 89, 90, 91, 92, 95, 96].includes(Number(purchaseState.child_service))) {
                const specificInput = document.getElementById(`file-upload-${purchaseState.child_service}`);
                if (specificInput) {
                    fileInput = specificInput;
                }
            }

            // Append the selected file
            if (fileInput && fileInput.files && fileInput.files.length > 0) {
                formData.append('attachment', fileInput.files[0]);
            }

            // Append other data
            formData.append('purchaseState', JSON.stringify(purchaseState));

            $.ajax({
                url: config.routes.guestPurchase, // Make sure this route exists in your config
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': config.csrfToken },
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    // Show loading indicator (redundant if Swal already shows loading, but for explicitness)
                    Swal.showLoading();
                },
                success: function (response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Your order has been submitted successfully.',
                            icon: 'success',
                            showConfirmButton: true,
                            confirmButtonText: 'Go to Home',
                            customClass: {
                                icon: 'swal2-success-custom'
                            }
                        }).then(() => {
                            window.location.href = '/';
                        });
                    }
                    else {
                        Swal.fire('Error', response.message || 'Failed to submit your order. Please try again.', 'error');
                    }
                },
                error: function (xhr) {
                    Swal.close();
                    let errorMsg = 'Failed to submit your order. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', errorMsg, 'error');
                    console.error('Failed to save dependency data:', xhr.responseText);
                }
            });
        }
    });

    // File upload and delete logic for service 26 (Document Upload Portal) - UPDATED FOR NEW CONTROLLER

    // Helper: get file preview container and confirm button
    function getFilePreviewContainer() {
        return document.querySelector('.file-preview-container');
    }
    function getConfirmUploadBtn() {
        return document.querySelector('.confirm-upload-btn');
    }

    // Helper: update file preview UI
    function updateFilePreview(files) {
        const container = getFilePreviewContainer();
        if (!container) return;
        container.innerHTML = '';
        if (files && files.length > 0) {
            container.style.display = 'block';
            files.forEach(file => {
                const div = document.createElement('div');
                div.className = 'file-preview';
                div.innerHTML = `
                    <span>${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                    <button class="delete-file-btn" data-server-path="${file.server_path}" data-name="${file.name}" data-size="${file.size}">Delete</button>
                `;
                container.appendChild(div);
            });
        } else {
            container.style.display = 'none';
        }
        // Enable/disable confirm button
        const confirmBtn = getConfirmUploadBtn();
        if (confirmBtn) {
            confirmBtn.disabled = !(files && files.length > 0);
        }
    }

    // Handle file input change (upload)
    const fileInput = document.getElementById('document-upload');
    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            const files = Array.from(e.target.files);
            if (!files.length) return;
            // Prepare FormData
            const formData = new FormData();
            files.forEach(file => {
                formData.append('documents[]', file);
            });
            Swal.fire({
                title: 'Uploading...',
                text: 'Please wait while your files are uploaded.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });
            $.ajax({
                url: config.routes.uploadDocument,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': config.csrfToken },
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    Swal.close();
                    if (response.success && Array.isArray(response.uploaded_files)) {
                        // Always update purchaseState.uploaded_files to match server response (store in purchaseState)
                        if (!purchaseState.uploaded_files) purchaseState.uploaded_files = [];
                        // Merge new files, avoiding duplicates by server_path
                        response.uploaded_files.forEach(newFile => {
                            if (!purchaseState.uploaded_files.some(f => f.server_path === newFile.server_path)) {
                                purchaseState.uploaded_files.push(newFile);
                            }
                        });
                        updateFilePreview(purchaseState.uploaded_files);
                        saveState();
                    } else {
                        Swal.fire('Error', response.message || 'Failed to upload files.', 'error');
                    }
                },
                error: function (xhr) {
                    Swal.close();
                    let errorMsg = 'Failed to upload files.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    // Show validation errors if present
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMsg += '<br>' + Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
            // Reset file input so same file can be uploaded again if needed
            e.target.value = '';
        });
    }

    // Handle drag & drop upload
    const uploadArea = document.querySelector('.upload-area');
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function (e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', function (e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });
        uploadArea.addEventListener('drop', function (e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = Array.from(e.dataTransfer.files);
            if (!files.length) return;
            // Simulate file input change
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        });
    }

    // Handle delete file
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('delete-file-btn')) {
            e.preventDefault();
            const serverPath = e.target.getAttribute('data-server-path');
            const name = e.target.getAttribute('data-name');
            const size = parseInt(e.target.getAttribute('data-size'), 10);
            Swal.fire({
                title: 'Delete File',
                text: `Are you sure you want to delete "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: config.routes.deleteDocument,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': config.csrfToken },
                        data: JSON.stringify({ file_path: serverPath }),
                        contentType: 'application/json',
                        success: function (response) {
                            if (response.success) {
                                // Always update purchaseState.uploaded_files to remove the deleted file (store in purchaseState)
                                if (!purchaseState.uploaded_files) purchaseState.uploaded_files = [];
                                purchaseState.uploaded_files = purchaseState.uploaded_files.filter(f => f.server_path !== serverPath);
                                updateFilePreview(purchaseState.uploaded_files);
                                saveState();
                                Swal.fire('Deleted!', 'File has been deleted.', 'success');
                            } else {
                                Swal.fire('Error', response.message || 'Failed to delete file.', 'error');
                            }
                        },
                        error: function (xhr) {
                            let errorMsg = 'Failed to delete file.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            // Show validation errors if present
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                errorMsg += '<br>' + Object.values(xhr.responseJSON.errors).flat().join('<br>');
                            }
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    });
                }
            });
        }
    });


    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('confirm-upload-btn')) {
            e.preventDefault();
            if (e.target.disabled) return;

            // Example: send uploaded files to server for confirmation
            $.ajax({
                url: config.routes.storeDocumentPaths,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': config.csrfToken },
                data: JSON.stringify({
                    uploaded_files: purchaseState.uploaded_files || []
                }),
                contentType: 'application/json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire('Success', 'Documents upload successful!', 'success').then(() => {
                            window.location.href = response.redirect_url || '/user/dashboard';
                        });
                        // Optionally, update state/UI here
                    } else {
                        Swal.fire('Error', response.message || 'Failed to confirm files.', 'error');
                    }
                },
                error: function (xhr) {
                    let errorMsg = 'Failed to confirm files.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', errorMsg, 'error');
                }
            });
        }
    });


    showTab(currentTab);
    initializeCouponHandling(config);
});
