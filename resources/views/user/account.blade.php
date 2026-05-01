@extends('layouts.user')
@section('content')

<section class="section dashboard-section">
    <div class="container">
        @include('user.dashboard-sidebar')
        <div class="dashboard-content">
            <!-- SECTION HEAD  -->
            <div class="dashboard-head-section">
                <div class="text-content">
                    <h1 class="dashboard-head-title">My Account</h1>
                    <h3 class="dashboard-head-description">Here's an overview of your Account.</h3>
                </div>
            </div>

            {{-- Display Success Message & Validation Errors --}}
            @if (session('status'))
            <div class="alert alert-success mt-4" role="alert"
                style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                {{ session('status') }}
            </div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger mt-4"
                style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('auth.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="update-info-form-container">
                    <div class="update-info-section update-personal-info">
                        <div class="form-section-title">Personal Information</div>

                        <div class="profile-picture-container">
                            <div class="profile-picture">
                                @if(auth()->user()->avatar)
                                    <img id="profile-picture-preview" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Profile Picture">
                                @else
                                    <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.6486 19.8751C20.2208 17.4067 18.0205 15.6367 15.4527 14.7976C16.7229 14.0415 17.7097 12.8893 18.2617 11.518C18.8136 10.1468 18.9002 8.63224 18.5081 7.20701C18.116 5.78178 17.2668 4.52467 16.0911 3.62873C14.9154 2.73279 13.4781 2.24756 11.9999 2.24756C10.5217 2.24756 9.08438 2.73279 7.90866 3.62873C6.73294 4.52467 5.88382 5.78178 5.49171 7.20701C5.09959 8.63224 5.18616 10.1468 5.73813 11.518C6.29009 12.8893 7.27692 14.0415 8.54708 14.7976C5.97926 15.6357 3.77895 17.4057 2.35114 19.8751C2.29878 19.9605 2.26405 20.0555 2.249 20.1545C2.23394 20.2535 2.23888 20.3545 2.2635 20.4516C2.28813 20.5487 2.33195 20.6399 2.39238 20.7197C2.45281 20.7996 2.52862 20.8666 2.61535 20.9167C2.70207 20.9667 2.79795 20.999 2.89733 21.0114C2.99671 21.0238 3.09757 21.0163 3.19397 20.9891C3.29037 20.9619 3.38034 20.9157 3.45859 20.8532C3.53684 20.7907 3.60178 20.7131 3.64958 20.6251C5.41583 17.5726 8.5377 15.7501 11.9999 15.7501C15.4621 15.7501 18.584 17.5726 20.3502 20.6251C20.398 20.7131 20.4629 20.7907 20.5412 20.8532C20.6194 20.9157 20.7094 20.9619 20.8058 20.9891C20.9022 21.0163 21.0031 21.0238 21.1024 21.0114C21.2018 20.999 21.2977 20.9667 21.3844 20.9167C21.4712 20.8666 21.547 20.7996 21.6074 20.7197C21.6678 20.6399 21.7116 20.5487 21.7363 20.4516C21.7609 20.3545 21.7658 20.2535 21.7508 20.1545C21.7357 20.0555 21.701 19.9605 21.6486 19.8751ZM6.74989 9.00011C6.74989 7.96176 7.05779 6.94672 7.63467 6.08337C8.21155 5.22001 9.03149 4.5471 9.9908 4.14974C10.9501 3.75238 12.0057 3.64841 13.0241 3.85099C14.0425 4.05356 14.978 4.55357 15.7122 5.2878C16.4464 6.02202 16.9464 6.95748 17.149 7.97589C17.3516 8.99429 17.2476 10.0499 16.8503 11.0092C16.4529 11.9685 15.78 12.7884 14.9166 13.3653C14.0533 13.9422 13.0382 14.2501 11.9999 14.2501C10.608 14.2486 9.27347 13.695 8.28922 12.7108C7.30498 11.7265 6.75138 10.392 6.74989 9.00011Z" fill="#242424"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="profile-picture-upload">
                                <label for="profile_photo" class="change-image-btn">Change Image</label>
                                <input type="file" id="profile_photo" name="profile_photo" class="hidden"
                                    accept="image/png, image/jpeg">
                                <p class="upload-hint">Png, jpeg: 500x500 px</p>
                            </div>
                        </div>
                        <div class="form-builder-group grid-cols-3">
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="name">Name</label>
                                </div>
                                <input class="input-field" autocomplete="off" type="text"
                                    value="{{ Auth::user()->name }}" name="name" required>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="Email">Email</label>
                                </div>
                                <input class="input-field" autocomplete="off" type="email" name="email"
                                    value="{{ Auth::user()->email }}" placeholder="spencer@gmail.com" required>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="contact-number">Contact Number</label>
                                </div>
                                <div class="phone-input-container">
                                    <div class="flag-dropdown" id="flag-dropdown">
                                        <div id="selected-flag" class="flag"
                                            style="background-image: url('https://flagcdn.com/w40/{{ getusercountry() }}.png');">
                                        </div>
                                        <div class="arrow">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_1379_14284)">
                                                    <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_1379_14284">
                                                        <rect width="20" height="20" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </div>
                                    </div>
                                    <div id="selected-code" class="country-code">{{ getusercountrycode() }}</div>
                                    <input autocomplete="pff" class="phone-input" name="phone_number" type="text"
                                        placeholder="Your phone number" value="{{ Auth::user()->phone_number }}" />

                                    <div id="country-dropdown" class="country-dropdown-menu">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="form-builder-group grid-cols-3">
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="gender">Gender</label>
                                </div>
                                <select class="form-builder-select" name="gender" required>
                                    <option value="">Select gender</option>
                                    <option value="male" {{ Auth::user()->gender == 'male' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="female" {{ Auth::user()->gender == 'female' ? 'selected' : ''
                                        }}>Female
                                    </option>
                                    <option value="other" {{ Auth::user()->gender == 'other' ? 'selected' : '' }}>Other
                                    </option>
                                </select>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="date_of_birth">Date of Birth</label>
                                </div>
                                <input class="input-field" type="date" name="date" value="{{ Auth::user()->date }}"
                                    max="{{ date('Y-m-d') }}" required>
                                {{-- <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_1433_23590)">
                                        <path
                                            d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z"
                                            stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1433_23590">
                                            <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                                        </clipPath>
                                    </defs>
                                </svg> --}}
                            </div>
                        </div>
                    </div>
                    <div class="update-info-section update-personal-info">
                        <div class="form-section-title">Location Information</div>
                        <div class="form-builder-group grid-cols-2">
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="address-1">Address Line 1</label>

                                </div>
                                <input class="input-field" value="{{ old('address_1', auth()->user()->address_1) }}"
                                    autocomplete="off" type="text" name="address_1" required>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="address-2">Address Line 2 (optional)</label>
                                </div>
                                <input class="input-field" autocomplete="off"
                                    value="{{ old('address_2', auth()->user()->address_2) }}" type="text"
                                    name="address_2">
                            </div>
                        </div>
                        <div class="form-builder-group grid-cols-3">
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="first-name">Country</label>
                                </div>
                                <select class="form-builder-select" name="country" required>
                                    <option value="">Select a country</option>
                                    <option value="Afghanistan" {{ Auth::user()->country == 'Afghanistan' ? 'selected' :
                                        '' }}>Afghanistan</option>
                                    <option value="Åland Islands" {{ Auth::user()->country == 'Åland Islands' ?
                                        'selected' : '' }}>Åland Islands</option>
                                    <option value="Albania" {{ Auth::user()->country == 'Albania' ? 'selected' : '' }}>
                                        Albania</option>
                                    <option value="Algeria" {{ Auth::user()->country == 'Algeria' ? 'selected' : '' }}>
                                        Algeria</option>
                                    <option value="American Samoa" {{ Auth::user()->country == 'American Samoa' ?
                                        'selected' : '' }}>American Samoa</option>
                                    <option value="Andorra" {{ Auth::user()->country == 'Andorra' ? 'selected' : '' }}>
                                        Andorra</option>
                                    <option value="Angola" {{ Auth::user()->country == 'Angola' ? 'selected' : '' }}>
                                        Angola</option>
                                    <option value="Anguilla" {{ Auth::user()->country == 'Anguilla' ? 'selected' : ''
                                        }}>
                                        Anguilla</option>
                                    <option value="Antarctica" {{ Auth::user()->country == 'Antarctica' ? 'selected' :
                                        '' }}>Antarctica</option>
                                    <option value="Antigua and Barbuda" {{ Auth::user()->country == 'Antigua and
                                        Barbuda' ? 'selected' : '' }}>Antigua and Barbuda</option>
                                    <option value="Argentina" {{ Auth::user()->country == 'Argentina' ? 'selected' : ''
                                        }}>Argentina</option>
                                    <option value="Armenia" {{ Auth::user()->country == 'Armenia' ? 'selected' : '' }}>
                                        Armenia</option>
                                    <option value="Aruba" {{ Auth::user()->country == 'Aruba' ? 'selected' : '' }}>Aruba
                                    </option>
                                    <option value="Australia" {{ Auth::user()->country == 'Australia' ? 'selected' : ''
                                        }}>Australia</option>
                                    <option value="Austria" {{ Auth::user()->country == 'Austria' ? 'selected' : '' }}>
                                        Austria</option>
                                    <option value="Azerbaijan" {{ Auth::user()->country == 'Azerbaijan' ? 'selected' :
                                        '' }}>Azerbaijan</option>
                                    <option value="Bahamas" {{ Auth::user()->country == 'Bahamas' ? 'selected' : '' }}>
                                        Bahamas</option>
                                    <option value="Bahrain" {{ Auth::user()->country == 'Bahrain' ? 'selected' : '' }}>
                                        Bahrain</option>
                                    <option value="Bangladesh" {{ Auth::user()->country == 'Bangladesh' ? 'selected' :
                                        '' }}>Bangladesh</option>
                                    <option value="Barbados" {{ Auth::user()->country == 'Barbados' ? 'selected' : ''
                                        }}>
                                        Barbados</option>
                                    <option value="Belarus" {{ Auth::user()->country == 'Belarus' ? 'selected' : '' }}>
                                        Belarus</option>
                                    <option value="Belgium" {{ Auth::user()->country == 'Belgium' ? 'selected' : '' }}>
                                        Belgium</option>
                                    <option value="Belize" {{ Auth::user()->country == 'Belize' ? 'selected' : '' }}>
                                        Belize</option>
                                    <option value="Benin" {{ Auth::user()->country == 'Benin' ? 'selected' : '' }}>Benin
                                    </option>
                                    <option value="Bermuda" {{ Auth::user()->country == 'Bermuda' ? 'selected' : '' }}>
                                        Bermuda</option>
                                    <option value="Bhutan" {{ Auth::user()->country == 'Bhutan' ? 'selected' : '' }}>
                                        Bhutan</option>
                                    <option value="Bolivia" {{ Auth::user()->country == 'Bolivia' ? 'selected' : '' }}>
                                        Bolivia</option>
                                    <option value="Bonaire, Sint Eustatius and Saba" {{ Auth::user()->country ==
                                        'Bonaire, Sint Eustatius and Saba' ? 'selected' : '' }}>Bonaire, Sint Eustatius
                                        and Saba
                                    </option>
                                    <option value="Bosnia and Herzegovina" {{ Auth::user()->country == 'Bosnia and
                                        Herzegovina' ? 'selected' : '' }}>Bosnia and Herzegovina</option>
                                    <option value="Botswana" {{ Auth::user()->country == 'Botswana' ? 'selected' : ''
                                        }}>
                                        Botswana</option>
                                    <option value="Bouvet Island" {{ Auth::user()->country == 'Bouvet Island' ?
                                        'selected' : '' }}>Bouvet Island</option>
                                    <option value="Brazil" {{ Auth::user()->country == 'Brazil' ? 'selected' : '' }}>
                                        Brazil</option>
                                    <option value="British Indian Ocean Territory" {{ Auth::user()->country == 'British
                                        Indian Ocean Territory' ? 'selected' : '' }}>British Indian Ocean Territory
                                    </option>
                                    <option value="Brunei Darussalam" {{ Auth::user()->country == 'Brunei Darussalam' ?
                                        'selected' : '' }}>Brunei Darussalam</option>
                                    <option value="Bulgaria" {{ Auth::user()->country == 'Bulgaria' ? 'selected' : ''
                                        }}>
                                        Bulgaria</option>
                                    <option value="Burkina Faso" {{ Auth::user()->country == 'Burkina Faso' ? 'selected'
                                        : '' }}>Burkina Faso</option>
                                    <option value="Burundi" {{ Auth::user()->country == 'Burundi' ? 'selected' : '' }}>
                                        Burundi</option>
                                    <option value="Cabo Verde" {{ Auth::user()->country == 'Cabo Verde' ? 'selected' :
                                        '' }}>Cabo Verde</option>
                                    <option value="Cambodia" {{ Auth::user()->country == 'Cambodia' ? 'selected' : ''
                                        }}>
                                        Cambodia</option>
                                    <option value="Cameroon" {{ Auth::user()->country == 'Cameroon' ? 'selected' : ''
                                        }}>
                                        Cameroon</option>
                                    <option value="Canada" {{ Auth::user()->country == 'Canada' ? 'selected' : '' }}>
                                        Canada</option>
                                    <option value="Cayman Islands" {{ Auth::user()->country == 'Cayman Islands' ?
                                        'selected' : '' }}>Cayman Islands</option>
                                    <option value="Central African Republic" {{ Auth::user()->country == 'Central
                                        African Republic' ? 'selected' : '' }}>Central African Republic</option>
                                    <option value="Chad" {{ Auth::user()->country == 'Chad' ? 'selected' : '' }}>Chad
                                    </option>
                                    <option value="Chile" {{ Auth::user()->country == 'Chile' ? 'selected' : '' }}>Chile
                                    </option>
                                    <option value="China" {{ Auth::user()->country == 'China' ? 'selected' : '' }}>China
                                    </option>
                                    <option value="Christmas Island" {{ Auth::user()->country == 'Christmas Island' ?
                                        'selected' : '' }}>Christmas Island</option>
                                    <option value="Cocos (Keeling) Islands" {{ Auth::user()->country == 'Cocos (Keeling)
                                        Islands' ? 'selected' : '' }}>Cocos (Keeling) Islands</option>
                                    <option value="Colombia" {{ Auth::user()->country == 'Colombia' ? 'selected' : ''
                                        }}>
                                        Colombia</option>
                                    <option value="Comoros" {{ Auth::user()->country == 'Comoros' ? 'selected' : '' }}>
                                        Comoros</option>
                                    <option value="Congo" {{ Auth::user()->country == 'Congo' ? 'selected' : '' }}>Congo
                                    </option>
                                    <option value="Congo, Democratic Republic of the" {{ Auth::user()->country ==
                                        'Congo, Democratic Republic of the' ? 'selected' : '' }}>Congo, Democratic
                                        Republic of
                                        the</option>
                                    <option value="Cook Islands" {{ Auth::user()->country == 'Cook Islands' ? 'selected'
                                        : '' }}>Cook Islands</option>
                                    <option value="Costa Rica" {{ Auth::user()->country == 'Costa Rica' ? 'selected' :
                                        '' }}>Costa Rica</option>
                                    <option value="Côte d'Ivoire" {{ Auth::user()->country == "Côte d'Ivoire" ?
                                        'selected' : '' }}>Côte d'Ivoire</option>
                                    <option value="Croatia" {{ Auth::user()->country == 'Croatia' ? 'selected' : '' }}>
                                        Croatia</option>
                                    <option value="Cuba" {{ Auth::user()->country == 'Cuba' ? 'selected' : '' }}>Cuba
                                    </option>
                                    <option value="Curaçao" {{ Auth::user()->country == 'Curaçao' ? 'selected' : '' }}>
                                        Curaçao</option>
                                    <option value="Cyprus" {{ Auth::user()->country == 'Cyprus' ? 'selected' : '' }}>
                                        Cyprus</option>
                                    <option value="Czechia" {{ Auth::user()->country == 'Czechia' ? 'selected' : '' }}>
                                        Czechia</option>
                                    <option value="Denmark" {{ Auth::user()->country == 'Denmark' ? 'selected' : '' }}>
                                        Denmark</option>
                                    <option value="Djibouti" {{ Auth::user()->country == 'Djibouti' ? 'selected' : ''
                                        }}>
                                        Djibouti</option>
                                    <option value="Dominica" {{ Auth::user()->country == 'Dominica' ? 'selected' : ''
                                        }}>
                                        Dominica</option>
                                    <option value="Dominican Republic" {{ Auth::user()->country == 'Dominican Republic'
                                        ? 'selected' : '' }}>Dominican Republic</option>
                                    <option value="Ecuador" {{ Auth::user()->country == 'Ecuador' ? 'selected' : '' }}>
                                        Ecuador</option>
                                    <option value="Egypt" {{ Auth::user()->country == 'Egypt' ? 'selected' : '' }}>Egypt
                                    </option>
                                    <option value="El Salvador" {{ Auth::user()->country == 'El Salvador' ? 'selected' :
                                        '' }}>El Salvador</option>
                                    <option value="Equatorial Guinea" {{ Auth::user()->country == 'Equatorial Guinea' ?
                                        'selected' : '' }}>Equatorial Guinea</option>
                                    <option value="Eritrea" {{ Auth::user()->country == 'Eritrea' ? 'selected' : '' }}>
                                        Eritrea</option>
                                    <option value="Estonia" {{ Auth::user()->country == 'Estonia' ? 'selected' : '' }}>
                                        Estonia</option>
                                    <option value="Eswatini" {{ Auth::user()->country == 'Eswatini' ? 'selected' : ''
                                        }}>
                                        Eswatini</option>
                                    <option value="Ethiopia" {{ Auth::user()->country == 'Ethiopia' ? 'selected' : ''
                                        }}>
                                        Ethiopia</option>
                                    <option value="Falkland Islands (Malvinas)" {{ Auth::user()->country == 'Falkland
                                        Islands (Malvinas)' ? 'selected' : '' }}>Falkland Islands (Malvinas)</option>
                                    <option value="Faroe Islands" {{ Auth::user()->country == 'Faroe Islands' ?
                                        'selected' : '' }}>Faroe Islands</option>
                                    <option value="Fiji" {{ Auth::user()->country == 'Fiji' ? 'selected' : '' }}>Fiji
                                    </option>
                                    <option value="Finland" {{ Auth::user()->country == 'Finland' ? 'selected' : '' }}>
                                        Finland</option>
                                    <option value="France" {{ Auth::user()->country == 'France' ? 'selected' : '' }}>
                                        France</option>
                                    <option value="French Guiana" {{ Auth::user()->country == 'French Guiana' ?
                                        'selected' : '' }}>French Guiana</option>
                                    <option value="French Polynesia" {{ Auth::user()->country == 'French Polynesia' ?
                                        'selected' : '' }}>French Polynesia</option>
                                    <option value="French Southern Territories" {{ Auth::user()->country == 'French
                                        Southern Territories' ? 'selected' : '' }}>French Southern Territories</option>
                                    <option value="Gabon" {{ Auth::user()->country == 'Gabon' ? 'selected' : '' }}>Gabon
                                    </option>
                                    <option value="Gambia" {{ Auth::user()->country == 'Gambia' ? 'selected' : '' }}>
                                        Gambia</option>
                                    <option value="Georgia" {{ Auth::user()->country == 'Georgia' ? 'selected' : '' }}>
                                        Georgia</option>
                                    <option value="Germany" {{ Auth::user()->country == 'Germany' ? 'selected' : '' }}>
                                        Germany</option>
                                    <option value="Ghana" {{ Auth::user()->country == 'Ghana' ? 'selected' : '' }}>Ghana
                                    </option>
                                    <option value="Gibraltar" {{ Auth::user()->country == 'Gibraltar' ? 'selected' : ''
                                        }}>Gibraltar</option>
                                    <option value="Greece" {{ Auth::user()->country == 'Greece' ? 'selected' : '' }}>
                                        Greece</option>
                                    <option value="Greenland" {{ Auth::user()->country == 'Greenland' ? 'selected' : ''
                                        }}>Greenland</option>
                                    <option value="Grenada" {{ Auth::user()->country == 'Grenada' ? 'selected' : '' }}>
                                        Grenada</option>
                                    <option value="Guadeloupe" {{ Auth::user()->country == 'Guadeloupe' ? 'selected' :
                                        '' }}>Guadeloupe</option>
                                    <option value="Guam" {{ Auth::user()->country == 'Guam' ? 'selected' : '' }}>Guam
                                    </option>
                                    <option value="Guatemala" {{ Auth::user()->country == 'Guatemala' ? 'selected' : ''
                                        }}>Guatemala</option>
                                    <option value="Guernsey" {{ Auth::user()->country == 'Guernsey' ? 'selected' : ''
                                        }}>
                                        Guernsey</option>
                                    <option value="Guinea" {{ Auth::user()->country == 'Guinea' ? 'selected' : '' }}>
                                        Guinea</option>
                                    <option value="Guinea-Bissau" {{ Auth::user()->country == 'Guinea-Bissau' ?
                                        'selected' : '' }}>Guinea-Bissau</option>
                                    <option value="Guyana" {{ Auth::user()->country == 'Guyana' ? 'selected' : '' }}>
                                        Guyana</option>
                                    <option value="Haiti" {{ Auth::user()->country == 'Haiti' ? 'selected' : '' }}>Haiti
                                    </option>
                                    <option value="Heard Island and McDonald Islands" {{ Auth::user()->country == 'Heard
                                        Island and McDonald Islands' ? 'selected' : '' }}>Heard Island and McDonald
                                        Islands</option>
                                    <option value="Holy See" {{ Auth::user()->country == 'Holy See' ? 'selected' : ''
                                        }}>
                                        Holy See</option>
                                    <option value="Honduras" {{ Auth::user()->country == 'Honduras' ? 'selected' : ''
                                        }}>
                                        Honduras</option>
                                    <option value="Hong Kong" {{ Auth::user()->country == 'Hong Kong' ? 'selected' : ''
                                        }}>Hong Kong</option>
                                    <option value="Hungary" {{ Auth::user()->country == 'Hungary' ? 'selected' : '' }}>
                                        Hungary</option>
                                    <option value="Iceland" {{ Auth::user()->country == 'Iceland' ? 'selected' : '' }}>
                                        Iceland</option>
                                    <option value="India" {{ Auth::user()->country == 'India' ? 'selected' : '' }}>India
                                    </option>
                                    <option value="Indonesia" {{ Auth::user()->country == 'Indonesia' ? 'selected' : ''
                                        }}>Indonesia</option>
                                    <option value="Iran" {{ Auth::user()->country == 'Iran' ? 'selected' : '' }}>Iran
                                    </option>
                                    <option value="Iraq" {{ Auth::user()->country == 'Iraq' ? 'selected' : '' }}>Iraq
                                    </option>
                                    <option value="Ireland" {{ Auth::user()->country == 'Ireland' ? 'selected' : '' }}>
                                        Ireland</option>
                                    <option value="Isle of Man" {{ Auth::user()->country == 'Isle of Man' ? 'selected' :
                                        '' }}>Isle of Man</option>
                                    <option value="Israel" {{ Auth::user()->country == 'Israel' ? 'selected' : '' }}>
                                        Israel</option>
                                    <option value="Italy" {{ Auth::user()->country == 'Italy' ? 'selected' : '' }}>Italy
                                    </option>
                                    <option value="Jamaica" {{ Auth::user()->country == 'Jamaica' ? 'selected' : '' }}>
                                        Jamaica</option>
                                    <option value="Japan" {{ Auth::user()->country == 'Japan' ? 'selected' : '' }}>Japan
                                    </option>
                                    <option value="Jersey" {{ Auth::user()->country == 'Jersey' ? 'selected' : '' }}>
                                        Jersey</option>
                                    <option value="Jordan" {{ Auth::user()->country == 'Jordan' ? 'selected' : '' }}>
                                        Jordan</option>
                                    <option value="Kazakhstan" {{ Auth::user()->country == 'Kazakhstan' ? 'selected' :
                                        '' }}>Kazakhstan</option>
                                    <option value="Kenya" {{ Auth::user()->country == 'Kenya' ? 'selected' : '' }}>Kenya
                                    </option>
                                    <option value="Kiribati" {{ Auth::user()->country == 'Kiribati' ? 'selected' : ''
                                        }}>
                                        Kiribati</option>
                                    <option value="Korea, Democratic People's Republic of" {{ Auth::user()->country ==
                                        "Korea, Democratic People's Republic of" ? 'selected' : '' }}>Korea, Democratic
                                        People's Republic of</option>
                                    <option value="Korea, Republic of" {{ Auth::user()->country == 'Korea, Republic of'
                                        ? 'selected' : '' }}>Korea, Republic of</option>
                                    <option value="Kuwait" {{ Auth::user()->country == 'Kuwait' ? 'selected' : '' }}>
                                        Kuwait</option>
                                    <option value="Kyrgyzstan" {{ Auth::user()->country == 'Kyrgyzstan' ? 'selected' :
                                        '' }}>Kyrgyzstan</option>
                                    <option value="Lao People's Democratic Republic" {{ Auth::user()->country == "Lao
                                        People's Democratic Republic" ? 'selected' : '' }}>Lao People's Democratic
                                        Republic</option>
                                    <option value="Latvia" {{ Auth::user()->country == 'Latvia' ? 'selected' : '' }}>
                                        Latvia</option>
                                    <option value="Lebanon" {{ Auth::user()->country == 'Lebanon' ? 'selected' : '' }}>
                                        Lebanon</option>
                                    <option value="Lesotho" {{ Auth::user()->country == 'Lesotho' ? 'selected' : '' }}>
                                        Lesotho</option>
                                    <option value="Liberia" {{ Auth::user()->country == 'Liberia' ? 'selected' : '' }}>
                                        Liberia</option>
                                    <option value="Libya" {{ Auth::user()->country == 'Libya' ? 'selected' : '' }}>Libya
                                    </option>
                                    <option value="Liechtenstein" {{ Auth::user()->country == 'Liechtenstein' ?
                                        'selected' : '' }}>Liechtenstein</option>
                                    <option value="Lithuania" {{ Auth::user()->country == 'Lithuania' ? 'selected' : ''
                                        }}>Lithuania</option>
                                    <option value="Luxembourg" {{ Auth::user()->country == 'Luxembourg' ? 'selected' :
                                        '' }}>Luxembourg</option>
                                    <option value="Macao" {{ Auth::user()->country == 'Macao' ? 'selected' : '' }}>Macao
                                    </option>
                                    <option value="Madagascar" {{ Auth::user()->country == 'Madagascar' ? 'selected' :
                                        '' }}>Madagascar</option>
                                    <option value="Malawi" {{ Auth::user()->country == 'Malawi' ? 'selected' : '' }}>
                                        Malawi</option>
                                    <option value="Malaysia" {{ Auth::user()->country == 'Malaysia' ? 'selected' : ''
                                        }}>
                                        Malaysia</option>
                                    <option value="Maldives" {{ Auth::user()->country == 'Maldives' ? 'selected' : ''
                                        }}>
                                        Maldives</option>
                                    <option value="Mali" {{ Auth::user()->country == 'Mali' ? 'selected' : '' }}>Mali
                                    </option>
                                    <option value="Malta" {{ Auth::user()->country == 'Malta' ? 'selected' : '' }}>Malta
                                    </option>
                                    <option value="Marshall Islands" {{ Auth::user()->country == 'Marshall Islands' ?
                                        'selected' : '' }}>Marshall Islands</option>
                                    <option value="Martinique" {{ Auth::user()->country == 'Martinique' ? 'selected' :
                                        '' }}>Martinique</option>
                                    <option value="Mauritania" {{ Auth::user()->country == 'Mauritania' ? 'selected' :
                                        '' }}>Mauritania</option>
                                    <option value="Mauritius" {{ Auth::user()->country == 'Mauritius' ? 'selected' : ''
                                        }}>Mauritius</option>
                                    <option value="Mayotte" {{ Auth::user()->country == 'Mayotte' ? 'selected' : '' }}>
                                        Mayotte</option>
                                    <option value="Mexico" {{ Auth::user()->country == 'Mexico' ? 'selected' : '' }}>
                                        Mexico</option>
                                    <option value="Micronesia, Federated States of" {{ Auth::user()->country ==
                                        'Micronesia, Federated States of' ? 'selected' : '' }}>
                                        Micronesia, Federated States of</option>
                                    <option value="Moldova" {{ Auth::user()->country == 'Moldova' ? 'selected' : '' }}>
                                        Moldova</option>
                                    <option value="Monaco" {{ Auth::user()->country == 'Monaco' ? 'selected' : '' }}>
                                        Monaco</option>
                                    <option value="Mongolia" {{ Auth::user()->country == 'Mongolia' ? 'selected' : ''
                                        }}>
                                        Mongolia</option>
                                    <option value="Montenegro" {{ Auth::user()->country == 'Montenegro' ? 'selected' :
                                        '' }}>Montenegro</option>
                                    <option value="Montserrat" {{ Auth::user()->country == 'Montserrat' ? 'selected' :
                                        '' }}>Montserrat</option>
                                    <option value="Morocco" {{ Auth::user()->country == 'Morocco' ? 'selected' : '' }}>
                                        Morocco</option>
                                    <option value="Mozambique" {{ Auth::user()->country == 'Mozambique' ? 'selected' :
                                        '' }}>Mozambique</option>
                                    <option value="Myanmar" {{ Auth::user()->country == 'Myanmar' ? 'selected' : '' }}>
                                        Myanmar</option>
                                    <option value="Namibia" {{ Auth::user()->country == 'Namibia' ? 'selected' : '' }}>
                                        Namibia</option>
                                    <option value="Nauru" {{ Auth::user()->country == 'Nauru' ? 'selected' : '' }}>Nauru
                                    </option>
                                    <option value="Nepal" {{ Auth::user()->country == 'Nepal' ? 'selected' : '' }}>Nepal
                                    </option>
                                    <option value="Netherlands" {{ Auth::user()->country == 'Netherlands' ? 'selected' :
                                        '' }}>Netherlands</option>
                                    <option value="New Caledonia" {{ Auth::user()->country == 'New Caledonia' ?
                                        'selected' : '' }}>New Caledonia</option>
                                    <option value="New Zealand" {{ Auth::user()->country == 'New Zealand' ? 'selected' :
                                        '' }}>New Zealand</option>
                                    <option value="Nicaragua" {{ Auth::user()->country == 'Nicaragua' ? 'selected' : ''
                                        }}>Nicaragua</option>
                                    <option value="Niger" {{ Auth::user()->country == 'Niger' ? 'selected' : '' }}>Niger
                                    </option>
                                    <option value="Nigeria" {{ Auth::user()->country == 'Nigeria' ? 'selected' : '' }}>
                                        Nigeria</option>
                                    <option value="Niue" {{ Auth::user()->country == 'Niue' ? 'selected' : '' }}>Niue
                                    </option>
                                    <option value="Norfolk Island" {{ Auth::user()->country == 'Norfolk Island' ?
                                        'selected' : '' }}>Norfolk Island</option>
                                    <option value="Northern Mariana Islands" {{ Auth::user()->country == 'Northern
                                        Mariana Islands' ? 'selected' : '' }}>Northern Mariana Islands</option>
                                    <option value="Norway" {{ Auth::user()->country == 'Norway' ? 'selected' : '' }}>
                                        Norway</option>
                                    <option value="Oman" {{ Auth::user()->country == 'Oman' ? 'selected' : '' }}>Oman
                                    </option>
                                    <option value="Pakistan" {{ Auth::user()->country == 'Pakistan' ? 'selected' : ''
                                        }}>
                                        Pakistan</option>
                                    <option value="Palau" {{ Auth::user()->country == 'Palau' ? 'selected' : '' }}>Palau
                                    </option>
                                    <option value="Palestine, State of" {{ Auth::user()->country == 'Palestine, State
                                        of' ? 'selected' : '' }}>Palestine, State of</option>
                                    <option value="Panama" {{ Auth::user()->country == 'Panama' ? 'selected' : '' }}>
                                        Panama</option>
                                    <option value="Papua New Guinea" {{ Auth::user()->country == 'Papua New Guinea' ?
                                        'selected' : '' }}>Papua New Guinea</option>
                                    <option value="Paraguay" {{ Auth::user()->country == 'Paraguay' ? 'selected' : ''
                                        }}>
                                        Paraguay</option>
                                    <option value="Peru" {{ Auth::user()->country == 'Peru' ? 'selected' : '' }}>Peru
                                    </option>
                                    <option value="Philippines" {{ Auth::user()->country == 'Philippines' ? 'selected' :
                                        '' }}>Philippines</option>
                                    <option value="Pitcairn" {{ Auth::user()->country == 'Pitcairn' ? 'selected' : ''
                                        }}>
                                        Pitcairn</option>
                                    <option value="Poland" {{ Auth::user()->country == 'Poland' ? 'selected' : '' }}>
                                        Poland</option>
                                    <option value="Portugal" {{ Auth::user()->country == 'Portugal' ? 'selected' : ''
                                        }}>
                                        Portugal</option>
                                    <option value="Puerto Rico" {{ Auth::user()->country == 'Puerto Rico' ? 'selected' :
                                        '' }}>Puerto Rico</option>
                                    <option value="Qatar" {{ Auth::user()->country == 'Qatar' ? 'selected' : '' }}>Qatar
                                    </option>
                                    <option value="Réunion" {{ Auth::user()->country == 'Réunion' ? 'selected' : '' }}>
                                        Réunion</option>
                                    <option value="Romania" {{ Auth::user()->country == 'Romania' ? 'selected' : '' }}>
                                        Romania</option>
                                    <option value="Russian Federation" {{ Auth::user()->country == 'Russian Federation'
                                        ? 'selected' : '' }}>Russian Federation</option>
                                    <option value="Rwanda" {{ Auth::user()->country == 'Rwanda' ? 'selected' : '' }}>
                                        Rwanda</option>
                                    <option value="Saint Barthélemy" {{ Auth::user()->country == 'Saint Barthélemy' ?
                                        'selected' : '' }}>Saint Barthélemy</option>
                                    <option value="Saint Helena, Ascension and Tristan da Cunha" {{ Auth::user()->
                                        country == 'Saint Helena, Ascension and Tristan da Cunha' ? 'selected' : ''
                                        }}>Saint Helena, Ascension and Tristan da Cunha</option>
                                    <option value="Saint Kitts and Nevis" {{ Auth::user()->country == 'Saint Kitts and
                                        Nevis' ? 'selected' : '' }}>Saint Kitts and Nevis</option>
                                    <option value="Saint Lucia" {{ Auth::user()->country == 'Saint Lucia' ? 'selected' :
                                        '' }}>Saint Lucia</option>
                                    <option value="Saint Martin (French part)" {{ Auth::user()->country == 'Saint Martin
                                        (French part)' ? 'selected' : '' }}>Saint Martin (French part)</option>
                                    <option value="Saint Pierre and Miquelon" {{ Auth::user()->country == 'Saint Pierre
                                        and Miquelon' ? 'selected' : '' }}>Saint Pierre and Miquelon</option>
                                    <option value="Saint Vincent and the Grenadines" {{ Auth::user()->country == 'Saint
                                        Vincent and the Grenadines' ? 'selected' : '' }}>Saint Vincent and the
                                        Grenadines</option>
                                    <option value="Samoa" {{ Auth::user()->country == 'Samoa' ? 'selected' : '' }}>Samoa
                                    </option>
                                    <option value="San Marino" {{ Auth::user()->country == 'San Marino' ? 'selected' :
                                        '' }}>San Marino</option>
                                    <option value="Sao Tome and Principe" {{ Auth::user()->country == 'Sao Tome and
                                        Principe' ? 'selected' : '' }}>Sao Tome and Principe</option>
                                    <option value="Saudi Arabia" {{ Auth::user()->country == 'Saudi Arabia' ? 'selected'
                                        : '' }}>Saudi Arabia</option>
                                    <option value="Senegal" {{ Auth::user()->country == 'Senegal' ? 'selected' : '' }}>
                                        Senegal</option>
                                    <option value="Serbia" {{ Auth::user()->country == 'Serbia' ? 'selected' : '' }}>
                                        Serbia</option>
                                    <option value="Seychelles" {{ Auth::user()->country == 'Seychelles' ? 'selected' :
                                        '' }}>Seychelles</option>
                                    <option value="Sierra Leone" {{ Auth::user()->country == 'Sierra Leone' ? 'selected'
                                        : '' }}>Sierra Leone</option>
                                    <option value="Singapore" {{ Auth::user()->country == 'Singapore' ? 'selected' : ''
                                        }}>Singapore</option>
                                    <option value="Sint Maarten (Dutch part)" {{ Auth::user()->country == 'Sint Maarten
                                        (Dutch part)' ? 'selected' : '' }}>Sint Maarten (Dutch part)</option>
                                    <option value="Slovakia" {{ Auth::user()->country == 'Slovakia' ? 'selected' : ''
                                        }}>
                                        Slovakia</option>
                                    <option value="Slovenia" {{ Auth::user()->country == 'Slovenia' ? 'selected' : ''
                                        }}>
                                        Slovenia</option>
                                    <option value="Solomon Islands" {{ Auth::user()->country == 'Solomon Islands' ?
                                        'selected' : '' }}>Solomon Islands</option>
                                    <option value="Somalia" {{ Auth::user()->country == 'Somalia' ? 'selected' : '' }}>
                                        Somalia</option>
                                    <option value="South Africa" {{ Auth::user()->country == 'South Africa' ? 'selected'
                                        : '' }}>South Africa</option>
                                    <option value="South Georgia and the South Sandwich Islands" {{ Auth::user()->
                                        country == 'South Georgia and the South Sandwich Islands' ? 'selected' : ''
                                        }}>South Georgia and the South Sandwich Islands</option>
                                    <option value="South Sudan" {{ Auth::user()->country == 'South Sudan' ? 'selected' :
                                        '' }}>South Sudan</option>
                                    <option value="Spain" {{ Auth::user()->country == 'Spain' ? 'selected' : '' }}>Spain
                                    </option>
                                    <option value="Sri Lanka" {{ Auth::user()->country == 'Sri Lanka' ? 'selected' : ''
                                        }}>Sri Lanka</option>
                                    <option value="Sudan" {{ Auth::user()->country == 'Sudan' ? 'selected' : '' }}>Sudan
                                    </option>
                                    <option value="Suriname" {{ Auth::user()->country == 'Suriname' ? 'selected' : ''
                                        }}>
                                        Suriname</option>
                                    <option value="Svalbard and Jan Mayen" {{ Auth::user()->country == 'Svalbard and Jan
                                        Mayen' ? 'selected' : '' }}>Svalbard and Jan Mayen</option>
                                    <option value="Sweden" {{ Auth::user()->country == 'Sweden' ? 'selected' : '' }}>
                                        Sweden</option>
                                    <option value="Switzerland" {{ Auth::user()->country == 'Switzerland' ? 'selected' :
                                        '' }}>Switzerland</option>
                                    <option value="Syrian Arab Republic" {{ Auth::user()->country == 'Syrian Arab
                                        Republic' ? 'selected' : '' }}>Syrian Arab Republic</option>
                                    <option value="Taiwan" {{ Auth::user()->country == 'Taiwan' ? 'selected' : '' }}>
                                        Taiwan</option>
                                    <option value="Tajikistan" {{ Auth::user()->country == 'Tajikistan' ? 'selected' :
                                        '' }}>Tajikistan</option>
                                    <option value="Tanzania" {{ Auth::user()->country == 'Tanzania' ? 'selected' : ''
                                        }}>
                                        Tanzania</option>
                                    <option value="Thailand" {{ Auth::user()->country == 'Thailand' ? 'selected' : ''
                                        }}>
                                        Thailand</option>
                                    <option value="Timor-Leste" {{ Auth::user()->country == 'Timor-Leste' ? 'selected' :
                                        '' }}>Timor-Leste</option>
                                    <option value="Togo" {{ Auth::user()->country == 'Togo' ? 'selected' : '' }}>Togo
                                    </option>
                                    <option value="Tokelau" {{ Auth::user()->country == 'Tokelau' ? 'selected' : '' }}>
                                        Tokelau</option>
                                    <option value="Tonga" {{ Auth::user()->country == 'Tonga' ? 'selected' : '' }}>Tonga
                                    </option>
                                    <option value="Trinidad and Tobago" {{ Auth::user()->country == 'Trinidad and
                                        Tobago' ? 'selected' : '' }}>Trinidad and Tobago</option>
                                    <option value="Tunisia" {{ Auth::user()->country == 'Tunisia' ? 'selected' : '' }}>
                                        Tunisia</option>
                                    <option value="Turkey" {{ Auth::user()->country == 'Turkey' ? 'selected' : '' }}>
                                        Turkey</option>
                                    <option value="Turkmenistan" {{ Auth::user()->country == 'Turkmenistan' ? 'selected'
                                        : '' }}>Turkmenistan</option>
                                    <option value="Turks and Caicos Islands" {{ Auth::user()->country == 'Turks and
                                        Caicos Islands' ? 'selected' : '' }}>Turks and Caicos Islands</option>
                                    <option value="Tuvalu" {{ Auth::user()->country == 'Tuvalu' ? 'selected' : '' }}>
                                        Tuvalu</option>
                                    <option value="Uganda" {{ Auth::user()->country == 'Uganda' ? 'selected' : '' }}>
                                        Uganda</option>
                                    <option value="Ukraine" {{ Auth::user()->country == 'Ukraine' ? 'selected' : '' }}>
                                        Ukraine</option>
                                    <option value="United Arab Emirates" {{ Auth::user()->country == 'United Arab
                                        Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                                    <option value="United Kingdom" {{ Auth::user()->country == 'United Kingdom' ?
                                        'selected' : '' }}>United Kingdom</option>
                                    <option value="United States" {{ Auth::user()->country == 'United States' ?
                                        'selected' : '' }}>United States</option>
                                    <option value="United States Minor Outlying Islands" {{ Auth::user()->country ==
                                        'United States Minor Outlying Islands' ? 'selected' : '' }}>United States Minor
                                        Outlying Islands</option>
                                    <option value="Uruguay" {{ Auth::user()->country == 'Uruguay' ? 'selected' : '' }}>
                                        Uruguay</option>
                                    <option value="Uzbekistan" {{ Auth::user()->country == 'Uzbekistan' ? 'selected' :
                                        '' }}>Uzbekistan</option>
                                    <option value="Vanuatu" {{ Auth::user()->country == 'Vanuatu' ? 'selected' : '' }}>
                                        Vanuatu</option>
                                    <option value="Venezuela" {{ Auth::user()->country == 'Venezuela' ? 'selected' : ''
                                        }}>Venezuela</option>
                                    <option value="Viet Nam" {{ Auth::user()->country == 'Viet Nam' ? 'selected' : ''
                                        }}>
                                        Viet Nam</option>
                                    <option value="Virgin Islands, British" {{ Auth::user()->country == 'Virgin Islands,
                                        British' ? 'selected' : '' }}>Virgin Islands, British</option>
                                    <option value="Virgin Islands, U.S." {{ Auth::user()->country == 'Virgin Islands,
                                        U.S.' ? 'selected' : '' }}>Virgin Islands, U.S.</option>
                                    <option value="Wallis and Futuna" {{ Auth::user()->country == 'Wallis and Futuna' ?
                                        'selected' : '' }}>Wallis and Futuna</option>
                                    <option value="Western Sahara" {{ Auth::user()->country == 'Western Sahara' ?
                                        'selected' : '' }}>Western Sahara</option>
                                    <option value="Yemen" {{ Auth::user()->country == 'Yemen' ? 'selected' : '' }}>Yemen
                                    </option>
                                    <option value="Zambia" {{ Auth::user()->country == 'Zambia' ? 'selected' : '' }}>
                                        Zambia</option>
                                    <option value="Zimbabwe" {{ Auth::user()->country == 'Zimbabwe' ? 'selected' : ''
                                        }}>
                                        Zimbabwe</option>
                                </select>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="city">City</label>

                                </div>
                                <input class="input-field" value="{{ old('city', auth()->user()->city) }}"
                                    autocomplete="off" type="text" name="city" required>
                            </div>
                            <div class="form-builder-input">
                                <div class="input-label">
                                    <label for="zip">ZIP / Postal Code</label>
                                </div>
                                <input class="input-field" value="{{ old('zip', auth()->user()->zip) }}"
                                    autocomplete="off" type="text" name="zip" required>
                            </div>
                        </div>
                    </div>
                    <div class="update-info-section update-password-info">
                        <div class="form-section-title">Change Password</div>
                        <div class="form-builder-group grid-cols-3">
                            @if (!auth()->user()->is_google_user)
                            <div class="form-builder-input password-input-group">
                                <label for="current_password">Current Password</label>
                                <div class="input-eye-wrapper">
                                    <input class="input-field" id="current_password" type="password"
                                        name="current_password" placeholder="Your current password">
                                    <button type="button" class="eye-toggle-btn" data-target="current_password"
                                        tabindex="-1">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M1 10C1 10 4.54545 4 10 4C15.4545 4 19 10 19 10C19 10 15.4545 16 10 16C4.54545 16 1 10 1 10Z"
                                                stroke="#888" stroke-width="2" />
                                            <circle cx="10" cy="10" r="3" stroke="#888" stroke-width="2" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            @endif
                            <div class="form-builder-input password-input-group">
                                <label for="new_password">New Password</label>
                                <div class="input-eye-wrapper">
                                    <input class="input-field" id="new_password" type="password" name="new_password"
                                        placeholder="New password">
                                    <button type="button" class="eye-toggle-btn" data-target="new_password"
                                        tabindex="-1">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M1 10C1 10 4.54545 4 10 4C15.4545 4 19 10 19 10C19 10 15.4545 16 10 16C4.54545 16 1 10 1 10Z"
                                                stroke="#888" stroke-width="2" />
                                            <circle cx="10" cy="10" r="3" stroke="#888" stroke-width="2" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="form-builder-input password-input-group">
                                <label for="new_password_confirmation">Confirm New Password</label>
                                <div class="input-eye-wrapper">
                                    <input class="input-field" id="new_password_confirmation" type="password"
                                        name="new_password_confirmation" placeholder="Confirm new password">
                                    <button type="button" class="eye-toggle-btn" data-target="new_password_confirmation"
                                        tabindex="-1">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M1 10C1 10 4.54545 4 10 4C15.4545 4 19 10 19 10C19 10 15.4545 16 10 16C4.54545 16 1 10 1 10Z"
                                                stroke="#888" stroke-width="2" />
                                            <circle cx="10" cy="10" r="3" stroke="#888" stroke-width="2" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>
                <div class="submit-section">
                    <div class="form-builder-input">
                        <button type="submit" class="btn btn-primary">Update Information</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('style')
<style>
    .input-eye-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-eye-wrapper .input-field {
        width: 100%;
        padding-right: 2.5rem;
    }

    .eye-toggle-btn {
        background: none;
        border: none;
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        height: 100%;
    }

    .eye-toggle-btn svg {
        display: block;
    }
</style>
@endpush
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.eye-toggle-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const targetId = btn.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        btn.querySelector('svg').style.opacity = 0.6;
                    } else {
                        input.type = 'password';
                        btn.querySelector('svg').style.opacity = 1;
                    }
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profilePhotoInput = document.getElementById('profile_photo');

        if (profilePhotoInput) {
            profilePhotoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        // Find the profile picture container
                        const profilePictureDiv = document.querySelector('.profile-picture');
                        if (profilePictureDiv) {
                            // Remove any SVG inside the profile-picture div
                            const svg = profilePictureDiv.querySelector('svg');
                            if (svg) {
                                svg.remove();
                            }
                            // Find or create the img element
                            let img = profilePictureDiv.querySelector('#profile-picture-preview');
                            if (!img) {
                                img = document.createElement('img');
                                img.id = 'profile-picture-preview';
                                img.alt = 'Profile Picture';
                                profilePictureDiv.appendChild(img);
                            }
                            img.src = e.target.result;
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush