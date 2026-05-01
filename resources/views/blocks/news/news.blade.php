@push('styles')
<style>
    .newsletter-container {
        padding: 2rem;
        max-width: 500px;
        margin: 0 auto;
    }

    .newsletter-container .title {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .newsletter-form {
        display: flex;
        gap: 1rem;
        flex-direction: column;
    }

    .form-group {
        flex: 1;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .message-container {
        margin-top: 1rem;
    }


    .alert {
        padding: 0.75rem;
        border-radius: 4px;
        margin-top: 1rem;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .alert-info {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
</style>
@endpush
<!-- Latest News Section  -->
<section class="section latest-news" id="latest-news">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head">
            <div class="left">
                <h2 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h2>
            </div>
            <div class="right">
                <p class="description">
                    @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                        {!! __('messages.' . $data->description) !!}
                    @else
                        {!! $data->description !!}
                    @endif
                </p>

                <div class="btn-group">

                    <a href="{{ $data->button_link }}" class="btn btn-primary">
                        @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                            {!! __('messages.' . $data->button_text) !!}
                        @else
                            {!! $data->button_text !!}
                        @endif
                    </a>

                    <a class="btn btn-outline" id="open-newsletter-modal" href="javascript:void(0)">
                        @if(__('messages.' . $data->load_more_text) != 'messages.' . $data->load_more_text)
                            {!! __('messages.' . $data->load_more_text) !!}
                        @else
                            {!! $data->load_more_text !!}
                        @endif
                    </a>
                </div>

            </div>
        </div>
        <!-- News Cards -->
        <div class="news-cards">
            @foreach ($events as $event)
                <a href="/insight/{{ $event->slug }}" class="news-card">
                    <div class="card-image">
                        <img src="{{ asset(path: '' . $event->thumbnail) }}" alt="Immigration Tips">
                        <span class="tag">{{ $event->category->name }}</span>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <h3 class="card-title">
                                @if(__('messages.' . $event->title) != 'messages.' . $event->title)
                                    {!! __('messages.' . $event->title) !!}
                                @else
                                    {!! $event->title !!}
                                @endif
                            </h3>
                            <p class="card-description">
                                @if(__('messages.' . $event->description) != 'messages.' . $event->description)
                                    {!! __('messages.' . $event->description) !!}
                                @else
                                    {!! $event->description !!}
                                @endif
                            </p>
                        </div>
                        <div class="card-footer">
                            <span class="read-more">Read More</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<template id="newsletter-template">
    <div class="newsletter-container">
        <h2 class="title">Subscribe to Our Newsletter</h2>
        <form id="subscribeForm" class="newsletter-form">
            @csrf
            <div class="form-group">
                <input type="email" name="email" id="emailInput" class="form-control"
                    placeholder="Enter your email address" required>
            </div>
            <button type="submit" class="btn btn-primary subscribe-btn">
                Subscribe
            </button>
        </form>
        <div id="subscribeMessage" class="message-container"></div>
    </div>
</template>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("visa-modal");
        if (!modal) return;

        const modalContent = modal.querySelector(".modal-content");
        const triggerBtn = document.getElementById("open-newsletter-modal");
        const template = document.getElementById("newsletter-template");
        const closeBtn = modal.querySelector(".close-visa-modal");

        if (!modalContent || !triggerBtn || !template) return;

        let scrollPosition = 0; // Variable to store the scroll position

       const disableScroll = () => {
            scrollPosition = window.scrollY; // Capture current scroll position
            document.body.style.top = `-${scrollPosition}px`; // Set top to negative scroll
            document.body.style.position = 'fixed'; // Fix body position
            document.body.style.width = '100%'; // Ensure body takes full width
            // Add padding-right to body to prevent content shift if scrollbar disappears
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.paddingRight = `${scrollbarWidth}px`;
        };

        const enableScroll = () => {
            document.body.style.position = ''; // Remove fixed position
            document.body.style.top = ''; // Remove top offset
            document.body.style.width = ''; // Remove width
            document.body.style.paddingRight = ''; // Remove padding
            window.scrollTo(0, scrollPosition); // Restore scroll position
        };

        function closeModal() {
            modal.classList.remove("active");
            enableScroll();
        }

        triggerBtn.addEventListener("click", function (event) {
            event.preventDefault();
            const templateContent = template.content.cloneNode(true);

            modalContent.innerHTML = "";
            if (closeBtn) {
                modalContent.appendChild(closeBtn);
            }
            modalContent.appendChild(templateContent);

            modal.classList.add("active");
            disableScroll();
        });

        modal.addEventListener("click", function (event) {
            if (modalContent && !modalContent.contains(event.target) && modal.classList.contains("active")) {
                closeModal();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener("click", closeModal);
        }

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && modal.classList.contains("active")) {
                closeModal();
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $(document).on('submit', '#subscribeForm', function (e) {
            e.preventDefault();

            let email = $('#emailInput').val();
            let messageContainer = $('#subscribeMessage');

            $.ajax({
                url: '/public/newsletter/subscribe',
                type: 'POST',
                data: {
                    email: email,
                    _token: $('input[name="_token"]').val()
                },
                beforeSend: function () {
                    $('.subscribe-btn').prop('disabled', true);
                    Swal.fire({
                        title: 'Processing...',
                        didOpen: () => {
                            Swal.showLoading();
                        },
                        allowOutsideClick: false,
                        showConfirmButton: false
                    });
                },
                success: function (response) {
                    // Check if already subscribed
                    if (response.already_subscribed) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Already Subscribed!',
                            text: response.message || 'This email is already subscribed to our newsletter.',
                            confirmButtonColor: '#f59e0b',
                            confirmButtonText: 'OK',
                            position: 'top-end',
                            toast: true,
                            showConfirmButton: true,
                            timer: 4000,
                            timerProgressBar: true
                        });
                        return;
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000
                    });
                    $('#emailInput').val('');
                },
                error: function (xhr) {
                    let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage
                    });
                },
                complete: function () {
                    $('.subscribe-btn').prop('disabled', false);
                }
            });
        });
    });
</script>
@endpush