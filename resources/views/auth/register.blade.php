@extends('themes.layouts.app')
@section('title', 'Register')
@section('content')
    <section class="section register-page-section">
        <div class="container">
            <div class="auth-from-section ">
                <div class="form-head">
                    <h2 class="title">Create an Account</h2>
                    <p class="description">Already have an account? <a href="{{ route('auth.loginpage') }}">Login.</a></p>
                </div>
                <form class="form-container auth-form-container" id="registerForm" novalidate>
                    @csrf
                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="text" name="first_name"
                            placeholder="First name" required>
                    </div>
                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="text" name="last_name" placeholder="Last name"
                            required>
                    </div>
                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="text" name="email"
                            placeholder="Your email address" required>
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
                        <input class="phone-input" name="phone-number" type="text" placeholder="Your phone number" />

                        <div id="country-dropdown" class="country-dropdown-menu">
                        </div>
                    </div>
                    <div class="input-field form-group select-wrapper ">
                        <select class="form-control form-select" required name="country">
                            <option value="">Select Country</option>
                            <option value="afghanistan">Afghanistan</option>
                            <option value="albania">Albania</option>
                            <option value="algeria">Algeria</option>
                            <option value="andorra">Andorra</option>
                            <option value="angola">Angola</option>
                            <option value="antigua_and_barbuda">Antigua and Barbuda</option>
                            <option value="argentina">Argentina</option>
                            <option value="armenia">Armenia</option>
                            <option value="australia">Australia</option>
                            <option value="austria">Austria</option>
                            <option value="azerbaijan">Azerbaijan</option>
                            <option value="bahamas">Bahamas</option>
                            <option value="bahrain">Bahrain</option>
                            <option value="bangladesh">Bangladesh</option>
                            <option value="barbados">Barbados</option>
                            <option value="belarus">Belarus</option>
                            <option value="belgium">Belgium</option>
                            <option value="belize">Belize</option>
                            <option value="benin">Benin</option>
                            <option value="bhutan">Bhutan</option>
                            <option value="bolivia">Bolivia</option>
                            <option value="bosnia_and_herzegovina">Bosnia and Herzegovina</option>
                            <option value="botswana">Botswana</option>
                            <option value="brazil">Brazil</option>
                            <option value="brunei">Brunei</option>
                            <option value="bulgaria">Bulgaria</option>
                            <option value="burkina_faso">Burkina Faso</option>
                            <option value="burundi">Burundi</option>
                            <option value="cabo_verde">Cabo Verde</option>
                            <option value="cambodia">Cambodia</option>
                            <option value="cameroon">Cameroon</option>
                            <option value="canada">Canada</option>
                            <option value="central_african_republic">Central African Republic</option>
                            <option value="chad">Chad</option>
                            <option value="chile">Chile</option>
                            <option value="china">China</option>
                            <option value="colombia">Colombia</option>
                            <option value="comoros">Comoros</option>
                            <option value="congo">Congo</option>
                            <option value="costa_rica">Costa Rica</option>
                            <option value="croatia">Croatia</option>
                            <option value="cuba">Cuba</option>
                            <option value="cyprus">Cyprus</option>
                            <option value="czech_republic">Czech Republic</option>
                            <option value="denmark">Denmark</option>
                            <option value="djibouti">Djibouti</option>
                            <option value="dominica">Dominica</option>
                            <option value="dominican_republic">Dominican Republic</option>
                            <option value="east_timor">East Timor</option>
                            <option value="ecuador">Ecuador</option>
                            <option value="egypt">Egypt</option>
                            <option value="el_salvador">El Salvador</option>
                            <option value="equatorial_guinea">Equatorial Guinea</option>
                            <option value="eritrea">Eritrea</option>
                            <option value="estonia">Estonia</option>
                            <option value="eswatini">Eswatini</option>
                            <option value="ethiopia">Ethiopia</option>
                            <option value="fiji">Fiji</option>
                            <option value="finland">Finland</option>
                            <option value="france">France</option>
                            <option value="gabon">Gabon</option>
                            <option value="gambia">Gambia</option>
                            <option value="georgia">Georgia</option>
                            <option value="germany">Germany</option>
                            <option value="ghana">Ghana</option>
                            <option value="greece">Greece</option>
                            <option value="grenada">Grenada</option>
                            <option value="guatemala">Guatemala</option>
                            <option value="guinea">Guinea</option>
                            <option value="guinea_bissau">Guinea-Bissau</option>
                            <option value="guyana">Guyana</option>
                            <option value="haiti">Haiti</option>
                            <option value="honduras">Honduras</option>
                            <option value="hungary">Hungary</option>
                            <option value="iceland">Iceland</option>
                            <option value="india">India</option>
                            <option value="indonesia">Indonesia</option>
                            <option value="iran">Iran</option>
                            <option value="iraq">Iraq</option>
                            <option value="ireland">Ireland</option>
                            <option value="israel">Israel</option>
                            <option value="italy">Italy</option>
                            <option value="ivory_coast">Ivory Coast</option>
                            <option value="jamaica">Jamaica</option>
                            <option value="japan">Japan</option>
                            <option value="jordan">Jordan</option>
                            <option value="kazakhstan">Kazakhstan</option>
                            <option value="kenya">Kenya</option>
                            <option value="kiribati">Kiribati</option>
                            <option value="kosovo">Kosovo</option>
                            <option value="kuwait">Kuwait</option>
                            <option value="kyrgyzstan">Kyrgyzstan</option>
                            <option value="laos">Laos</option>
                            <option value="latvia">Latvia</option>
                            <option value="lebanon">Lebanon</option>
                            <option value="lesotho">Lesotho</option>
                            <option value="liberia">Liberia</option>
                            <option value="libya">Libya</option>
                            <option value="liechtenstein">Liechtenstein</option>
                            <option value="lithuania">Lithuania</option>
                            <option value="luxembourg">Luxembourg</option>
                            <option value="madagascar">Madagascar</option>
                            <option value="malawi">Malawi</option>
                            <option value="malaysia">Malaysia</option>
                            <option value="maldives">Maldives</option>
                            <option value="mali">Mali</option>
                            <option value="malta">Malta</option>
                            <option value="marshall_islands">Marshall Islands</option>
                            <option value="mauritania">Mauritania</option>
                            <option value="mauritius">Mauritius</option>
                            <option value="mexico">Mexico</option>
                            <option value="micronesia">Micronesia</option>
                            <option value="moldova">Moldova</option>
                            <option value="monaco">Monaco</option>
                            <option value="mongolia">Mongolia</option>
                            <option value="montenegro">Montenegro</option>
                            <option value="morocco">Morocco</option>
                            <option value="mozambique">Mozambique</option>
                            <option value="myanmar">Myanmar</option>
                            <option value="namibia">Namibia</option>
                            <option value="nauru">Nauru</option>
                            <option value="nepal">Nepal</option>
                            <option value="netherlands">Netherlands</option>
                            <option value="new_zealand">New Zealand</option>
                            <option value="nicaragua">Nicaragua</option>
                            <option value="niger">Niger</option>
                            <option value="nigeria">Nigeria</option>
                            <option value="north_korea">North Korea</option>
                            <option value="north_macedonia">North Macedonia</option>
                            <option value="norway">Norway</option>
                            <option value="oman">Oman</option>
                            <option value="pakistan">Pakistan</option>
                            <option value="palau">Palau</option>
                            <option value="palestine">Palestine</option>
                            <option value="panama">Panama</option>
                            <option value="papua_new_guinea">Papua New Guinea</option>
                            <option value="paraguay">Paraguay</option>
                            <option value="peru">Peru</option>
                            <option value="philippines">Philippines</option>
                            <option value="poland">Poland</option>
                            <option value="portugal">Portugal</option>
                            <option value="qatar">Qatar</option>
                            <option value="romania">Romania</option>
                            <option value="russia">Russia</option>
                            <option value="rwanda">Rwanda</option>
                            <option value="saint_kitts_and_nevis">Saint Kitts and Nevis</option>
                            <option value="saint_lucia">Saint Lucia</option>
                            <option value="saint_vincent_and_the_grenadines">Saint Vincent and the Grenadines</option>
                            <option value="samoa">Samoa</option>
                            <option value="san_marino">San Marino</option>
                            <option value="sao_tome_and_principe">Sao Tome and Principe</option>
                            <option value="saudi_arabia">Saudi Arabia</option>
                            <option value="senegal">Senegal</option>
                            <option value="serbia">Serbia</option>
                            <option value="seychelles">Seychelles</option>
                            <option value="sierra_leone">Sierra Leone</option>
                            <option value="singapore">Singapore</option>
                            <option value="slovakia">Slovakia</option>
                            <option value="slovenia">Slovenia</option>
                            <option value="solomon_islands">Solomon Islands</option>
                            <option value="somalia">Somalia</option>
                            <option value="south_africa">South Africa</option>
                            <option value="south_korea">South Korea</option>
                            <option value="south_sudan">South Sudan</option>
                            <option value="spain">Spain</option>
                            <option value="sri_lanka">Sri Lanka</option>
                            <option value="sudan">Sudan</option>
                            <option value="suriname">Suriname</option>
                            <option value="sweden">Sweden</option>
                            <option value="switzerland">Switzerland</option>
                            <option value="syria">Syria</option>
                            <option value="taiwan">Taiwan</option>
                            <option value="tajikistan">Tajikistan</option>
                            <option value="tanzania">Tanzania</option>
                            <option value="thailand">Thailand</option>
                            <option value="togo">Togo</option>
                            <option value="tonga">Tonga</option>
                            <option value="trinidad_and_tobago">Trinidad and Tobago</option>
                            <option value="tunisia">Tunisia</option>
                            <option value="turkey">Turkey</option>
                            <option value="turkmenistan">Turkmenistan</option>
                            <option value="tuvalu">Tuvalu</option>
                            <option value="uganda">Uganda</option>
                            <option value="ukraine">Ukraine</option>
                            <option value="united_arab_emirates">United Arab Emirates</option>
                            <option value="united_kingdom">United Kingdom</option>
                            <option value="united_states">United States</option>
                            <option value="uruguay">Uruguay</option>
                            <option value="uzbekistan">Uzbekistan</option>
                            <option value="vanuatu">Vanuatu</option>
                            <option value="vatican_city">Vatican City</option>
                            <option value="venezuela">Venezuela</option>
                            <option value="vietnam">Vietnam</option>
                            <option value="yemen">Yemen</option>
                            <option value="zambia">Zambia</option>
                            <option value="zimbabwe">Zimbabwe</option>
                        </select>
                    </div>

                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="password" name="password"
                            placeholder="Min 8 characters" required>
                        <svg class="icon toggle-password" width="20" height="20" viewBox="0 0 20 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <!-- Eye closed icon (default) -->
                        <g class="eye-closed" clip-path="url(#clip0_1379_12135)">
                            <path d="M3.75 3.125L16.25 16.875" stroke="#9CA3AF" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12.1012 12.3125C11.5277 12.8379 10.7774 13.128 9.99967 13.125C9.36894 13.1249 8.75299 12.934 8.23279 12.5773C7.7126 12.2206 7.31252 11.7149 7.08513 11.1266C6.85775 10.5383 6.81372 9.8949 6.95882 9.28109C7.10392 8.66728 7.43136 8.11173 7.8981 7.6875"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M5.78125 5.35938C2.59375 6.96875 1.25 10 1.25 10C1.25 10 3.75 15.625 10 15.625C11.4645 15.6369 12.9108 15.2995 14.2188 14.6406"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M16.2969 13.211C18 11.6875 18.75 10 18.75 10C18.75 10 16.25 4.37502 10 4.37502C9.45817 4.37395 8.91721 4.41838 8.38281 4.50783"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M10.5859 6.92969C11.2505 7.05561 11.8561 7.39427 12.3113 7.89457C12.7665 8.39487 13.0466 9.02965 13.1094 9.70312"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </g>
                        <!-- Eye open icon (hidden by default) -->
                        <g class="eye-open" style="display: none;">
                            <path d="M1.25 10S3.75 4.375 10 4.375S18.75 10 18.75 10S16.25 15.625 10 15.625S1.25 10 1.25 10Z" 
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="10" r="3.125" stroke="#9CA3AF" stroke-width="1.5" 
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                            <defs>
                                <clipPath id="clip0_1379_12135">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="password" name="password_confirmation"
                            placeholder="Re-enter your password" required>
                        <svg class="icon toggle-repassword" width="20" height="20" viewBox="0 0 20 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <!-- Eye closed icon (default) -->
                        <g class="eye-closed" clip-path="url(#clip0_1379_12135)">
                            <path d="M3.75 3.125L16.25 16.875" stroke="#9CA3AF" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12.1012 12.3125C11.5277 12.8379 10.7774 13.128 9.99967 13.125C9.36894 13.1249 8.75299 12.934 8.23279 12.5773C7.7126 12.2206 7.31252 11.7149 7.08513 11.1266C6.85775 10.5383 6.81372 9.8949 6.95882 9.28109C7.10392 8.66728 7.43136 8.11173 7.8981 7.6875"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M5.78125 5.35938C2.59375 6.96875 1.25 10 1.25 10C1.25 10 3.75 15.625 10 15.625C11.4645 15.6369 12.9108 15.2995 14.2188 14.6406"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M16.2969 13.211C18 11.6875 18.75 10 18.75 10C18.75 10 16.25 4.37502 10 4.37502C9.45817 4.37395 8.91721 4.41838 8.38281 4.50783"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M10.5859 6.92969C11.2505 7.05561 11.8561 7.39427 12.3113 7.89457C12.7665 8.39487 13.0466 9.02965 13.1094 9.70312"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </g>
                        <!-- Eye open icon (hidden by default) -->
                        <g class="eye-open" style="display: none;">
                            <path d="M1.25 10S3.75 4.375 10 4.375S18.75 10 18.75 10S16.25 15.625 10 15.625S1.25 10 1.25 10Z" 
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="10" r="3.125" stroke="#9CA3AF" stroke-width="1.5" 
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                            <defs>
                                <clipPath id="clip0_1379_12135">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="input-field agree-input">
                        <label class="checkbox-wrapper" style="display: flex;align-items: center;">
                            <input type="checkbox" name="agree" class="checkbox-input" checked>
                            <span class="custom-checkbox">
                                <svg class="checkmark" viewBox="0 0 24 24">
                                    <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" fill="none" />
                                </svg>
                            </span>
                            <span class="label-text">
                                I agree to VisaVerse's <a href="/terms-and-conditions">Terms of Service</a> and <a
                                    href="/privacy-policy"> Privacy
                                    Policy</a>.
                            </span>
                        </label>
                    </div>

                    <div class="form-cta">
                        <button type="submit" class="btn-primary">Create My Account</button>
                    </div>
                </form>
                <div class="divider">
                    <span class="line"></span>
                    <span class="text">or</span>
                    <span class="line"></span>
                </div>
                <div class="google-login">
                    <a href="{{ route('auth.google') }}" class="nav-link">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1379_12166)">
                                <path
                                    d="M5.31891 14.5027L4.4835 17.6213L1.43011 17.6859C0.517594 15.9934 0 14.057 0 11.9992C0 10.0093 0.483938 8.13277 1.34175 6.48047H1.34241L4.06078 6.97884L5.25159 9.68091C5.00236 10.4075 4.86652 11.1875 4.86652 11.9992C4.86661 12.88 5.02617 13.724 5.31891 14.5027Z"
                                    fill="#FBBB00" />
                                <path
                                    d="M23.7921 9.75781C23.93 10.4837 24.0018 11.2334 24.0018 11.9996C24.0018 12.8587 23.9115 13.6967 23.7394 14.5051C23.1553 17.2558 21.6289 19.6578 19.5144 21.3576L19.5137 21.3569L16.0898 21.1822L15.6052 18.1572C17.0083 17.3343 18.1048 16.0466 18.6823 14.5051H12.2656V9.75781H18.776H23.7921Z"
                                    fill="#518EF8" />
                                <path
                                    d="M19.5114 21.3577L19.5121 21.3584C17.4556 23.0113 14.8433 24.0004 11.9996 24.0004C7.42969 24.0004 3.45652 21.4461 1.42969 17.6872L5.31848 14.5039C6.33187 17.2085 8.94089 19.1338 11.9996 19.1338C13.3143 19.1338 14.546 18.7784 15.6029 18.158L19.5114 21.3577Z"
                                    fill="#28B446" />
                                <path
                                    d="M19.6577 2.76262L15.7702 5.94525C14.6763 5.26153 13.3833 4.86656 11.9981 4.86656C8.87017 4.86656 6.21236 6.88017 5.24973 9.68175L1.3405 6.48131H1.33984C3.337 2.63077 7.36028 0 11.9981 0C14.9097 0 17.5794 1.03716 19.6577 2.76262Z"
                                    fill="#F14336" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1379_12166">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                        <span>Login with Google</span></a>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#registerForm').on('submit', function (e) {
                    // Prevent default HTML5 validation
                    e.preventDefault();

                    // Custom validation for required fields
                    var form = this;
                    var isValid = true;

                    // Validate all required fields except the agree checkbox
                    $(form).find('input[required], select[required], textarea[required]').not('[name="agree"]').each(function () {
                        if (!this.value.trim()) {
                            isValid = false;
                            this.focus();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Missing Information',
                                text: 'Please fill out all required fields.',
                                confirmButtonText: 'OK'
                            });
                            return false;
                        }
                    });

                    if (!isValid) {
                        return false;
                    }

                    // Check if the agree checkbox is checked
                    var agreeChecked = $('input[name="agree"]').is(':checked');
                    if (!agreeChecked) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Agreement Required',
                            text: 'You must agree to the Terms of Service and Privacy Policy to create an account.',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            // Focus the checkbox after alert
                            $('input[name="agree"]').focus();
                        });
                        return false;
                    }

                    // Proceed with AJAX submission
                    $.ajax({
                        url: "{{ route('auth.register') }}",
                        type: "POST",
                        data: $(form).serialize(),
                        beforeSend: function () {
                            // Show loading state
                            Swal.fire({
                                title: 'Processing...',
                                text: 'Please wait while we process your registration.',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                willOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'Registration completed successfully.',
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    window.location.href = "{{ route('auth.loginpage') }}";
                                });
                            }
                        },
                        error: function (xhr) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';

                            $.each(errors, function (key, value) {
                                errorMessage += value[0] + '<br>';
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                html: errorMessage,
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                });

                $('.toggle-password').click(function () {
                    let passwordField = $(this).siblings('input[type="password"], input[type="text"]');
                    let eyeClosedIcon = $(this).find('.eye-closed');
                    let eyeOpenIcon = $(this).find('.eye-open');

                    if (passwordField.attr('type') === 'password') {
                        // Show password
                        passwordField.attr('type', 'text');
                        eyeClosedIcon.hide();
                        eyeOpenIcon.show();
                    } else {
                        // Hide password
                        passwordField.attr('type', 'password');
                        eyeClosedIcon.show();
                        eyeOpenIcon.hide();
                    }
                });
                $('.toggle-repassword').click(function () {
                    let passwordField = $(this).siblings('input[type="password"], input[type="text"]');
                    let eyeClosedIcon = $(this).find('.eye-closed');
                    let eyeOpenIcon = $(this).find('.eye-open');

                    if (passwordField.attr('type') === 'password') {
                        // Show password
                        passwordField.attr('type', 'text');
                        eyeClosedIcon.hide();
                        eyeOpenIcon.show();
                    } else {
                        // Hide password
                        passwordField.attr('type', 'password');
                        eyeClosedIcon.show();
                        eyeOpenIcon.hide();
                    }
                });
            });
        </script>
    @endpush
@endsection