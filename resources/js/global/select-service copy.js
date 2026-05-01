/**
 * ===================================================================
 * VisaVerse Purchase Flow Script (v7.2 - Fixed Dependency Fields & State Saving)
 * ===================================================================
 * This script manages the entire multi-step service purchase process.
 * It now supports selecting unique meeting times for consultants, correct Stripe
 * payment confirmation, free order submissions, and dynamic dependency fields.
 * NEW: Added dependency field logic and enhanced state saving with error logging.
 * NEW: Updated file upload handling for Service ID 26 to send files to the server.
 * ===================================================================
 */

// ===================================================================
// INITIALIZATION & GLOBAL VARIABLES
// ===================================================================

let stripe, elements;
let selectedMeetingTimes = {};
let currentConsultantAvailability = { unavailable_days: [], unavailable_times: [] };

document.addEventListener('DOMContentLoaded', function () {
    const config = window.visaVerseConfig;
    if (!config) {
        // console.error('FATAL: window.visaVerseConfig is not defined. Make sure the config script block is present in your HTML before this script.');
        return;
    }

    // Get user timezone from browser
    const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    console.log('User timezone:', userTimezone);

    // Initialize all core functionalities
    initializeServiceSelection(config);
    initializeConsultantSelection(config);
    initializeTabNavigation(config);
    initializeAjaxLogin(config);
    initializeCouponHandling(config);
    initializeServiceTypeTabs();
    initializeDependencyFields(config); // New: Initialize dependency fields

    // Restore multiple meeting times and pre-select services from purchase state
    if (config.purchaseState && config.purchaseState.meeting_times) {
        selectedMeetingTimes = config.purchaseState.meeting_times;
        updateAllMeetingsSummaryView();

        // Restore meeting confirmations
        Object.keys(selectedMeetingTimes).forEach(consultantId => {
            const card = document.querySelector(`.rcic-consultant-card[data-consultant-key="${consultantId}"]`);
            if (card && card.classList.contains('selected')) {
                showMeetingConfirmation(card.closest('.service-tab'), consultantId);
            }
        });
    }

    // Pre-select services from purchase state
    if (config.purchaseState && config.purchaseState.services && config.purchaseState.services.length > 0) {
        preSelectServices(config.purchaseState.services);
    }
});

// ===================================================================
// HELPER FUNCTIONS
// ===================================================================

/**
 * Gets the current list of selected service IDs from the DOM.
 */
function getSelectedServiceIds() {
    const selectedCards = [
        ...document.querySelectorAll('.selected-service-container .service-card.selected'),
        ...document.querySelectorAll('.selected-service-container .service-card.seleted'), // Temporary fallback for typo
        ...document.querySelectorAll('.select-service-container .service-card.selected')
    ];
    const serviceIds = Array.from(selectedCards).map(card => card.getAttribute('data-key')).filter(id => id !== null);
    // console.log('Selected Cards HTML:', selectedCards.map(card => card.outerHTML)); // Debug: Log card HTML
    // console.log('Extracted Service IDs:', serviceIds); // Debug: Check extracted IDs
    return serviceIds;
}

/**
 * Pre-selects services based on the purchase state.
 */
function preSelectServices(serviceIds) {
    const selectedContainer = document.querySelector('.selected-service-container');
    const availableContainer = document.querySelector('.available-services-container');
    if (!selectedContainer || !availableContainer) return;

    serviceIds.forEach(serviceId => {
        const card = availableContainer.querySelector(`.service-card[data-key="${serviceId}"]`);
        if (card) {
            card.classList.add('selected');
            selectedContainer.innerHTML += card.outerHTML; // Move to selected container
            card.remove(); // Remove from available container
        }
    });
    selectedContainer.classList.add('active');
    // console.log('Pre-selected Service IDs:', serviceIds); // Debug: Confirm pre-selection
}

/**
 * Shows a confirmation message within a tab after a time is saved.
 */
function showMeetingConfirmation(tabElement, consultantId) {
    if (!tabElement || !selectedMeetingTimes[consultantId]) return;
    const oldCalendar = tabElement.querySelector('#calendar-container');
    if (oldCalendar) oldCalendar.style.display = 'none';
    const oldConfirmation = tabElement.querySelector('.meeting-confirmation');
    if (oldConfirmation) oldConfirmation.remove();
    const { time, name } = selectedMeetingTimes[consultantId];
    const confirmationHTML = `
        <div class="meeting-confirmation" data-consultant-id="${consultantId}">
            <p style="font-weight: bold; margin-bottom: 8px;">Meeting Scheduled!</p>
            <p>With <strong>${name}</strong> on ${time} (your local time).</p>
            <button class="edit-meeting-btn">Change time</button>
        </div>
    `;
    tabElement.insertAdjacentHTML('beforeend', confirmationHTML);
    const editBtn = tabElement.querySelector('.edit-meeting-btn');
    editBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const card = document.querySelector(`.rcic-consultant-card[data-consultant-key="${consultantId}"]`);
        if (card) card.click();
    });
}

/**
 * Updates the main summary view with a list of all scheduled meetings.
 */
function updateAllMeetingsSummaryView() {
    const meetingsContainer = document.getElementById('meetings-summary-container');
    const meetingsList = document.getElementById('meetings-summary-list');
    if (!meetingsContainer || !meetingsList) return;
    meetingsList.innerHTML = '';
    const meetings = Object.entries(selectedMeetingTimes);

    // console.log('All Meetings:', meetings);
    if (meetings.length > 0) {
        // Filter out meetings with null details
        const validMeetings = meetings.filter(([_, details]) => details !== null);
        
        if (validMeetings.length > 0) {
            validMeetings.forEach(([consultantId, meetingDetails]) => {
                // console.log('Meeting Details:', meetingDetails);
                const item = document.createElement('div');
                item.className = 'time-summary-details';
                item.innerHTML = `<p id="time-summary-text"><strong>${meetingDetails.name}:</strong> ${meetingDetails.time} (your local time)</p>`;
                meetingsList.appendChild(item);
            });
            meetingsContainer.style.display = 'block';
        } else {
            meetingsContainer.style.display = 'none';
        }
    } else {
        meetingsContainer.style.display = 'none';
    }
    const meetingRow = document.getElementById('meeting-time-row');
    const meetingValue = document.querySelector('.meeting-time-value');
    if (meetingRow && meetingValue) {
        if (meetings.length > 0) {
            meetingValue.textContent = `${meetings.length} meeting(s) scheduled`;
            meetingRow.style.display = 'flex';
        } else {
            meetingRow.style.display = 'none';
        }
    }
}

