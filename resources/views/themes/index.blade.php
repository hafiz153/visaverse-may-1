@include('themes.layouts.header')


<div class="mainarea">
    {!! Blade::render($page['content']) !!}
</div>

@stack('styles')


@push('scripts')
    <script>
        $('.submit-success').hide();
        $(document).ready(function () {
            // console.log('ready');
            // Hide submit-success before any submission
            $('#step-form-container').show();

            // ajax form
            $('#step-form-container').submit(function (e) {
                e.preventDefault();

                // console.log('form submitted1');

               
                var form = $(this);
                var url = form.attr('action');
                var method = form.attr('method');
                var data = new FormData(this);

                // Hide success message and show form before sending
                $('.submit-success').hide();
                $('#step-form-container').show();

                $.ajax({
                    url: url,
                    type: method,
                    data: data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: function () {
                        // sweetalert
                        Swal.fire({
                            title: 'Please Wait',
                            html: 'We are submitting your form',
                            allowOutsideClick: false,
                            showCancelButton: false,
                            showConfirmButton: false,
                        });
                    },
                    success: function (response) {
                        Swal.close();
                        // Hide form and show success message
                        $('#step-form-container').hide();
                        $('.submit-success').show();
                    },
                    error: function (err) {
                        var error = '';
                        if (err.responseText) {
                            try {
                                var errors = JSON.parse(err.responseText).message;
                                $.each(errors, function (key, value) {
                                    error += value + '<br>';
                                });
                            } catch (e) {
                                error = err.responseText;
                            }
                        } else {
                            error = err.responseJSON.message;
                        }
                        Swal.fire({
                            title: "Error!",
                            html: error,
                            icon: "error",
                            button: "Ok",
                        });
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#summary-btn').on('click', function () {
                var buttonText = $(this).text().trim();

                if (buttonText === 'Confirm Purchase' && $('.service-tab.active').is(':last-child')) {
                    ///
                }
            });
        });

    </script>

    <script>
        // $(document).ready(function () {
        //     // Initially show only the first 8 cards
        //     var cards = $('.settle-in-card');
        //     cards.slice(10).hide();

        //     var loadmore = $('.settle-in-card1');
        //     loadmore.show();

        //     // Show or hide the "View More" button based on the number of hidden cards
        //     function toggleViewMoreButton() {
        //         if (cards.filter(':hidden').length > 0) {
        //             $('#view-more-btn').show();
        //         } else {
        //             $('#view-more-btn').hide();
        //             loadmore.hide();
        //         }
        //     }

        //     // Initial check to show or hide the button
        //     toggleViewMoreButton();

        //     // On click of the view more button, show the hidden cards
        //     $('#view-more-btn').on('click', function (e) {
        //         e.preventDefault();
        //         cards.filter(':hidden').slideDown();
        //         toggleViewMoreButton(); // Check again after showing cards
        //     });
        // });
    </script>

     <script>
        console.log('contact-us-form');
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
                    beforeSend: function () {
                        Swal.fire({
                            title: 'Please Wait',
                            html: 'We are submitting your form',
                            allowOutsideClick: false,
                            showCancelButton: false,
                            showConfirmButton: false,
                        });
                    },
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


@include('themes.layouts.footer')