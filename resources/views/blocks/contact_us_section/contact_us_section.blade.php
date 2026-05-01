<!-- contact us section -->
<section class="section contact-us-section">
    <div class="container">
        <div class="contact-us-container">
            <div class="text-content">
                <h1 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h1>
                <p class="description">
                    @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                        {!! __('messages.' . $data->description) !!}
                    @else
                        {!! $data->description !!}
                    @endif
                </p>

                <div class="key-points-container">
                    {!! $data->content!!}
                </div>
            </div>


            <form id="contact-us-form" class="form-container" method="POST" action="{{ route('contact.submit') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Enter your name">
                    </div>
                    <div class="phone-input-container">
                        <div class="flag-dropdown" id="flag-dropdown">
                            <div id="selected-flag" class="flag"
                                style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                            <div class="arrow">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_1379_14284)">
                                        <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1379_14284">
                                            <rect width="20" height="20" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                        <div id="selected-code" class="country-code">+1</div>
                        <input class="phone-input" name="phone-number" type="text" placeholder="Enter phone" />

                        <div id="country-dropdown" class="country-dropdown-menu">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Enter your email address"
                        required>
                </div>

                <div class="form-group">
                    <input class="form-control" name="type" placeholder="Type of service you want to provide"
                        required></input>
                </div>
                <div class="form-group">
                    <textarea class="form-control" name="user_message" placeholder="Write your message here"
                        required></textarea>
                </div>
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#contact-us-form').submit(function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append('phone', $('#selected-code').text() + $('input[name="phone-number"]').val());

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Message Submitted.',
                                confirmButtonColor: '#3085d6'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $('#contact-us-form').trigger('reset');
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message || 'Something went wrong!',
                                confirmButtonColor: '#3085d6'
                            });
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';

                        if (errors) {
                            Object.keys(errors).forEach(key => {
                                errorMessage += errors[key][0] + '<br>';
                            });
                        } else {
                            errorMessage = 'Something went wrong! Please try again.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: errorMessage,
                            confirmButtonColor: '#3085d6'
                        });
                    }
                });
            });
        });
    </script>

@endpush