/**
 * Saves the current state to session storage on the server.
 */
function saveStateToSession(currentTab) {
    const config = window.visaVerseConfig;
    const deliveryDetails = new FormData(document.getElementById('delivery-details-form'));
    const consultants = {};
    document.querySelectorAll('.select-your-rcic.service-tab .rcic-consultant-card.selected').forEach(card => {
        const tab = card.closest('.service-tab');
        const serviceKey = tab.getAttribute('data-id') || 'rcic';
        consultants[serviceKey] = card.getAttribute('data-consultant-key');
    });

    // Create a new meeting_times object with consultant timezone
    // const meetingTimesForServer = {};
    // Object.entries(selectedMeetingTimes).forEach(([consultantId, details]) => {
    //     meetingTimesForServer[consultantId] = {
    //         time: details.timeConsultant, // Store in consultant's timezone or UTC
    //         name: details.name
    //     };
    // });



    const statePayload = {
        services: getSelectedServiceIds(),
        consultants: consultants,
        delivery_details: Object.fromEntries(deliveryDetails.entries()),
        meeting_times: selectedMeetingTimes, // Use consultant timezone for server
        current_tab: parseInt(currentTab),
        uploaded_files: window.uploadedFiles || [],
        // Include dependency fields
        service_17_looking_for: document.querySelector('input[name="service_17_looking_for"]:checked')?.value || '',
        service_17_property_address: document.querySelector('input[name="service_17_property_address"]')?.value || '',
        service_17_property_type: document.querySelector('select[name="service_17_property_type"]')?.value || '',
        service_17_bedrooms: document.querySelector('input[name="service_17_bedrooms"]')?.value || '',
        service_17_bathrooms: document.querySelector('input[name="service_17_bathrooms"]')?.value || '',
        service_17_square_footage: document.querySelector('input[name="service_17_square_footage"]')?.value || '',
        service_17_budget: document.querySelector('input[name="service_17_budget"]')?.value || '',
        service_17_city: document.querySelector('input[name="service_17_city"]')?.value || '',
        service_17_school_district: document.querySelector('input[name="service_17_school_district"]')?.value || '',
        service_17_distance: document.querySelector('input[name="service_17_distance"]')?.value || '',
        service_17_timeframe: document.querySelector('select[name="service_17_timeframe"]')?.value || '',
        service_13_date: document.querySelector('input[name="service_13_date"]')?.value || '',
        service_13_time: document.querySelector('input[name="service_13_time"]')?.value || '',
        service_13_place: document.querySelector('input[name="service_13_place"]')?.value || '',
        service_14_start_date: document.querySelector('input[name="service_14_start_date"]')?.value || '',
        service_14_preferred_slot: document.querySelector('select[name="service_14_preferred_slot"]')?.value || '',
        service_28_form: document.querySelector('select[name="service_28_form"]')?.value || '',
    };

    fetch(config.routes.saveState, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': config.csrfToken
        },
        body: JSON.stringify(statePayload)
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
            });
        }
        return response.json();
    })
    .catch(error => console.error('Error saving state:', error));
}

// ===================================================================
// NEW: DEPENDENCY FIELDS FUNCTIONALITY
// ===================================================================

/**
 * Initializes and manages dynamic dependency fields based on selected services.
 */
function initializeDependencyFields(config) {
    // Initialize file upload handling for Service ID 26
    initializeFileUpload(config);

    // Initial update to ensure dependency fields reflect pre-selected services
    updateDependencyFields(config);

    // Listen for service selection changes
    const serviceContainer = document.querySelector('.select-service-container');
    if (serviceContainer) {
        serviceContainer.addEventListener('click', (e) => {
            const card = e.target.closest('.service-card');
            if (card) {
                updateDependencyFields(config); // Update fields on click, but save state after AJAX
            }
        });
    }

    // Listen for tab changes to update dependency fields
    const tabs = document.querySelectorAll('.service-tab');
    tabs.forEach(tab => {
        tab.addEventListener('shown', () => {
            if (parseInt(tab.getAttribute('data-tab')) === config.tabNumbers.deliveryDetails) {
                updateDependencyFields(config); // Update fields on tab change to delivery details
            }
        });
    });
}

/**
 * Updates the visibility and state of dependency fields based on selected services.
 */
function updateDependencyFields(config) {
    const selectedServiceIds = getSelectedServiceIds();
    // console.log('Selected Service IDs:', selectedServiceIds); // Debug: Check service IDs
    const dependencyFieldsContainer = document.getElementById('dependency-fields-container');
    if (!dependencyFieldsContainer) {
        // console.error('Dependency fields container not found');
        return;
    }
    const dependencyFields = dependencyFieldsContainer.querySelectorAll('.dependency-field');
    // console.log('Found Dependency Fields:', Array.from(dependencyFields).map(field => ({ id: field.id, outerHTML: field.outerHTML.slice(0, 100) + '...' }))); // Debug: Log all field details
    dependencyFields.forEach(field => {
        const serviceId = parseInt(field.id.replace('dependency-field-', ''));
        // console.log(`Checking field ${field.id} for serviceId ${serviceId}`); // Debug: Log each check
        if (selectedServiceIds.includes(String(serviceId))) { // Match as string to align with data-key
            field.classList.add('active');
        } else {
            field.classList.remove('active');
        }
    });
}

/**
 * Initializes file upload handling for Service ID 26.
 */
function initializeFileUpload(config) {
    const fileInput = document.getElementById('document-upload');
    const filePreviewContainer = document.querySelector('.file-preview-container');
    if (!fileInput || !filePreviewContainer) {
        // console.warn('File input or preview container not found, skipping file upload initialization.');
        return;
    }

    // Initialize global arrays for file metadata
    window.uploadedFiles = window.uploadedFiles || (config.purchaseState && config.purchaseState.uploaded_files ? config.purchaseState.uploaded_files : []);

    // Restore previously uploaded files from purchase state
    if (window.uploadedFiles.length > 0) {
        updateFilePreview();
    }

    fileInput.addEventListener('change', async (e) => {
        const files = Array.from(e.target.files);
        if (files.length === 0) return;

        // Prepare FormData for file upload
        const formData = new FormData();
        files.forEach(file => {
            formData.append('documents[]', file);
        });

        try {
            // Send files to the server
            const response = await fetch('/upload-documents', { // Replace with your actual server endpoint
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': config.csrfToken
                },
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const responseData = await response.json();
            if (responseData.success && responseData.uploaded_files) {
                // Update window.uploadedFiles with server-provided metadata
                responseData.uploaded_files.forEach(file => {
                    window.uploadedFiles.push({
                        name: file.name,
                        size: file.size,
                        server_path: file.server_path // Store server path or identifier
                    });
                });

                // Update file preview
                updateFilePreview();

                // Save state after successful upload
                const currentTab = document.querySelector('.service-tab.active')?.getAttribute('data-tab') || config.startTab || 1;
                saveStateToSession(currentTab);

                Swal.fire('Success', 'Files uploaded successfully!', 'success');
            } else {
                throw new Error(responseData.message || 'Failed to upload files.');
            }
        } catch (error) {
            // console.error('File Upload Error:', error);
            Swal.fire('Error', `Could not upload files: ${error.message}`, 'error');
        }
    });

    // Function to update the file preview container
    function updateFilePreview() {
        filePreviewContainer.innerHTML = '';
        if (window.uploadedFiles.length > 0) {
            window.uploadedFiles.forEach((file, index) => {
                const filePreview = document.createElement('div');
                filePreview.className = 'file-preview';
                filePreview.innerHTML = `
                    <span>${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                    <button class="delete-file-btn" data-index="${index}">Delete</button>
                `;
                filePreviewContainer.appendChild(filePreview);
            });
            filePreviewContainer.style.display = 'block';
        } else {
            filePreviewContainer.style.display = 'none';
        }

        // Add event listeners for delete buttons
        const deleteButtons = filePreviewContainer.querySelectorAll('.delete-file-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', async () => {
                const index = parseInt(button.getAttribute('data-index'));
                const fileToDelete = window.uploadedFiles[index];

                try {
                    // Send delete request to the server
                    const response = await fetch('/delete-document', { // Replace with your actual server endpoint
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken
                        },
                        body: JSON.stringify({ file_path: fileToDelete.server_path })
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const responseData = await response.json();
                    if (responseData.success) {
                        // Remove the file from the array
                        window.uploadedFiles.splice(index, 1);

                        // Update the preview
                        updateFilePreview();

                        // Save the updated state
                        const currentTab = document.querySelector('.service-tab.active')?.getAttribute('data-tab') || config.startTab || 1;
                        saveStateToSession(currentTab);

                        Swal.fire('Success', 'File deleted successfully!', 'success');
                    } else {
                        throw new Error(responseData.message || 'Failed to delete file.');
                    }
                } catch (error) {
                    // console.error('File Delete Error:', error);
                    Swal.fire('Error', `Could not delete file: ${error.message}`, 'error');
                }
            });
        });
    }
}

// ===================================================================
// NEW: PAYMENT & SUBMISSION LOGIC
// ===================================================================

/**
 * Handles the final Stripe payment confirmation and server-side submission.
 */
async function handleFinalSubmission(config) {
    const summaryBtn = document.getElementById("summary-btn");
    summaryBtn.disabled = true;
    summaryBtn.textContent = "Processing Payment...";

    if (!stripe || !elements) {
        Swal.fire('Error', 'Payment system is not initialized. Please refresh the page.', 'error');
        summaryBtn.disabled = false;
        summaryBtn.textContent = "Confirm and Pay";
        return;
    }

    const { error, paymentIntent } = await stripe.confirmPayment({
        elements,
        confirmParams: {
            return_url: window.location.href,
        },
        redirect: 'if_required'
    });

    if (error) {
        Swal.fire('Payment Failed', error.message || 'An unexpected error occurred.', 'error');
        summaryBtn.disabled = false;
        summaryBtn.textContent = "Confirm and Pay";
        return;
    }

    if (paymentIntent && paymentIntent.status === 'succeeded') {
        summaryBtn.textContent = "Finalizing Your Order...";
        const deliveryDetails = new FormData(document.getElementById('delivery-details-form'));
        const consultants = {};
        document.querySelectorAll('.select-your-rcic.service-tab .rcic-consultant-card.selected').forEach(card => {
            const tab = card.closest('.service-tab');
            const serviceKey = tab.getAttribute('data-id') || 'rcic';
            consultants[serviceKey] = card.getAttribute('data-consultant-key');
        });

        // Use consultant timezone for meeting_times
        // const meetingTimesForServer = {};
        // Object.entries(selectedMeetingTimes).forEach(([consultantId, details]) => {
        //     meetingTimesForServer[consultantId] = {
        //         time: details.timeConsultant, // Send in consultant's timezone or UTC
        //         name: details.name
        //     };
        // });

        const payload = {
            _token: config.csrfToken,
            services: getSelectedServiceIds().map(Number),
            consultants: consultants,
            delivery_details: Object.fromEntries(deliveryDetails.entries()),
            coupon_code: document.querySelector('.coupon-input-field')?.value || null,
            meeting_times: selectedMeetingTimes,
            payment_intent_id: paymentIntent.id,
            uploaded_files: window.uploadedFiles || [],
            // Include dependency fields
            service_17_looking_for: document.querySelector('input[name="service_17_looking_for"]:checked')?.value || '',
            service_17_property_address: document.querySelector('input[name="service_17_property_address"]')?.value || '',
            service_17_property_type: document.querySelector('select[name="service_17_property_type"]')?.value || '',
            service_17_bedrooms: document.querySelector('input[name="service_17_bedrooms"]')?.value || '',
            service_17_bathrooms: document.querySelector('input[name="service_17_bathrooms"]')?.value || '',
            service_17_square_footage: document.querySelector('input[name="service_17_square_footage"]')?.value || '',
            service_17_budget: document.querySelector('input[name="service_17_budget"]')?.value || '',
            service_17_city: document.querySelector('input[name="service_17_city"]')?.value || '',
            service_17_school_district: document.querySelector('input[name="service_17_school_district"]')?.value || '',
            service_17_distance: document.querySelector('input[name="service_17_distance"]')?.value || '',
            service_17_timeframe: document.querySelector('select[name="service_17_timeframe"]')?.value || '',
            service_13_date: document.querySelector('input[name="service_13_date"]')?.value || '',
            service_13_time: document.querySelector('input[name="service_13_time"]')?.value || '',
            service_13_place: document.querySelector('input[name="service_13_place"]')?.value || '',
            service_14_start_date: document.querySelector('input[name="service_14_start_date"]')?.value || '',
            service_14_preferred_slot: document.querySelector('select[name="service_14_preferred_slot"]')?.value || '',
            service_28_form: document.querySelector('select[name="service_28_form"]')?.value || '',
        };

        try {
            const response = await fetch(config.routes.submitPurchase, {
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
                Swal.fire('Success!', 'Your purchase is confirmed.', 'success').then(() => {
                    window.location.href = responseData.redirect_url || '/user/dashboard';
                });
            } else {
                throw new Error(responseData.message || "An error occurred while saving your order.");
            }
        } catch (serverError) {
            Swal.fire('Order Error', `Your payment was successful, but we couldn't finalize your order. Please contact support. Error: ${serverError.message}`, 'error');
            summaryBtn.disabled = false;
            summaryBtn.textContent = "Confirm and Pay";
        }
    } else {
        Swal.fire('Payment Incomplete', 'Your payment is still processing. Please follow any instructions from your bank.', 'info');
        summaryBtn.disabled = false;
        summaryBtn.textContent = "Confirm and Pay";
    }
}


/**
 * NEW: Handles submission for free orders (no payment required).
 */
async function submitFreeOrder(config) {
    const summaryBtn = document.getElementById("summary-btn");
    summaryBtn.disabled = true;
    summaryBtn.textContent = "Finalizing Your Order...";

    const deliveryDetails = new FormData(document.getElementById('delivery-details-form'));
    const consultants = {};
    document.querySelectorAll('.select-your-rcic.service-tab .rcic-consultant-card.selected').forEach(card => {
        const tab = card.closest('.service-tab');
        const serviceKey = tab.getAttribute('data-id') || 'rcic';
        consultants[serviceKey] = card.getAttribute('data-consultant-key');
    });

    const payload = {
        _token: config.csrfToken,
        services: getSelectedServiceIds().map(Number),
        consultants: consultants,
        delivery_details: Object.fromEntries(deliveryDetails.entries()),
        coupon_code: document.querySelector('.coupon-input-field')?.value || null,
        meeting_times: selectedMeetingTimes,
        uploaded_files: window.uploadedFiles || [], // Include uploaded files
        // Include dependency fields
        service_17_looking_for: document.querySelector('input[name="service_17_looking_for"]:checked')?.value || '',
        service_17_property_address: document.querySelector('input[name="service_17_property_address"]')?.value || '',
        service_17_property_type: document.querySelector('select[name="service_17_property_type"]')?.value || '',
        service_17_bedrooms: document.querySelector('input[name="service_17_bedrooms"]')?.value || '',
        service_17_bathrooms: document.querySelector('input[name="service_17_bathrooms"]')?.value || '',
        service_17_square_footage: document.querySelector('input[name="service_17_square_footage"]')?.value || '',
        service_17_budget: document.querySelector('input[name="service_17_budget"]')?.value || '',
        service_17_city: document.querySelector('input[name="service_17_city"]')?.value || '',
        service_17_school_district: document.querySelector('input[name="service_17_school_district"]')?.value || '',
        service_17_distance: document.querySelector('input[name="service_17_distance"]')?.value || '',
        service_17_timeframe: document.querySelector('select[name="service_17_timeframe"]')?.value || '',
        service_13_date: document.querySelector('input[name="service_13_date"]')?.value || '',
        service_13_time: document.querySelector('input[name="service_13_time"]')?.value || '',
        service_13_place: document.querySelector('input[name="service_13_place"]')?.value || '',
        service_14_start_date: document.querySelector('input[name="service_14_start_date"]')?.value || '',
        service_14_preferred_slot: document.querySelector('select[name="service_14_preferred_slot"]')?.value || '',
        service_28_form: document.querySelector('select[name="service_28_form"]')?.value || '',
    };

    try {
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
        Swal.fire('Order Error', `We couldn't finalize your free order. Please contact support. Error: ${serverError.message}`, 'error');
        summaryBtn.disabled = false;
        summaryBtn.textContent = "Confirm Order";
    }
}

// ===================================================================
// CORE INITIALIZATION FUNCTIONS
// ===================================================================

/**
 * Handles the main tab navigation logic.
 */
function initializeTabNavigation(config) {
    const allTabs = document.querySelectorAll(".service-tab");
    const summaryBtn = document.getElementById("summary-btn");
    const backBtn = document.getElementById("step-back-btn");
    const backBtnContainer = backBtn ? backBtn.parentElement : null;

    if (!allTabs.length || !summaryBtn || !backBtn || !backBtnContainer) {
        return;
    }

    const { deliveryDetails: deliveryTabNum, payment: paymentTabNum } = config.tabNumbers;

    function activateTab(tabNumber) {
        allTabs.forEach(tab => tab.classList.remove("active"));
        const tabToShow = [...allTabs].find(tab => parseInt(tab.getAttribute("data-tab")) === tabNumber);
        if (tabToShow) {
            tabToShow.classList.add("active");
            window.scrollTo(0, 0);
            summaryBtn.textContent = (tabNumber === paymentTabNum) ? (elements ? "Confirm and Pay" : "Confirm Order") : "Continue Purchase";
            backBtnContainer.style.display = (tabNumber === 1) ? 'none' : 'block';
            if (tabNumber === paymentTabNum && !document.getElementById('payment-element').hasChildNodes()) {
                initializePaymentElements(config);
            }
            // Update dependency fields when tab changes
            if (tabNumber === deliveryTabNum) {
                updateDependencyFields(config);
            }
        }
    }

    activateTab(config.startTab || 1);

    function getNavigationState() {
        const selectedServiceIds = getSelectedServiceIds().map(Number);
        const postServiceIdsWithTabs = Array.from(document.querySelectorAll('.select-your-rcic.service-tab[data-id]')).map(tab => parseInt(tab.dataset.id));
        const hasPreArrivalServiceSelected = selectedServiceIds.length > 0 && selectedServiceIds.some(id => !postServiceIdsWithTabs.includes(id));
        return { selectedServiceIds, hasPreArrivalServiceSelected };
    }

    summaryBtn.addEventListener("click", async (e) => {
        e.preventDefault();
        const currentTabEl = document.querySelector(".service-tab.active");
        if (!currentTabEl) return;
        const currentTabNumber = parseInt(currentTabEl.getAttribute("data-tab"));

        // --- Step 1: Validate the current tab before proceeding ---
        if (currentTabNumber === 1 && getSelectedServiceIds().length === 0) return Swal.fire('No Services Selected', 'Please select a service to continue.', 'warning');
        if (currentTabEl.classList.contains('select-your-rcic') && !currentTabEl.querySelector('.rcic-consultant-card.selected')) return Swal.fire('Selection Required', 'Please select a consultant to continue.', 'warning');
        const agreeCheckbox = document.querySelector('input[name="agree"]');
        if (agreeCheckbox && !agreeCheckbox.checked) return Swal.fire('Terms & Conditions', 'You must accept the Terms & Conditions to proceed.', 'warning');

        let allMeetingsBooked = true;
        let missingConsultantName = '';
        document.querySelectorAll('.rcic-consultant-card.selected[data-requires-meeting="true"]').forEach(card => {
            const consultantId = card.dataset.consultantKey;
            if (!selectedMeetingTimes[consultantId]) {
                allMeetingsBooked = false;
                missingConsultantName = card.dataset.consultantName;
            }
        });

        if (!allMeetingsBooked) {
            return Swal.fire('Time Slot Required', `Please select a meeting time for ${missingConsultantName} to continue.`, 'warning');
        }

        // --- Step 2: GUEST REDIRECT LOGIC ---
        if (currentTabNumber === deliveryTabNum && !window.visaVerseConfig.isUserLoggedIn) {
            const form = document.getElementById('delivery-details-form');
            if (!form.checkValidity()) {
                form.reportValidity();
                return Swal.fire('Incomplete Details', 'Please fill out all required fields before proceeding to login.', 'warning');
            }

            summaryBtn.disabled = true;
            summaryBtn.textContent = 'Saving & Redirecting...';
            const deliveryDetails = new FormData(form);
            const consultants = {};
            document.querySelectorAll('.select-your-rcic.service-tab .rcic-consultant-card.selected').forEach(card => {
                const tab = card.closest('.service-tab');
                const serviceKey = tab.getAttribute('data-id') || 'rcic';
                consultants[serviceKey] = card.getAttribute('data-consultant-key');
            });

            const statePayload = {
                services: getSelectedServiceIds().map(Number),
                consultants: consultants,
                delivery_details: Object.fromEntries(deliveryDetails.entries()),
                meeting_times: selectedMeetingTimes,
                current_tab: deliveryTabNum,
                uploaded_files: window.uploadedFiles || [], // Include uploaded files
                // Include dependency fields
                service_17_looking_for: document.querySelector('input[name="service_17_looking_for"]:checked')?.value || '',
                service_17_property_address: document.querySelector('input[name="service_17_property_address"]')?.value || '',
                service_17_property_type: document.querySelector('select[name="service_17_property_type"]')?.value || '',
                service_17_bedrooms: document.querySelector('input[name="service_17_bedrooms"]')?.value || '',
                service_17_bathrooms: document.querySelector('input[name="service_17_bathrooms"]')?.value || '',
                service_17_square_footage: document.querySelector('input[name="service_17_square_footage"]')?.value || '',
                service_17_budget: document.querySelector('input[name="service_17_budget"]')?.value || '',
                service_17_city: document.querySelector('input[name="service_17_city"]')?.value || '',
                service_17_school_district: document.querySelector('input[name="service_17_school_district"]')?.value || '',
                service_17_distance: document.querySelector('input[name="service_17_distance"]')?.value || '',
                service_17_timeframe: document.querySelector('select[name="service_17_timeframe"]')?.value || '',
                service_13_date: document.querySelector('input[name="service_13_date"]')?.value || '',
                service_13_time: document.querySelector('input[name="service_13_time"]')?.value || '',
                service_13_place: document.querySelector('input[name="service_13_place"]')?.value || '',
                service_14_start_date: document.querySelector('input[name="service_14_start_date"]')?.value || '',
                service_14_preferred_slot: document.querySelector('select[name="service_14_preferred_slot"]')?.value || '',
                service_28_form: document.querySelector('select[name="service_28_form"]')?.value || '',
            };

            try {
                const response = await fetch(config.routes.saveState, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken
                    },
                    body: JSON.stringify(statePayload)
                });

                if (!response.ok) throw new Error('Failed to save state.');
                window.location.href = config.routes.loginPage;
            } catch (error) {
                Swal.fire('Error', 'Could not save your progress. Please try again.', 'error');
                summaryBtn.disabled = false;
                summaryBtn.textContent = 'Continue Purchase';
            }
            return;
        }

        // --- Step 3: Handle the final submission ---
        if (currentTabNumber === paymentTabNum) {
            if (!elements) {
                // Free order: No Stripe Elements were created, so submit as a free order
                Swal.fire('Free Order', 'No payment is required for this order. We will now finalize it.', 'info');
                submitFreeOrder(config);
                return;
            }

            // Paid order: Use the Stripe payment handler
            handleFinalSubmission(config);
            return;
        }

        // --- Step 4: Determine the next logical tab to show ---
        let nextTabNumber = -1;
        for (let i = currentTabNumber + 1; i <= paymentTabNum; i++) {
            const candidateTab = [...allTabs].find(t => parseInt(t.getAttribute("data-tab")) === i);
            if (!candidateTab) continue;
            if (parseInt(candidateTab.dataset.tab) === 2 && !getNavigationState().hasPreArrivalServiceSelected) continue;
            const requiredServiceId = candidateTab.getAttribute("data-id");
            if (requiredServiceId && !getSelectedServiceIds().map(Number).includes(parseInt(requiredServiceId))) continue;
            nextTabNumber = i;
            break;
        }
        activateTab(nextTabNumber !== -1 ? nextTabNumber : paymentTabNum);
    });

    // --- Step 5: BACK BUTTON LOGIC ---
    backBtn.addEventListener('click', () => {
        const currentTabEl = document.querySelector(".service-tab.active");
        if (!currentTabEl) return;
        const currentTabNumber = parseInt(currentTabEl.getAttribute("data-tab"));
        if (currentTabNumber === 1) return;
        const { hasPreArrivalServiceSelected } = getNavigationState();
        let prevTabNumber = -1;
        for (let i = currentTabNumber - 1; i >= 1; i--) {
            const candidateTab = [...allTabs].find(t => parseInt(t.getAttribute("data-tab")) === i);
            if (!candidateTab) continue;
            const candidateTabNumber = parseInt(candidateTab.dataset.tab);
            if (candidateTabNumber === 2 && !hasPreArrivalServiceSelected) continue;
            const requiredServiceId = candidateTab.getAttribute("data-id");
            if (requiredServiceId && !getSelectedServiceIds().map(Number).includes(parseInt(requiredServiceId))) continue;
            prevTabNumber = i;
            break;
        }
        activateTab(prevTabNumber !== -1 ? prevTabNumber : 1);
    });
}

/**
 * Handles adding/removing services via AJAX.
 */
function initializeServiceSelection(config) {
    const serviceContainer = document.querySelector('.select-service-container');
    if (!serviceContainer) return;

    serviceContainer.addEventListener('click', (e) => {
        const card = e.target.closest('.service-card');
        if (!card) return;
        const serviceIdStr = card.getAttribute('data-key');
        if (!serviceIdStr) return;
        const action = card.classList.contains('selected') || card.closest('.selected-service-container') ? 'remove' : 'add';
        // console.log('Service Action:', { serviceIdStr, action }); // Debug: Log action

        document.body.style.cursor = 'wait';
        fetch(config.routes.updateServices, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ serviceKey: serviceIdStr, action: action })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok.');
            return response.json();
        })
        .then(data => {
            const selectedContainer = document.querySelector('.selected-service-container');
            const availableContainer = document.querySelector('.available-services-container');
            const summaryContainer = document.querySelector('.price-table');
            const cartItemCount = document.querySelector('.cart-item-count');

            if (data.hasOwnProperty('selected_services_html') && selectedContainer) {
                selectedContainer.innerHTML = data.selected_services_html;
                // console.log('Updated Selected Container HTML:', selectedContainer.innerHTML); // Debug: Log updated HTML
                if (selectedContainer.querySelector('.service-card')) {
                    selectedContainer.classList.add('active');
                } else {
                    selectedContainer.classList.remove('active');
                }
            }

            if (data.hasOwnProperty('available_services_html') && availableContainer) {
                availableContainer.innerHTML = data.available_services_html;
                // Reapply the active service type filter
                const tabsContainer = document.querySelector('.available-service-actions');
                const activeTab = tabsContainer.querySelector('.nav-link.active');
                if (activeTab) {
                    const filterType = activeTab.textContent.trim();
                    const allServiceBlocks = availableContainer.querySelectorAll('[data-service-type]');
                    allServiceBlocks.forEach(block => {
                        const blockType = block.getAttribute('data-service-type');
                        if (filterType === 'All Services' || filterType === blockType) {
                            block.style.display = '';
                        } else {
                            block.style.display = 'none';
                        }
                    });
                }
            }

            if (data.hasOwnProperty('summary_html') && summaryContainer) {
                summaryContainer.innerHTML = data.summary_html;
                initializeCouponHandling(config); // Re-initialize coupon logic as its HTML was replaced
            }

            // Update the cart item count badge
            if (cartItemCount) {
                const selectedServicesCount = selectedContainer.querySelectorAll('.service-card').length;
                cartItemCount.textContent = selectedServicesCount;
            }

            // Update dependency fields and save state after DOM update
            updateDependencyFields(config);
            const currentTab = document.querySelector('.service-tab.active')?.getAttribute('data-tab') || config.startTab || 1;
            saveStateToSession(currentTab);
        })
        .catch(error => {
            // console.error('Error updating services:', error);
            Swal.fire('Error', 'Could not update your services. Please refresh the page and try again.', 'error');
        })
        .finally(() => document.body.style.cursor = 'default');
    });
}

/**
 * Handles consultant selection and triggers calendar rendering for the specific consultant.
 */
function initializeConsultantSelection(config) {
    document.body.addEventListener('click', async (e) => {
        const card = e.target.closest('.rcic-consultant-card');
        if (!card) return;
        const container = card.closest('.rcic-consultant-cards');
        if (!container) return;

        // Deselect other cards in the same group and select the clicked one
        container.querySelectorAll('.rcic-consultant-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        const consultantId = card.dataset.consultantKey;
        const consultantName = card.dataset.consultantName;
        const activeTab = card.closest('.service-tab.active');
        if (!activeTab) return;

        // Clean up any old calendars or confirmations from within this specific tab
        const oldCalendar = activeTab.querySelector('#calendar-container');
        if (oldCalendar) {
            oldCalendar.style.display = 'none';
            oldCalendar.innerHTML = '';
        }
        const oldConfirmation = activeTab.querySelector('.meeting-confirmation');
        if (oldConfirmation) oldConfirmation.remove();

        if (card.dataset.requiresMeeting === 'true' && consultantId) {
            const calendarContainer = document.getElementById('calendar-container');
            activeTab.appendChild(calendarContainer);
            calendarContainer.style.display = 'block';
            calendarContainer.innerHTML = '<p style="text-align:center; padding: 20px;">Loading availability...</p>';
            document.getElementById('summary-btn').style.display = 'none';

            try {
                const availabilityUrl = `/teams/${consultantId}/availability`;
                const response = await fetch(availabilityUrl);
                if (!response.ok) throw new Error(`Could not fetch availability. Status: ${response.status}`);
                const availability = await response.json();
                currentConsultantAvailability = availability;
                renderCalendar(availability, consultantId, consultantName);
            } catch (error) {
                // console.error("Availability Fetch Error:", error);
                calendarContainer.innerHTML = '<p style="text-align:center; color:red; padding:20px;">Could not load consultant schedule. Please try again.</p>';
            }
        } else {
            document.getElementById('summary-btn').style.display = 'block';
        }
    });
}

/**
 * Renders the calendar and converts times to the user's local timezone.
 */
function renderCalendar(availability, consultantId, consultantName) {
    const calendarContainer = document.getElementById('calendar-container');
    if (!calendarContainer) return;

    const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const consultantTimezone = 'America/Toronto'; // Assume consultant availability is in this timezone

    calendarContainer.innerHTML = `
        <h3 class="calender-title">Select Preferred Time Slot</h3>
        <p class="calender-description">Choose a date and time for the meeting with <strong>${consultantName}</strong>. Times are shown in your local timezone (${userTimezone}).</p>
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
            <div class="time-selector">
                <h4 class="time-select-title">Select Time</h4>
                <div class="time-options" id="time-options-grid"><p class="text-muted small" style="font-size: 13px;">Please select a date to see available times.</p></div>
            </div>
        </div>
        <button class="btn-primary" id="save-slot-btn" disabled>Save time slot</button>
    `;

    const prevMonthBtn = document.getElementById('prev-month-btn');
    const nextMonthBtn = document.getElementById('next-month-btn');
    const monthDisplay = document.getElementById('current-month-display');
    const calendarGrid = document.getElementById('calendar-grid');
    const timeGrid = document.getElementById('time-options-grid');
    const saveBtn = document.getElementById('save-slot-btn');
    let currentDate = DateTime.now().setZone(userTimezone).startOf('month');
    let selectedDate = null;
    let selectedTime = null;
    const weekdayMap = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

    function drawCalendarGrid() {
        calendarGrid.innerHTML = '';
        const year = currentDate.year;
        const month = currentDate.month;
        monthDisplay.textContent = currentDate.toLocaleString({ month: 'long', year: 'numeric' });
        const firstDayOfMonth = currentDate.startOf('month').weekday % 7; // Luxon weekday: 1=Mon, 7=Sun
        const daysInMonth = currentDate.daysInMonth;
        const today = DateTime.now().setZone(userTimezone).startOf('day');

        // Add empty cells for days before the first day of the month
        for (let i = 0; i < firstDayOfMonth; i++) {
            calendarGrid.insertAdjacentHTML('beforeend', `<div class="calendar-day empty"></div>`);
        }

        // Render days of the month
        for (let day = 1; day <= daysInMonth; day++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'calendar-day';
            dayEl.textContent = day;
            const thisDate = currentDate.set({ day });
            const weekdayName = weekdayMap[thisDate.weekday % 7]; // Map Luxon weekday to array index

            if (thisDate < today || (availability.unavailable_days && availability.unavailable_days.includes(weekdayName))) {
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
                // Convert consultant's time (in consultantTimezone) to user's timezone
                const slotTimeConsultant = DateTime.fromObject(
                    { year: date.year, month: date.month, day: date.day, hour },
                    { zone: consultantTimezone }
                );
                const slotTimeUser = slotTimeConsultant.setZone(userTimezone);
                const timeString = slotTimeUser.toLocaleString({ hour: '2-digit', minute: '2-digit', hourCycle: 'h12' });
                timeEl.textContent = timeString;
                timeEl.dataset.time = timeString;
                // Store the consultant's timezone time for saving
                timeEl.dataset.timeConsultant = slotTimeConsultant.toISO();
                timeEl.addEventListener('click', () => {
                    if (selectedTime) selectedTime.element.classList.remove('selected');
                    selectedTime = { time: slotTimeUser, element: timeEl, timeConsultant: slotTimeConsultant };
                    timeEl.classList.add('selected');
                    checkSaveButtonState();
                });
                timeGrid.appendChild(timeEl);
            }
        }

        if (timeGrid.children.length === 0) {
            timeGrid.innerHTML = '<p class="text-muted small" style="font-size: 13px;">No available time slots for this date.</p>';
        }
    }

    function checkSaveButtonState() {
        saveBtn.disabled = !(selectedDate && selectedTime);
    }

    prevMonthBtn.addEventListener('click', () => {
        currentDate = currentDate.minus({ months: 1 });
        drawCalendarGrid();
    });

    nextMonthBtn.addEventListener('click', () => {
        currentDate = currentDate.plus({ months: 1 });
        drawCalendarGrid();
    });

    saveBtn.addEventListener('click', () => {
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
        // Store the time in consultant's timezone (or UTC) for consistency
        const formattedDateTimeStringConsultant = selectedTime.timeConsultant.toISO();
        selectedMeetingTimes[consultantId] = {
            time: formattedDateTimeStringUser, // Display in user's timezone
            timeConsultant: formattedDateTimeStringConsultant, // Store in consultant's timezone or UTC
            name: consultantName
        };
        const activeTab = document.querySelector('.service-tab.active');
        showMeetingConfirmation(activeTab, consultantId);
        updateAllMeetingsSummaryView();
        document.getElementById('summary-btn').style.display = 'block';
        // Save state with consultant timezone time
        const currentTab = document.querySelector('.service-tab.active')?.getAttribute('data-tab') || window.visaVerseConfig.startTab || 1;
        saveStateToSession(currentTab);
    });

    drawCalendarGrid();
}

/**
 * ===================================================================
 * OBSOLETE FUNCTION - DO NOT USE
 * ===================================================================
 * This function is no longer used for submitting purchases. It is replaced
 * by the handleFinalSubmission() function which correctly implements
 * the modern Stripe payment flow by confirming payment on the client-side
 * before sending data to the server. This function is kept here to
 * fulfill the request not to delete previous code.
 * ===================================================================
 */
function submitPurchase(config) {
    // THIS FUNCTION IS INTENTIONALLY LEFT EMPTY AND COMMENTED OUT
    // console.error("OBSOLETE FUNCTION CALLED: submitPurchase(). Please use handleFinalSubmission() instead.");
}

/**
 * Handles the submission of the AJAX login form.
 */
function initializeAjaxLogin(config) {
    const loginForm = document.getElementById('ajax-login-form');
    if (!loginForm) return;

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = loginForm.querySelector('input[name="email"]').value;
        const password = loginForm.querySelector('input[name="password"]').value;
        const errorMessageDiv = document.getElementById('login-error-message');
        const loginButton = loginForm.querySelector('button[type="submit"]');

        loginButton.disabled = true;
        loginButton.textContent = 'Logging in...';
        errorMessageDiv.textContent = '';

        fetch(config.routes.ajaxLogin, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email, password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.visaVerseConfig.isUserLoggedIn = true;
                const nameInput = document.querySelector('input[name="full_name"]');
                const emailInput = document.querySelector('input[name="email"]');
                if (nameInput) nameInput.value = data.user.name;
                if (emailInput) emailInput.value = data.user.email;
                document.getElementById("summary-btn").click();
            } else {
                errorMessageDiv.textContent = data.message || 'Login failed. Please check your credentials.';
            }
        })
        .catch(error => {
            // console.error('Login Error:', error);
            errorMessageDiv.textContent = 'An unexpected error occurred. Please try again.';
        })
        .finally(() => {
            loginButton.disabled = false;
            loginButton.textContent = 'Login';
        });
    });
}

/**
 * Initializes Stripe and mounts the payment elements, showing a loader during the process.
 */
async function initializePaymentElements(config) {
    const paymentElementContainer = document.getElementById("payment-element");
    if (!paymentElementContainer) {
        // console.error("Payment element container #payment-element not found.");
        return;
    }

    paymentElementContainer.innerHTML = `
        <div id="stripe-loader" style="text-align: center; padding: 40px 20px;">
            <p>Initializing secure payment form...</p>
        </div>
    `;

    if (!config.stripePublicKey) {
        paymentElementContainer.innerHTML = `
            <p style="color: red; text-align: center;">Payment system is not configured.</p>
        `;
        return;
    }

    stripe = Stripe(config.stripePublicKey);

    try {
        const response = await fetch(config.routes.createPaymentIntent, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                'X-CSRF-TOKEN': config.csrfToken
            },
            body: JSON.stringify({ services: getSelectedServiceIds().map(Number) })
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Could not create payment intent.');
        }

        const { clientSecret } = await response.json();
        if (!clientSecret) {
            elements = null;
            paymentElementContainer.innerHTML = `
                <p>No payment is required for this order.</p>
            `;
            return;
        }

        elements = stripe.elements({ clientSecret, appearance: { theme: 'stripe' } });
        const paymentElement = elements.create("payment");
        paymentElementContainer.innerHTML = '';
        paymentElement.mount(paymentElementContainer);
    } catch (error) {
        // console.error("Stripe Initialization Error:", error);
        paymentElementContainer.innerHTML = `
            <p style="color: red; text-align: center;">Could not load payment form. Please refresh and try again.</p>
        `;
    }
}

/**
 * Handles the coupon application logic.
 */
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
                services: getSelectedServiceIds().map(Number)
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
                const gstPercentage = parseFloat(document.querySelector('.tax').textContent.match(/\d+/)[0]);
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
            } else {
                messageDiv.textContent = data.message || 'Invalid coupon code.';
                messageDiv.style.color = 'red';
            }
        })
        .catch(error => {
            // console.error('Error applying coupon:', error);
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

/**
 * Initializes the service type filtering tabs.
 */
function initializeServiceTypeTabs() {
    const tabsContainer = document.querySelector('.available-service-actions');
    const servicesContainer = document.querySelector('.available-services-container');
    if (!tabsContainer || !servicesContainer) {
        // console.warn("Service type tabs or container not found, skipping initialization.");
        return;
    }

    tabsContainer.addEventListener('click', (e) => {
        if (!e.target.classList.contains('nav-link')) return;
        const clickedTab = e.target;
        tabsContainer.querySelectorAll('.nav-link').forEach(tab => tab.classList.remove('active'));
        clickedTab.classList.add('active');
        const filterType = clickedTab.textContent.trim();
        const allServiceBlocks = servicesContainer.querySelectorAll('[data-service-type]');
        allServiceBlocks.forEach(block => {
            const blockType = block.getAttribute('data-service-type');
            if (filterType === 'All Services' || filterType === blockType) {
                block.style.display = '';
            } else {
                block.style.display = 'none';
            }
        });
    });
}