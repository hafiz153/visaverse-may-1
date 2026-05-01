@include('themes.layouts.header')

@php
    // The $form object would be passed from your controller
    $allSteps = is_string($form->steps) ? json_decode($form->steps, true) : $form->steps;
    $totalDbSteps = count($allSteps);
    // Add 1 for the new, hardcoded "Schedule Meeting" step
    // $totalSteps = $totalDbSteps + 1;
    $totalSteps = $totalDbSteps;

    $draftData = !empty($userForm->updated_data) ? $userForm->updated_data: (!empty($userForm->form_data) ? json_decode($userForm->form_data, true) : []);

         // Define the full list of countries once to be used throughout the template
    $allCountries = [
        'AF' => 'Afghanistan',
        'AL' => 'Albania',
        'DZ' => 'Algeria',
        'AS' => 'American Samoa',
        'AD' => 'Andorra',
        'AO' => 'Angola',
        'AI' => 'Anguilla',
        'AQ' => 'Antarctica',
        'AG' => 'Antigua and Barbuda',
        'AR' => 'Argentina',
        'AM' => 'Armenia',
        'AW' => 'Aruba',
        'AU' => 'Australia',
        'AT' => 'Austria',
        'AZ' => 'Azerbaijan',
        'BS' => 'Bahamas',
        'BH' => 'Bahrain',
        'BD' => 'Bangladesh',
        'BB' => 'Barbados',
        'BY' => 'Belarus',
        'BE' => 'Belgium',
        'BZ' => 'Belize',
        'BJ' => 'Benin',
        'BM' => 'Bermuda',
        'BT' => 'Bhutan',
        'BO' => 'Bolivia',
        'BQ' => 'Bonaire, Sint Eustatius and Saba',
        'BA' => 'Bosnia and Herzegovina',
        'BW' => 'Botswana',
        'BV' => 'Bouvet Island',
        'BR' => 'Brazil',
        'IO' => 'British Indian Ocean Territory',
        'BN' => 'Brunei Darussalam',
        'BG' => 'Bulgaria',
        'BF' => 'Burkina Faso',
        'BI' => 'Burundi',
        'CV' => 'Cabo Verde',
        'KH' => 'Cambodia',
        'CM' => 'Cameroon',
        'CA' => 'Canada',
        'KY' => 'Cayman Islands',
        'CF' => 'Central African Republic',
        'TD' => 'Chad',
        'CL' => 'Chile',
        'CN' => 'China',
        'CX' => 'Christmas Island',
        'CC' => 'Cocos (Keeling) Islands',
        'CO' => 'Colombia',
        'KM' => 'Comoros',
        'CG' => 'Congo',
        'CD' => 'Congo, Democratic Republic of the',
        'CK' => 'Cook Islands',
        'CR' => 'Costa Rica',
        'CI' => "Côte d'Ivoire",
        'HR' => 'Croatia',
        'CU' => 'Cuba',
        'CW' => 'Curaçao',
        'CY' => 'Cyprus',
        'CZ' => 'Czechia',
        'DK' => 'Denmark',
        'DJ' => 'Djibouti',
        'DM' => 'Dominica',
        'DO' => 'Dominican Republic',
        'EC' => 'Ecuador',
        'EG' => 'Egypt',
        'SV' => 'El Salvador',
        'GQ' => 'Equatorial Guinea',
        'ER' => 'Eritrea',
        'EE' => 'Estonia',
        'SZ' => 'Eswatini',
        'ET' => 'Ethiopia',
        'FK' => 'Falkland Islands (Malvinas)',
        'FO' => 'Faroe Islands',
        'FJ' => 'Fiji',
        'FI' => 'Finland',
        'FR' => 'France',
        'GF' => 'French Guiana',
        'PF' => 'French Polynesia',
        'TF' => 'French Southern Territories',
        'GA' => 'Gabon',
        'GM' => 'Gambia',
        'GE' => 'Georgia',
        'DE' => 'Germany',
        'GH' => 'Ghana',
        'GI' => 'Gibraltar',
        'GR' => 'Greece',
        'GL' => 'Greenland',
        'GD' => 'Grenada',
        'GP' => 'Guadeloupe',
        'GU' => 'Guam',
        'GT' => 'Guatemala',
        'GG' => 'Guernsey',
        'GN' => 'Guinea',
        'GW' => 'Guinea-Bissau',
        'GY' => 'Guyana',
        'HT' => 'Haiti',
        'HM' => 'Heard Island and McDonald Islands',
        'VA' => 'Holy See',
        'HN' => 'Honduras',
        'HK' => 'Hong Kong',
        'HU' => 'Hungary',
        'IS' => 'Iceland',
        'IN' => 'India',
        'ID' => 'Indonesia',
        'IR' => 'Iran',
        'IQ' => 'Iraq',
        'IE' => 'Ireland',
        'IM' => 'Isle of Man',
        'IL' => 'Israel',
        'IT' => 'Italy',
        'JM' => 'Jamaica',
        'JP' => 'Japan',
        'JE' => 'Jersey',
        'JO' => 'Jordan',
        'KZ' => 'Kazakhstan',
        'KE' => 'Kenya',
        'KI' => 'Kiribati',
        'KP' => "Korea (Democratic People's Republic of)",
        'KR' => 'Korea, Republic of',
        'KW' => 'Kuwait',
        'KG' => 'Kyrgyzstan',
        'LA' => "Lao People's Democratic Republic",
        'LV' => 'Latvia',
        'LB' => 'Lebanon',
        'LS' => 'Lesotho',
        'LR' => 'Liberia',
        'LY' => 'Libya',
        'LI' => 'Liechtenstein',
        'LT' => 'Lithuania',
        'LU' => 'Luxembourg',
        'MO' => 'Macao',
        'MG' => 'Madagascar',
        'MW' => 'Malawi',
        'MY' => 'Malaysia',
        'MV' => 'Maldives',
        'ML' => 'Mali',
        'MT' => 'Malta',
        'MH' => 'Marshall Islands',
        'MQ' => 'Martinique',
        'MR' => 'Mauritania',
        'MU' => 'Mauritius',
        'YT' => 'Mayotte',
        'MX' => 'Mexico',
        'FM' => 'Micronesia (Federated States of)',
        'MD' => 'Moldova',
        'MC' => 'Monaco',
        'MN' => 'Mongolia',
        'ME' => 'Montenegro',
        'MS' => 'Montserrat',
        'MA' => 'Morocco',
        'MZ' => 'Mozambique',
        'MM' => 'Myanmar',
        'NA' => 'Namibia',
        'NR' => 'Nauru',
        'NP' => 'Nepal',
        'NL' => 'Netherlands',
        'NC' => 'New Caledonia',
        'NZ' => 'New Zealand',
        'NI' => 'Nicaragua',
        'NE' => 'Niger',
        'NG' => 'Nigeria',
        'NU' => 'Niue',
        'NF' => 'Norfolk Island',
        'MK' => 'North Macedonia',
        'MP' => 'Northern Mariana Islands',
        'NO' => 'Norway',
        'OM' => 'Oman',
        'PK' => 'Pakistan',
        'PW' => 'Palau',
        'PS' => 'Palestine, State of',
        'PA' => 'Panama',
        'PG' => 'Papua New Guinea',
        'PY' => 'Paraguay',
        'PE' => 'Peru',
        'PH' => 'Philippines',
        'PN' => 'Pitcairn',
        'PL' => 'Poland',
        'PT' => 'Portugal',
        'PR' => 'Puerto Rico',
        'QA' => 'Qatar',
        'RE' => 'Réunion',
        'RO' => 'Romania',
        'RU' => 'Russian Federation',
        'RW' => 'Rwanda',
        'BL' => 'Saint Barthélemy',
        'SH' => 'Saint Helena, Ascension and Tristan da Cunha',
        'KN' => 'Saint Kitts and Nevis',
        'LC' => 'Saint Lucia',
        'MF' => 'Saint Martin (French part)',
        'PM' => 'Saint Pierre and Miquelon',
        'VC' => 'Saint Vincent and the Grenadines',
        'WS' => 'Samoa',
        'SM' => 'San Marino',
        'ST' => 'Sao Tome and Principe',
        'SA' => 'Saudi Arabia',
        'SN' => 'Senegal',
        'RS' => 'Serbia',
        'SC' => 'Seychelles',
        'SL' => 'Sierra Leone',
        'SG' => 'Singapore',
        'SX' => 'Sint Maarten (Dutch part)',
        'SK' => 'Slovakia',
        'SI' => 'Slovenia',
        'SB' => 'Solomon Islands',
        'SO' => 'Somalia',
        'ZA' => 'South Africa',
        'GS' => 'South Georgia and the South Sandwich Islands',
        'SS' => 'South Sudan',
        'ES' => 'Spain',
        'LK' => 'Sri Lanka',
        'SD' => 'Sudan',
        'SR' => 'Suriname',
        'SJ' => 'Svalbard and Jan Mayen',
        'SE' => 'Sweden',
        'CH' => 'Switzerland',
        'SY' => 'Syrian Arab Republic',
        'TW' => 'Taiwan',
        'TJ' => 'Tajikistan',
        'TZ' => 'Tanzania, United Republic of',
        'TH' => 'Thailand',
        'TL' => 'Timor-Leste',
        'TG' => 'Togo',
        'TK' => 'Tokelau',
        'TO' => 'Tonga',
        'TT' => 'Trinidad and Tobago',
        'TN' => 'Tunisia',
        'TR' => 'Turkey',
        'TM' => 'Turkmenistan',
        'TC' => 'Turks and Caicos Islands',
        'TV' => 'Tuvalu',
        'UG' => 'Uganda',
        'UA' => 'Ukraine',
        'AE' => 'United Arab Emirates',
        'GB' => 'United Kingdom',
        'US' => 'United States',
        'UM' => 'United States Minor Outlying Islands',
        'UY' => 'Uruguay',
        'UZ' => 'Uzbekistan',
        'VU' => 'Vanuatu',
        'VE' => 'Venezuela',
        'VN' => 'Viet Nam',
        'VG' => 'Virgin Islands (British)',
        'VI' => 'Virgin Islands (U.S.)',
        'WF' => 'Wallis and Futuna',
        'EH' => 'Western Sahara',
        'YE' => 'Yemen',
        'ZM' => 'Zambia',
        'ZW' => 'Zimbabwe',
    ];
@endphp



<section class="section">
<div class="main-content-wrapper">
    <div class="form-column">
<div class="container">
<!-- New Page-Level Back Button -->
<a href="{{ url()->previous() }}" id="page-level-back-button" class="page-back-button">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 13L5 8L10 3" stroke="#374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span data-translate-key="back-button">Back</span>
</a>

<!-- START SCREEN 1 -->
<div id="start-screen-1" class="server-apply-form-start-screen">
    <p class="screen-title" data-translate-key="intro1-title">
        {{ $form->name ?? 'Student Visa Application Assistance' }}!
    </p>
    <p class="screen-description" data-translate-key="intro1-desc">To successfully apply for a {{ $form->name }}, you’ll need to complete the following official government forms. These forms are mandatory and must be completed accurately to proceed with your application.
    </p>
    <ul class="screen-lists">
        @if(!empty($form->description))
            @foreach(preg_split('/\r\n|\r|\n/', trim($form->description)) as $descLine)
                @if(trim($descLine) !== '')
                    <li>
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M33.3327 36.6654H6.66602V3.33203H26.666V9.9987H33.3327V36.6654ZM9.99935 33.332H29.9993V13.332H23.3327V6.66536H9.99935V33.332Z"
                                fill="#242424" />
                            <path d="M26.6673 18.332H13.334V21.6654H26.6673V18.332Z" fill="#242424" />
                            <path d="M26.6673 25H13.334V28.3333H26.6673V25Z" fill="#242424" />
                        </svg>
                        <span>{{ $descLine }}</span>
                    </li>
                @endif
            @endforeach
        @else
            <li>
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M33.3327 36.6654H6.66602V3.33203H26.666V9.9987H33.3327V36.6654ZM9.99935 33.332H29.9993V13.332H23.3327V6.66536H9.99935V33.332Z"
                        fill="#242424" />
                    <path d="M26.6673 18.332H13.334V21.6654H26.6673V18.332Z" fill="#242424" />
                    <path d="M26.6673 25H13.334V28.3333H26.6673V25Z" fill="#242424" />
                </svg>
                <span data-translate-key="intro1-form1">IMM 1294 – Application for Study Permit Made Outside of Canada</span>
            </li>
            <li>
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M33.3327 36.6654H6.66602V3.33203H26.666V9.9987H33.3327V36.6654ZM9.99935 33.332H29.9993V13.332H23.3327V6.66536H9.99935V33.332Z"
                        fill="#242424" />
                    <path d="M26.6673 18.332H13.334V21.6654H26.6673V18.332Z" fill="#242424" />
                    <path d="M26.6673 25H13.334V28.3333H26.6673V25Z" fill="#242424" />
                </svg>
                <span data-translate-key="intro1-form2">IMM 5645 – Family Information Form</span>
            </li>
        @endif
    </ul>
    <div class="screen-actions-centered">
        <button type="button" id="continue-to-features" class="screen-cta" data-translate-key="continue-next-button">Continue & Next</button>
    </div>
</div>

<!-- START SCREEN 2 -->
<div id="start-screen-2" class="server-apply-form-start-screen second hidden">
    <p class="screen-title" data-translate-key="intro2-title">Helpful Features Included</p>
    <p class="screen-description" data-translate-key="intro2-desc">These features are designed to make the form process easier, clearer, and more accessible—so you can complete your application confidently, no matter your language or experience.</p>
    <ul class="screen-lists">
        <li>
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M36.6663 35.6496L3.33301 24.5329V15.4663L36.6663 4.34961V35.6496ZM6.66634 22.1329L33.333 31.0163V8.98294L6.66634 17.8663V22.1329Z" fill="#333333"/>
            <path d="M21.6667 35H10V26.6667C10 26.2246 10.1756 25.8007 10.4882 25.4882C10.8007 25.1756 11.2246 25 11.6667 25C12.1087 25 12.5326 25.1756 12.8452 25.4882C13.1577 25.8007 13.3333 26.2246 13.3333 26.6667V31.6667H18.3333V28.3333C18.3333 27.8913 18.5089 27.4674 18.8215 27.1548C19.1341 26.8423 19.558 26.6667 20 26.6667C20.442 26.6667 20.866 26.8423 21.1785 27.1548C21.4911 27.4674 21.6667 27.8913 21.6667 28.3333V35Z" fill="#333333"/>
            <path d="M30.0003 8.33398H26.667V31.5673H30.0003V8.33398Z" fill="#333333"/>
            </svg>

            <span data-translate-key="intro2-feature1">Voice Navigation – Let the system guide you as you fill out the form</span>
        </li>
        <li>
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.338 18.2L19.37 22.232L17.876 25.832L12.8 20.72L6.86 26.66L4.34 24.104L10.244 18.2L8.66 16.616C7.706 15.662 6.86 14.276 6.32 12.8H10.28C10.55 13.304 10.874 13.754 11.198 14.06L12.8 15.68L14.384 14.096C15.464 12.98 16.4 10.712 16.4 9.2H2V5.6H11V2H14.6V5.6H23.6V9.2H20C20 11.666 18.668 14.87 16.94 16.616L15.32 18.2H15.338ZM22.25 32.6L20 38H16.4L25.4 16.4H29L38 38H34.4L32.15 32.6H22.25ZM23.744 29H30.656L27.2 20.72L23.744 29Z" fill="black"/>
            </svg>

            <span data-translate-key="intro2-feature2">Multiple Language Support – Choose your preferred language for better clarity</span>
        </li>
        <li>
           <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.833 16.666C15.3386 16.666 14.8552 16.5194 14.4441 16.2447C14.033 15.97 13.7125 15.5795 13.5233 15.1227C13.3341 14.6659 13.2846 14.1632 13.381 13.6783C13.4775 13.1933 13.7156 12.7479 14.0652 12.3982C14.4149 12.0486 14.8603 11.8105 15.3453 11.7141C15.8302 11.6176 16.3329 11.6671 16.7897 11.8563C17.2465 12.0455 17.637 12.366 17.9117 12.7771C18.1864 13.1882 18.333 13.6716 18.333 14.166C18.333 14.8291 18.0696 15.4649 17.6008 15.9338C17.1319 16.4026 16.4961 16.666 15.833 16.666ZM15.833 13.3327C15.6682 13.3327 15.5071 13.3816 15.37 13.4731C15.233 13.5647 15.1262 13.6948 15.0631 13.8471C15 13.9994 14.9835 14.1669 15.0157 14.3286C15.0478 14.4902 15.1272 14.6387 15.2438 14.7553C15.3603 14.8718 15.5088 14.9512 15.6704 14.9833C15.8321 15.0155 15.9996 14.999 16.1519 14.9359C16.3042 14.8728 16.4343 14.766 16.5259 14.629C16.6175 14.492 16.6663 14.3308 16.6663 14.166C16.6663 13.945 16.5785 13.733 16.4223 13.5768C16.266 13.4205 16.054 13.3327 15.833 13.3327Z" fill="#333333"/>
            <path d="M25.0003 21.6664H21.667V14.3164L24.167 11.8164L26.517 14.1664L25.0003 15.6831V21.6664Z" fill="#333333"/>
            <path d="M16.6663 21.6664H13.333V14.3164L15.833 11.8164L18.183 14.1664L16.6663 15.6831V21.6664Z" fill="#333333"/>
            <path d="M24.167 16.666C23.6725 16.666 23.1892 16.5194 22.7781 16.2447C22.3669 15.97 22.0465 15.5795 21.8573 15.1227C21.6681 14.6659 21.6186 14.1632 21.715 13.6783C21.8115 13.1933 22.0496 12.7479 22.3992 12.3982C22.7489 12.0486 23.1943 11.8105 23.6793 11.7141C24.1642 11.6176 24.6669 11.6671 25.1237 11.8563C25.5805 12.0455 25.971 12.366 26.2457 12.7771C26.5204 13.1882 26.667 13.6716 26.667 14.166C26.667 14.8291 26.4036 15.4649 25.9348 15.9338C25.4659 16.4026 24.83 16.666 24.167 16.666ZM24.167 13.3327C24.0022 13.3327 23.8411 13.3816 23.704 13.4731C23.567 13.5647 23.4602 13.6948 23.3971 13.8471C23.334 13.9994 23.3175 14.1669 23.3497 14.3286C23.3818 14.4902 23.4612 14.6387 23.5777 14.7553C23.6943 14.8718 23.8428 14.9512 24.0044 14.9833C24.1661 15.0155 24.3336 14.999 24.4859 14.9359C24.6382 14.8728 24.7683 14.766 24.8599 14.629C24.9515 14.492 25.0003 14.3308 25.0003 14.166C25.0003 13.945 24.9125 13.733 24.7562 13.5768C24.6 13.4205 24.388 13.3327 24.167 13.3327Z" fill="#333333"/>
            <path d="M11.6663 37.3507V30.0007H3.33301V3.33398H36.6663V30.0007H19.0163L11.6663 37.3507ZM6.66634 26.6673H14.9997V29.3173L17.6497 26.6673H33.333V6.66732H6.66634V26.6673Z" fill="#333333"/>
            </svg>

            <span data-translate-key="intro2-feature3">Smart Form Assistance – Get tips and explanations as you complete each field</span>
        </li>
    </ul>
    <div class="screen-actions-centered">
        <button type="button" id="start-application" class="screen-cta" data-translate-key="start-app-button">Review Application</button>
    </div>
</div>

<!-- MAIN FORM WRAPPER -->
<div id="main-form-wrapper" class="hidden">
    {{-- Translation Loader --}}
    <div id="translation-loader" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.8); z-index: 10000; justify-content: center; align-items: center; flex-direction: column; gap: 1rem; color: #333; font-size: 1.2rem;">
        <svg width="50" height="50" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg" stroke="#4C69FF"><g fill="none" fill-rule="evenodd"><g transform="translate(1 1)" stroke-width="2"><circle stroke-opacity=".5" cx="18" cy="18" r="18"/><path d="M36 18c0-9.94-8.06-18-18-18"><animateTransform attributeName="transform" type="rotate" from="0 18 18" to="360 18 18" dur="1s" repeatCount="indefinite"/></path></g></g></svg>
        <span data-translate-key="translating-loader">Translating...</span>
    </div>

    {{-- **NEW** Draft Save Notification --}}
    <div id="draft-status-notification" class="draft-notification" aria-live="polite"></div>
    <form id="step-form-container" class="form-builder-section" action="{{ route('auth.form.rcic.form-review.update', $form->id) }}" method="post">
        @csrf
        @method('PATCH')
        <input type="hidden" name="form_name" value="{{ $form->name }}">
        <input type="hidden" name="form_id" value="{{ $form->id }}">
        <input type="hidden" name="purchase_id" value="{{ $userForm->purchase_id }}">
        {{-- <input type="hidden" name="language" value="English"> --}}

        <div class="form-head">
            <h2 class="title" data-translate-key="form-name-{{ Str::slug($form->name) }}">{{ $form->name }}</h2>
            <p class="form-id" data-translate-key="form-desc-{{ Str::slug($form->name) }}">{{ $form->description }}</p>
        </div>

        <div class="stepper-container" id="stepper-container">
            <button type="button" id="stepper-prev" class="stepper-controls hidden" aria-label="Previous steps"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                          d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" />
                </svg></button>
            <div class="stepper" id="stepper">
                @foreach($allSteps as $step)
                    <div class="step @if($loop->first) active @endif" data-step-id="{{ $loop->iteration }}">
                        <div class="count">{{ $loop->iteration }}</div>
                        <div class="label" data-translate-key="step-{{$loop->iteration}}-name">{{ $step['name'] }}</div>
                    </div>
                @endforeach
                {{-- New Schedule Meeting Step in Stepper --}}
                {{-- <div class="step" data-step-id="{{ $totalSteps }}">
                    <div class="count">{{ $totalSteps }}</div>
                    <div class="label" data-translate-key="schedule-meeting-step-name">Schedule Meeting</div>
                </div> --}}
            </div>
            <button type="button" id="stepper-next" class="stepper-controls hidden" aria-label="Next steps"><svg
                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                          d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                </svg></button>
        </div>

        <div class="accessibility-cta">
            <button type="button" class="enable-audio">
                <span data-translate-key="enable-audio-btn">Enable Audio</span>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.1016 6.02344C17.6245 6.54521 18.0395 7.16502 18.3226 7.84738C18.6057 8.52974 18.7514 9.26124 18.7514 10C18.7514 10.7388 18.6057 11.4703 18.3226 12.1526C18.0395 12.835 17.6245 13.4548 17.1016 13.9766"
                        stroke="#4C69FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M6.25 13.125H2.5C2.33424 13.125 2.17527 13.0592 2.05806 12.9419C1.94085 12.8247 1.875 12.6658 1.875 12.5V7.5C1.875 7.33424 1.94085 7.17527 2.05806 7.05806C2.17527 6.94085 2.33424 6.875 2.5 6.875H6.25L11.875 2.5V17.5L6.25 13.125Z"
                        stroke="#4C69FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6.25 6.875V13.125" stroke="#4C69FF" stroke-width="1.5" stroke-linecap="round"
                          stroke-linejoin="round" />
                    <path
                        d="M14.8906 8.23438C15.1231 8.46592 15.3075 8.74108 15.4333 9.04407C15.5592 9.34706 15.624 9.67192 15.624 10C15.624 10.3281 15.5592 10.6529 15.4333 10.9559C15.3075 11.2589 15.1231 11.5341 14.8906 11.7656"
                        stroke="#4C69FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <div class="language-selector">
                <button class="language-button" id="language-switch-btn">English
                    <span class="arrow">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2661_1586)"><path d="M15.5 8L10 13L4.5 8" stroke="#1F2937" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        </g><defs><clipPath id="clip0_2661_1586"><rect width="20" height="20" fill="white" /></clipPath></defs>
                    </svg>
                    </span>
                </button>
                <ul class="language-menu" id="languageMenu">
                    <li data-lang="en">English</li>
                    {{-- <li data-lang="bn">বাংলা</li> --}}
                    <li data-lang="es">Español</li>
                    <li data-lang="fr">Français</li>
                    {{-- <li data-lang="zh">中文</li>
                    <li data-lang="hi">हिंदी</li> --}}
                    <li data-lang="fil">Filipino</li>
                     <li data-lang="de">German</li>
                      <li data-lang="it">Italian</li>
                </ul>
                <input type="hidden" id="selectedLanguage" name="language" value="English">
            </div>
        </div>

        <div class="form-wrapper">
            <div class="sr-only hidden" aria-hidden="true">
                @foreach($allSteps as $step)
                    @foreach($step['sections'] ?? [] as $section)
                        @foreach($section['groups'] ?? [] as $group)
                            @foreach($group['fields'] ?? [] as $field)
                                @if(!empty($field['aria_describedby']))
                                    <p id="{{ Str::slug($field['aria_describedby']) }}" data-translate-key="{{Str::slug($field['name'])}}-aria">{{ $field['aria_describedby'] }}</p>
                                @endif
                                @if(!empty($field['child_fields']))
                                    @foreach($field['child_fields'] as $childField)
                                        @if(!empty($childField['aria_describedby']))
                                            <p id="{{ Str::slug($childField['aria_describedby']) }}" data-translate-key="{{Str::slug($childField['name'])}}-aria">{{ $childField['aria_describedby'] }}</p>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            </div>

            @foreach($allSteps as $stepKey => $step)
                <div class="step-form @if($loop->first) active @else hidden @endif"
                     data-step-content="{{ $loop->iteration }}">
                    @foreach($step['sections'] ?? [] as $sectionKey => $section)
                        <div class="form-builder-form-title" data-translate-key="step-{{$stepKey + 1}}-section-{{$sectionKey + 1}}-title">{{ $section['title'] }}</div>
                        <div class="form-builder-form-subtitle" data-translate-key="step-{{$stepKey + 1}}-desc">{!! nl2br($step['description']) !!}</div>
                        @php $fieldGroups = $section['groups'] ?? []; @endphp
                        @foreach($fieldGroups as $groupKey => $fieldGroup)
                            @if(count($fieldGroup['fields']) === 1 && $fieldGroup['fields'][0]['type'] === 'group')
                                @php
                                    $field = $fieldGroup['fields'][0];
                                    $radioChildField = null;
                                    $otherChildFields = [];
                                    // Separate the radio button from the other child fields
                                    foreach ($field['child_fields'] as $child) {
                                        if ($child['type'] === 'radio' && is_null($radioChildField)) {
                                            $radioChildField = $child;
                                        } else {
                                            $otherChildFields[] = $child;
                                        }
                                    }
                                @endphp
                                <div class="form-builder-radio-group">
                                    @if(!empty($fieldGroup['description']))
                                        <p class="form-builder-group-description" data-translate-key="group-desc-{{Str::slug($field['name'] ?? 'group-' . $groupKey . '-' . $stepKey)}}">{{ $fieldGroup['description'] }}</p>
                                    @endif
                                    <div class="form-builder-radio-input-heads">
                                        <span class="radio-input-head-text" data-translate-key="{{$field['name']}}-label">{!! $field['label'] !!}</span>
                                        <div class="radio-inputs">
                                            @php
                                                $radioOptions = $radioChildField['options'] ?? [
                                                    ['label' => 'Yes', 'value' => 'yes'],
                                                    ['label' => 'No', 'value' => 'no']
                                                ];
                                                // Determine if the options are only 'yes' and 'no'
                                                $optionValues = collect($radioOptions)->pluck('value')->all();
                                                $isYesNo = count($radioOptions) === 2 && in_array('yes', $optionValues) && in_array('no', $optionValues);
                                            @endphp
                                            @foreach($radioOptions as $idx => $option)
                                                <div class="form-builder-radio-input">
                                                    <label class="form-builder-radio-checkbox">
                                                        <span class="form-builder-radio-label-text" data-translate-key="{{isset($radioChildField['name']) ? Str::slug($radioChildField['name']) : ''}}-option-{{isset($option['value']) ? $option['value'] : ''}}">{{ isset($option['label']) ? $option['label'] : '' }}</span>
                                                        <input type="radio"
                                                               name="{{ isset($radioChildField['name']) ? Str::slug($radioChildField['name']) : '' }}"
                                                               value="{{ $option['value'] ?? '' }}"
                                                               class="single-check"
                                                               {{ isset($radioChildField['required']) && $radioChildField['required'] ? 'required' : '' }}
                                                               data-conditional-group="true"
                                                               hidden
                                                               @if($isYesNo)
                                                                   @if(isset($option['value']) && $option['value'] === 'no') checked @endif
                                                               @else
                                                                   @if($idx === 0) checked @endif
                                                               @endif
                                                        />
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if(!empty($otherChildFields))
                                        <div class="child-fields-container">
                                            {{-- Special case for the dynamic previous residence group --}}
                                            @if ($field['name'] === 'previous_residence_group_1')
                                                <div class="col-span-12">
                                                    <div id="previous-residences-list">
                                                        {{-- Dynamic items will be injected here by JS --}}
                                                    </div>
                                                    <button type="button" id="add-previous-residence-btn" class="add-dynamic-item-btn">
                                                        <span data-translate-key="add-prev-residence-btn">Add Previous Residence</span>
                                                    </button>
                                                </div>
                                                <template id="previous-residence-template">
                                                    <div class="dynamic-item-wrapper">
                                                        <button type="button" class="remove-dynamic-item-btn" aria-label="Remove item">
                                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        </button>
                                                        <div class="form-builder-group grid-cols-12">
                                                            <div class="form-builder-input col-span-3">
                                                                <div class="input-label"><label for="previous_residences___INDEX___country" data-translate-key="dyn-res-country-label">Country/Territory</label></div>
                                                                <select class="form-builder-select" id="previous_residences___INDEX___country" name="previous_residences[__INDEX__][country]" required>
                                                                    <option value="" data-translate-key="dyn-res-country-placeholder">Select Country</option>
                                                                    @foreach($allCountries as $code => $name)
                                                                        <option value="{{ $code }}" data-translate-key="country-{{ strtolower($code) }}">{{ $name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-builder-input col-span-3">
                                                                <div class="input-label"><label for="previous_residences___INDEX___status" data-translate-key="dyn-res-status-label">Status</label></div>
                                                                <select class="form-builder-select" id="previous_residences___INDEX___status" name="previous_residences[__INDEX__][status]" required>
                                                                    <option value="" data-translate-key="dyn-res-status-placeholder">Select Status</option>
                                                                    <option value="citizen" data-translate-key="dyn-res-status-citizen">Citizen</option><option value="permanent_resident" data-translate-key="dyn-res-status-pr">Permanent resident</option><option value="visitor" data-translate-key="dyn-res-status-visitor">Visitor</option><option value="worker" data-translate-key="dyn-res-status-worker">Worker</option><option value="student" data-translate-key="dyn-res-status-student">Student</option><option value="other" data-translate-key="dyn-res-status-other">Other</option><option value="protected_person" data-translate-key="dyn-res-status-protected">Protected Person</option><option value="refugee_claimant" data-translate-key="dyn-res-status-refugee">Refugee Claimant</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-builder-input col-span-3">
                                                                <div class="input-label"><label for="previous_residences___INDEX___from" data-translate-key="dyn-res-from-label">From</label></div>
                                                                <div class="date-input-wrapper">
                                                                    <input class="input-field" type="text" id="previous_residences___INDEX___from" name="previous_residences[__INDEX__][from]" placeholder="Select date" required autocomplete="off" data-translate-key="dyn-res-date-placeholder">
                                                                    <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_1433_23590_dyn1)"><path d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></g><defs><clipPath id="clip0_1433_23590_dyn1"><rect width="20" height="20" fill="white" transform="translate(0.5)" /></clipPath></defs></svg>
                                                                </div>
                                                            </div>
                                                            <div class="form-builder-input col-span-3">
                                                                <div class="input-label"><label for="previous_residences___INDEX___to" data-translate-key="dyn-res-to-label">To</label></div>
                                                                <div class="date-input-wrapper">
                                                                    <input class="input-field" type="text" id="previous_residences___INDEX___to" name="previous_residences[__INDEX__][to]" placeholder="Select date" required autocomplete="off" data-translate-key="dyn-res-date-placeholder">
                                                                    <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_1433_23590_dyn2)"><path d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /><path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></g><defs><clipPath id="clip0_1433_23590_dyn2"><rect width="20" height="20" fill="white" transform="translate(0.5)" /></clipPath></defs></svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                            @else
                                                {{-- Original logic for other groups --}}
                                                <div class="form-builder-group grid-cols-{{ $field['col_count'] ?? 12 }}">
                                                    @foreach($otherChildFields as $childFieldKey => $childField)
                                                        @php
                                                            $childColSpan = $childField['col_count'] ?? 12;
                                                            $childColSpanClass = 'col-span-' . $childColSpan;
                                                            $childFieldId = Str::slug($childField['name']);
                                                            $ariaValue = '';
                                                            // Logic to determine aria-describedby value
                                                            if (!empty($childField['aria_describedby'])) {
                                                                $ariaValue = Str::slug($childField['aria_describedby']);
                                                            } else if (!empty($childField['aria_describedby'])) {
                                                                $ariaValue = $childFieldId . '-aria_describedby';
                                                            }
                                                        @endphp
                                                        <div class="@if($childField['type'] === 'textarea') form-builder-textarea-input @else form-builder-input @endif {{ $childColSpanClass }}">
                                                            @if(!empty($childField['label']))
                                                                <div class="input-label">
                                                                    <label for="{{ $childFieldId }}" data-translate-key="{{Str::slug($childField['name'])}}-label">{{ $childField['label'] }}</label>
                                                                    @if (!empty($childField['tooltip']))
                                                                        <div class="tooltip">
                                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                                                 xmlns="http://www.w3.org/2000/svg">
                                                                                <g clip-path="url(#clip0_2651_28791_group)">
                                                                                    <path
                                                                                        d="M8 14C11.3137 14 14 11.3137 14 8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8C2 11.3137 4.68629 14 8 14Z"
                                                                                        stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path d="M7.5 7.5H8V11H8.5" stroke="#1F2937" stroke-width="1.5"
                                                                                          stroke-linecap="round" stroke-linejoin="round" />
                                                                                    <path
                                                                                        d="M7.875 5.875C8.22018 5.875 8.5 5.59518 8.5 5.25C8.5 4.90482 8.22018 4.625 7.875 4.625C7.52982 4.625 7.25 4.90482 7.25 5.25C7.25 5.59518 7.52982 5.875 7.875 5.875Z"
                                                                                        fill="#1F2937" />
                                                                                </g>
                                                                                <defs>
                                                                                    <clipPath id="clip0_2651_28791_group">
                                                                                        <rect width="16" height="16" fill="white" />
                                                                                    </clipPath>
                                                                                </defs>
                                                                            </svg>
                                                                            <div class="tooltip-content">
                                                                                <p id="{{ $childFieldId }}-tooltip-description" data-translate-key="{{Str::slug($childField['name'])}}-tooltip">{{ $childField['tooltip'] }}</p>
                                                                            </div>
                                                                            <span class="indicator-icon"></span>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endif

                                                            @if($childField['type'] == 'text')
                                                                <input class="input-field" type="text" id="{{ $childFieldId }}"
                                                                       name="{{ $childField['name'] }}"
                                                                       placeholder="{{ $childField['placeholder'] ?? '' }}" autocomplete="off" {{ !empty($childField['required']) ? 'required' : '' }}
                                                                       @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif data-translate-key="{{Str::slug($childField['name'])}}-placeholder">
                                                            @elseif($childField['type'] == 'date')
                                                                <div class="date-input-wrapper">
                                                                    <input class="input-field" type="text" id="{{ $childFieldId }}" name="{{ $childField['name'] }}"
                                                                           placeholder="{{ $childField['placeholder'] ?? 'Select date' }}" autocomplete="off" {{ !empty($childField['required']) ? 'required' : '' }}
                                                                           @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif data-translate-key="{{Str::slug($childField['name'])}}-placeholder">
                                                                    <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <g clip-path="url(#clip0_1433_23590_group_date)">
                                                                            <path d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </g>
                                                                        <defs>
                                                                            <clipPath id="clip0_1433_23590_group_date">
                                                                                <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </div>
                                                            @elseif($childField['type'] == 'select')
                                                                <select class="form-builder-select" id="{{ $childFieldId }}"
                                                                        name="{{ $childField['name'] }}" {{ !empty($childField['required']) ? 'required' : '' }}
                                                                        @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                                    @if(!empty($childField['placeholder']))
                                                                    <option value="" data-translate-key="{{Str::slug($childField['name'])}}-placeholder">{{ $childField['placeholder'] }}</option> @endif
                                                                    @foreach($childField['options'] ?? [] as $option) <option
                                                                    value="{{ $option['value'] }}" data-translate-key="{{Str::slug($childField['name'])}}-option-{{$option['value']}}">{{ $option['label'] }}</option> @endforeach
                                                                </select>
                                                            @elseif($childField['type'] == 'country')
                                                                <select class="form-builder-select" id="{{ $childFieldId }}" name="{{ $childField['name'] }}" {{ !empty($childField['required']) ? 'required' : '' }} @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                                    @if(!empty($childField['placeholder']))
                                                                        <option value="" data-translate-key="{{Str::slug($childField['name'])}}-placeholder">{{ $childField['placeholder'] }}</option>
                                                                    @endif
                                                                    @foreach($allCountries as $code => $name)
                                                                        <option value="{{ $code }}" data-translate-key="country-{{ strtolower($code) }}">{{ $name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif($childField['type'] == 'province')
                                                                <select class="form-builder-select" id="{{ $childFieldId }}" name="{{ $childField['name'] }}" {{ !empty($childField['required']) ? 'required' : '' }} @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                                    <option value="" data-translate-key="{{Str::slug($childField['name'])}}-placeholder">{{ $childField['placeholder'] ?? 'Select Province/State' }}</option>
                                                                    <optgroup label="Canada">
                                                                        <option value="AB" data-translate-key="province-ab">Alberta</option><option value="BC" data-translate-key="province-bc">British Columbia</option><option value="MB" data-translate-key="province-mb">Manitoba</option><option value="NB" data-translate-key="province-nb">New Brunswick</option><option value="NL" data-translate-key="province-nl">Newfoundland and Labrador</option><option value="NS" data-translate-key="province-ns">Nova Scotia</option><option value="ON" data-translate-key="province-on">Ontario</option><option value="PE" data-translate-key="province-pe">Prince Edward Island</option><option value="QC" data-translate-key="province-qc">Quebec</option><option value="SK" data-translate-key="province-sk">Saskatchewan</option>
                                                                    </optgroup>
                                                                    <optgroup label="United States">
                                                                        <option value="AL" data-translate-key="state-al">Alabama</option><option value="AK" data-translate-key="state-ak">Alaska</option><option value="CA" data-translate-key="state-ca">California</option><option value="FL" data-translate-key="state-fl">Florida</option><option value="NY" data-translate-key="state-ny">New York</option><option value="TX" data-translate-key="state-tx">Texas</option>
                                                                    </optgroup>
                                                                </select>
                                                            @elseif($childField['type'] == 'textarea')
                                                                <textarea class="input-field" id="{{ $childFieldId }}"
                                                                          name="{{ $childField['name'] }}"
                                                                          placeholder="{{ $childField['placeholder'] ?? '' }}"
                                                                          autocomplete="off" {{ !empty($childField['required']) ? 'required' : '' }}
                                                                          @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif
                                                                          data-translate-key="{{Str::slug($childField['name'])}}-placeholder"
                                                                ></textarea>
                                                                 {{-- NEW: Added block to handle 'note' type --}}
                                                                {{-- @elseif($childField['type'] == 'note')
                                                                    <p class="form-builder-note" 
                                                                    data-translate-key="{{Str::slug($childField['name'])}}-note">
                                                                    {!! $childField['label'] ?? '' !!}
                                                                    </p> --}}
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @else
                                @php $gridCols = $fieldGroup['col_count'] ?? 12;
                                $gridClass = 'grid-cols-' . $gridCols; @endphp
                                <div class="form-builder-group {{ $gridClass }}">
                                    @foreach($fieldGroup['fields'] as $fieldKey => $field)
                                        @php
                                            $colSpan = $field['col_count'] ?? 1;
                                            $colSpanClass = 'col-span-' . $colSpan;
                                            $fieldId = Str::slug($field['name']);
                                            $ariaValue = '';
                                            // Logic to determine aria-describedby value
                                            if (!empty($field['aria_describedby'])) {
                                                $ariaValue = Str::slug($field['aria_describedby']);
                                            } else if (!empty($field['aria_describedby'])) {
                                                $ariaValue = $fieldId . '-aria_describedby';
                                            }
                                        @endphp
                                        @if($fieldKey === 0 && (!empty($fieldGroup['title']) || !empty($fieldGroup['description'])))
                                            <div class="form-builder-input col-span-12">
                                                @if(!empty($fieldGroup['title']))
                                                    <h2 class="form-builder-group-title" data-translate-key="group-title-{{Str::slug($fieldGroup['title'])}}">{{ $fieldGroup['title'] }}</h2>
                                                @endif
                                                @if(!empty($fieldGroup['description']))
                                                    <p class="form-builder-group-description" data-translate-key="group-desc-{{Str::slug($fieldGroup['title'] ?? 'group-' . $groupKey . '-' . $stepKey)}}">{{ $fieldGroup['description'] }}</p>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="@if($field['type'] === 'textarea') form-builder-textarea-input @elseif($field['type'] === 'radio') form-builder-input col-span-12 @else form-builder-input @endif {{ $colSpanClass }}">
                                            @if(!empty($field['label']) && $field['type'] !== 'radio')
                                                <div class="input-label">
                                                    <label for="{{ $fieldId }}" data-translate-key="{{Str::slug($field['name'])}}-label">{!! $field['label'] !!}</label>
                                                    @if (!empty($field['tooltip']))
                                                        <div class="tooltip">
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                                 xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_2651_28791_2)">
                                                                    <path
                                                                        d="M8 14C11.3137 14 14 11.3137 14 8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8C2 11.3137 4.68629 14 8 14Z"
                                                                        stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                    <path d="M7.5 7.5H8V11H8.5" stroke="#1F2937" stroke-width="1.5"
                                                                          stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path
                                                                        d="M7.875 5.875C8.22018 5.875 8.5 5.59518 8.5 5.25C8.5 4.90482 8.22018 4.625 7.875 4.625C7.52982 4.625 7.25 4.90482 7.25 5.25C7.25 5.59518 7.52982 5.875 7.875 5.875Z"
                                                                        fill="#1F2937" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_2651_28791_2">
                                                                        <rect width="16" height="16" fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                            <div class="tooltip-content">
                                                                <p id="{{ $fieldId }}-tooltip-description" data-translate-key="{{Str::slug($field['name'])}}-tooltip">{{ $field['tooltip'] }}</p>
                                                            </div>
                                                            <span class="indicator-icon"></span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($field['type'] == 'text' || $field['type'] == 'email' || $field['type'] == 'number')
                                                <input class="input-field" type="{{$field['type']}}" id="{{ $fieldId }}" name="{{ $field['name'] }}"
                                                       placeholder="{{ $field['placeholder'] ?? '' }}" autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}
                                                       @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif data-translate-key="{{Str::slug($field['name'])}}-placeholder">
                                            @elseif($field['type'] == 'date')
                                                <div class="date-input-wrapper">
                                                    <input class="input-field" type="text" id="{{ $fieldId }}" name="{{ $field['name'] }}"
                                                           placeholder="{{ $field['placeholder'] ?? 'Select date' }}" autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}
                                                           @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif data-translate-key="{{Str::slug($field['name'])}}-placeholder">
                                                    <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1433_23590_2)">
                                                            <path d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1433_23590_2">
                                                                <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            @elseif($field['type'] == 'select')
                                                <select class="form-builder-select" id="{{ $fieldId }}" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }}
                                                        @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                    @if(!empty($field['placeholder'])) <option value="" data-translate-key="{{Str::slug($field['name'])}}-placeholder">{{ $field['placeholder'] }}</option> @endif
                                                    @foreach($field['options'] ?? [] as $option) <option value="{{ $option['value'] }}" data-translate-key="{{Str::slug($field['name'])}}-option-{{$option['value']}}">
                                                    {{ $option['label'] }}</option> @endforeach
                                                </select>
                                            @elseif($field['type'] == 'checkbox')
                                                @if(!empty($field['options']) && is_array($field['options']))
                                                    <div class="form-builder-checkbox-group">
                                                        @foreach($field['options'] as $option)
                                                            <div class="form-builder-checkbox-row">
                                                                <label class="form-builder-checkbox-label">
                                                                    <input type="checkbox"
                                                                           id="{{ $fieldId }}_{{ $option['value'] }}"
                                                                           name="{{ $field['name'] }}[]"
                                                                           value="{{ $option['value'] }}"
                                                                           class="form-builder-checkbox"
                                                                           {{ !empty($field['required']) ? 'required' : '' }}
                                                                           @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif
                                                                           @if(!empty($draftData[$field['name']]) && in_array($option['value'], $draftData[$field['name']])) checked @endif
                                                                    >
                                                                    <span class="form-builder-checkbox-custom"></span>
                                                                    <span class="form-builder-checkbox-text" data-translate-key="{{Str::slug($field['name'])}}-option-{{$option['value']}}">
                                                                        {{ $option['label'] ?? $option['value'] }}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="form-builder-checkbox-group">
                                                        <label class="form-builder-checkbox-label">
                                                            <input type="checkbox" id="{{ $fieldId }}" name="{{ $field['name'] }}"
                                                                   value="1"
                                                                   class="form-builder-checkbox"
                                                                   {{ !empty($field['required']) ? 'required' : '' }}
                                                                   @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif
                                                            >
                                                            <span class="form-builder-checkbox-custom"></span>
                                                            <span class="form-builder-checkbox-text" data-translate-key="{{Str::slug($field['name'])}}-label">
                                                                {{ $field['label'] ?? $field['name'] }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                @endif
                                            @elseif($field['type'] == 'country')
                                                <select class="form-builder-select" id="{{ $fieldId }}" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }} @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                    @if(!empty($field['placeholder']))
                                                        <option value="" data-translate-key="{{Str::slug($field['name'])}}-placeholder">{{ $field['placeholder'] }}</option>
                                                    @endif
                                                    @foreach($allCountries as $code => $name)
                                                        <option value="{{ $code }}" data-translate-key="country-{{ strtolower($code) }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                            @elseif($field['type'] == 'province')
                                                <select class="form-builder-select" id="{{ $fieldId }}" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }} @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif>
                                                    <option value="" data-translate-key="{{Str::slug($field['name'])}}-placeholder">{{ $field['placeholder'] ?? 'Select Province/State' }}</option>
                                                    <optgroup label="Canada">
                                                        <option value="AB" data-translate-key="province-ab">Alberta</option><option value="BC" data-translate-key="province-bc">British Columbia</option><option value="MB" data-translate-key="province-mb">Manitoba</option><option value="NB" data-translate-key="province-nb">New Brunswick</option><option value="NL" data-translate-key="province-nl">Newfoundland and Labrador</option><option value="NS" data-translate-key="province-ns">Nova Scotia</option><option value="ON" data-translate-key="province-on">Ontario</option><option value="PE" data-translate-key="province-pe">Prince Edward Island</option><option value="QC" data-translate-key="province-qc">Quebec</option><option value="SK" data-translate-key="province-sk">Saskatchewan</option>
                                                    </optgroup>
                                                    <optgroup label="United States">
                                                        <option value="AL" data-translate-key="state-al">Alabama</option><option value="AK" data-translate-key="state-ak">Alaska</option><option value="CA" data-translate-key="state-ca">California</option><option value="FL" data-translate-key="state-fl">Florida</option><option value="NY" data-translate-key="state-ny">New York</option><option value="TX" data-translate-key="state-tx">Texas</option>
                                                    </optgroup>
                                                </select>
                                            @elseif($field['type'] == 'textarea')
                                                <textarea class="input-field" id="{{ $fieldId }}" name="{{ $field['name'] }}"
                                                          placeholder="{{ $field['placeholder'] ?? '' }}"
                                                          autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}
                                                          @if(!empty($ariaValue)) aria-describedby="{{ $ariaValue }}" @endif
                                                          data-translate-key="{{Str::slug($field['name'])}}-placeholder"
                                                ></textarea>
                                                 {{-- NEW: Added block to handle 'note' type --}}
                                                    @elseif($field['type'] == 'note')
                                                        {{-- <p class="form-builder-note" 
                                                            data-translate-key="{{Str::slug($field['name'])}}-note">
                                                            {!! $field['label'] ?? '' !!}
                                                        </p> --}}
                                            @elseif($field['type'] == 'radio')
                                                <div class="form-builder-radio-input-heads">
                                                    <span class="radio-input-head-text" data-translate-key="{{Str::slug($field['name'])}}-label">{{ $field['label'] }}</span>
                                                    <div class="radio-inputs">
                                                        @php
                                                            $options = $field['options'] ?? [
                                                                ['label' => 'No', 'value' => 'no'],
                                                                ['label' => 'Yes', 'value' => 'yes']
                                                            ];
                                                            // Determine if this is a yes/no radio group
                                                            $isYesNo = count($options) === 2 
                                                                && collect($options)->pluck('value')->sort()->values()->all() === ['no', 'yes'];
                                                        @endphp
                                                        @foreach($options as $idx => $option)
                                                            <div class="form-builder-radio-input">
                                                                <label class="form-builder-radio-checkbox">
                                                                    <span class="form-builder-radio-label-text" data-translate-key="{{Str::slug($field['name'])}}-option-{{$option['value']}}">{{ $option['label'] }}</span>
                                                                    <input 
                                                                        type="radio" 
                                                                        name="{{ Str::slug($field['name']) }}" 
                                                                        value="{{ $option['value'] }}" 
                                                                        class="single-check" 
                                                                        {{ !empty($field['required']) ? 'required' : '' }} 
                                                                        @if($isYesNo)
                                                                            @if($option['value'] === 'no') checked @endif
                                                                        @else
                                                                            @if($idx === 0) checked @endif
                                                                        @endif
                                                                        hidden 
                                                                    />
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="form-cta">
            <button type="button" id="prev-button" class="nav-link hidden" data-translate-key="prev-btn">Previous</button>
            <div class="cta-group">
                <button type="button" id="next-button" class="btn-primary" data-translate-key="continue-btn">Continue</button>
                <button type="submit" id="submit-button" class="btn-primary hidden" data-translate-key="submit-btn">Submit Application</button>
            </div>
        </div>
    </form>

    <div class="comment-section-container">
        <div class="comment-section-wrapper">
            <h3 class="comment-section-title">Comments</h3>
            <div class="comment-list-container" id="comment-list-container">
                @if($userForm && !empty($userForm->comments))
                    @foreach($userForm->comments as $comment)
                        <div class="comment-item">
                            <div class="comment-header">
                                <span class="comment-author">{{ $comment['user_name'] }}</span>
                                <span class="comment-timestamp">{{ \Carbon\Carbon::parse($comment['created_at'])->diffForHumans() }}</span>
                            </div>
                            <div class="comment-body">
                                <p>{{ $comment['comment'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p id="no-comments-message">No comments yet.</p>
                @endif
            </div>
            <div class="comment-form-container">
                <form id="comment-form" action="{{ route('auth.form.rcic.add-comment', $userForm->id) }}" method="post">
                    @csrf
                    <textarea name="comment" id="comment-textarea" placeholder="Add a comment..."></textarea>
                    <button type="submit" id="submit-comment-btn">Comment</button>
                </form>
            </div>
        </div>
    </div>

    <div class="submit-success" style="display: none">
        <svg width="290" height="221" viewBox="0 0 290 221" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M39.7457 118.191C43.8218 122.267 47.8979 126.343 51.9741 130.419C56.5495 134.995 61.125 139.57 65.7006 144.146C68.9606 147.406 72.2206 150.666 75.4806 153.926C76.7473 155.192 78.0143 156.459 79.2815 157.727C83.4962 161.941 87.7109 166.156 91.9256 170.371C93.807 172.252 95.6884 174.133 97.5698 176.015C98.3482 176.793 99.3791 178.252 100.571 178.307C101.684 178.359 102.812 178.307 103.926 178.307H144.385C144.587 178.307 144.786 178.266 144.972 178.188C144.989 178.182 145.004 178.175 145.021 178.168C145.068 178.147 145.113 178.124 145.157 178.098C145.29 178.03 145.413 177.942 145.52 177.838C149.033 174.325 152.546 170.812 156.059 167.299C159.918 163.44 163.776 159.582 167.635 155.723L170.847 152.511L180.072 143.286C184.537 138.821 189.002 134.356 193.467 129.891L209.034 114.324L224.903 98.4552L239.209 84.1493C242.79 80.5677 246.372 76.9865 249.953 73.4054C251.699 71.6598 253.473 69.9383 255.192 68.1666C255.268 68.088 255.347 68.0115 255.424 67.9339C255.571 67.7959 255.687 67.6295 255.767 67.445C255.847 67.2604 255.889 67.0616 255.89 66.8605C255.891 66.8391 255.891 66.8179 255.892 66.7965C255.891 66.7774 255.892 66.7586 255.89 66.7398C255.889 66.5383 255.848 66.3389 255.768 66.154C255.688 65.969 255.571 65.8023 255.424 65.664C252.919 63.1591 250.414 60.654 247.909 58.1487C243.938 54.1773 239.967 50.2059 235.995 46.2344C235.076 45.3154 234.157 44.3962 233.238 43.4769C233.088 43.3422 232.919 43.2305 232.737 43.1454C232.721 43.1391 232.707 43.1323 232.692 43.1266C232.505 43.0479 232.305 43.0071 232.103 43.0066H189.107C188.823 43.0066 188.535 42.9918 188.251 43.0066C187.746 43.0389 187.275 43.2693 186.939 43.6475C186.354 44.2128 185.787 44.7987 185.212 45.3737C182.536 48.0505 179.859 50.7271 177.182 53.4037C173.107 57.4797 169.031 61.5555 164.955 65.6312C160.274 70.3122 155.593 74.9931 150.912 79.6739C146.429 84.1575 141.945 88.6412 137.461 93.125L126.898 103.688C125.418 105.168 123.937 106.649 122.457 108.129C121.206 106.879 119.955 105.628 118.704 104.377L108.056 93.729C106.326 91.9983 104.648 90.1809 102.849 88.5211C102.823 88.4978 102.8 88.4722 102.775 88.4479C102.626 88.3134 102.457 88.2017 102.275 88.1164C102.26 88.1102 102.245 88.1031 102.23 88.0974C102.043 88.0188 101.843 87.978 101.641 87.9774H58.4891C58.1661 87.9257 57.836 87.9408 57.5191 88.0218C57.2022 88.1027 56.9053 88.2478 56.6467 88.4481C55.533 89.445 54.5167 90.5781 53.4598 91.6349C51.1393 93.9557 48.8187 96.2763 46.4981 98.5967L34.6668 110.428L34.4601 110.635C34.165 110.939 34 111.346 34 111.77C34 112.194 34.165 112.601 34.4601 112.905L39.7457 118.191ZM88.103 105.39L88.1106 105.382C92.0812 101.412 96.0516 97.4411 100.022 93.4708L101.64 91.8528L104.77 94.9828C108.163 98.3761 111.556 101.769 114.949 105.162L121.321 111.534C123.798 114.01 126.275 116.487 128.751 118.964L137.97 128.182C139.7 129.913 141.378 131.73 143.177 133.39C143.203 133.413 143.226 133.439 143.251 133.463C143.389 133.61 143.555 133.726 143.739 133.806C143.924 133.886 144.123 133.928 144.324 133.928C144.346 133.93 144.367 133.929 144.389 133.93C144.407 133.929 144.426 133.93 144.445 133.929C144.646 133.928 144.845 133.887 145.03 133.807C145.215 133.727 145.382 133.61 145.521 133.463C146.303 132.68 147.086 131.898 147.869 131.115L154.251 124.733L154.259 124.725C157.404 121.58 160.549 118.435 163.694 115.289L163.71 115.273C167.545 111.439 171.38 107.604 175.215 103.768L175.24 103.744C179.433 99.5504 183.626 95.3571 187.82 91.1638L187.835 91.1484L200.512 78.4714C204.472 74.5114 208.433 70.551 212.393 66.5903C214.069 64.9145 215.745 63.2387 217.421 61.5629C219.096 59.8871 220.773 58.2108 222.449 56.5342C224.853 54.1301 227.258 51.7259 229.662 49.3216C230.468 48.5149 231.323 47.7296 232.132 46.9109C234.249 49.0277 236.366 51.1445 238.482 53.2615C242.454 57.2327 246.425 61.2041 250.397 65.1757L252.02 66.7985C251.188 67.6295 250.357 68.4606 249.526 69.2919L239.932 78.8859L226.366 92.4517L210.655 108.163C205.364 113.455 200.072 118.747 194.78 124.038L180.727 138.091L170.349 148.47C168.751 150.068 167.153 151.667 165.554 153.265C162.912 155.907 160.27 158.549 157.629 161.191L144.386 174.433L141.128 171.175L132.08 162.127L131.996 162.043L122.68 152.727C118.491 148.538 114.302 144.348 110.112 140.159L103.891 133.938C102.838 132.885 101.785 131.832 100.733 130.779C97.6978 127.745 94.6632 124.71 91.6286 121.675C89.2308 119.278 86.8329 116.88 84.4348 114.482C83.5377 113.585 82.6655 112.635 81.7535 111.74C83.87 109.623 85.9865 107.507 88.103 105.39Z" fill="#283AFF" />
            <path d="M30.4287 52.7284C30.2697 52.7284 30.1172 52.6652 30.0048 52.5527C29.8923 52.4403 29.8291 52.2878 29.8291 52.1288C29.8291 43.5477 27.8564 41.5751 19.2754 41.5751C19.1164 41.5751 18.9639 41.5119 18.8514 41.3995C18.739 41.287 18.6758 41.1345 18.6758 40.9755C18.6758 40.8164 18.739 40.6639 18.8514 40.5515C18.9639 40.439 19.1164 40.3759 19.2754 40.3759C27.8564 40.3759 29.8291 38.4032 29.8291 29.8221C29.8291 29.6631 29.8923 29.5106 30.0047 29.3982C30.1172 29.2857 30.2697 29.2225 30.4287 29.2225C30.5877 29.2225 30.7403 29.2857 30.8527 29.3982C30.9651 29.5106 31.0283 29.6631 31.0283 29.8221C31.0283 38.4032 33.001 40.3759 41.582 40.3759C41.7411 40.3759 41.8936 40.439 42.006 40.5515C42.1185 40.6639 42.1816 40.8164 42.1816 40.9755C42.1816 41.1345 42.1185 41.287 42.006 41.3995C41.8936 41.5119 41.7411 41.5751 41.582 41.5751C33.001 41.5751 31.0283 43.5477 31.0283 52.1288C31.0283 52.2878 30.9651 52.4403 30.8527 52.5527C30.7402 52.6652 30.5877 52.7284 30.4287 52.7284ZM25.2402 40.9755C26.5177 41.2381 27.6901 41.8697 28.6123 42.7919C29.5345 43.7141 30.166 44.8865 30.4287 46.1639C30.6914 44.8865 31.3229 43.7141 32.2451 42.7919C33.1673 41.8697 34.3397 41.2381 35.6172 40.9755C34.3397 40.7128 33.1673 40.0813 32.2451 39.1591C31.3229 38.2369 30.6914 37.0645 30.4287 35.787C30.166 37.0645 29.5345 38.2369 28.6123 39.1591C27.6901 40.0813 26.5177 40.7128 25.2402 40.9755Z" fill="#97BAFF" />
            <path d="M42.0742 36.12C41.9152 36.12 41.7627 36.0568 41.6503 35.9443C41.5378 35.8319 41.4746 35.6794 41.4746 35.5204C41.4746 31.1571 40.5918 30.2743 36.2285 30.2743C36.0695 30.2743 35.917 30.2111 35.8045 30.0987C35.6921 29.9862 35.6289 29.8337 35.6289 29.6747C35.6289 29.5157 35.6921 29.3631 35.8045 29.2507C35.917 29.1382 36.0695 29.0751 36.2285 29.0751C40.5918 29.0751 41.4746 28.1923 41.4746 23.829C41.4746 23.67 41.5378 23.5174 41.6502 23.405C41.7627 23.2925 41.9152 23.2294 42.0742 23.2294C42.2332 23.2294 42.3858 23.2925 42.4982 23.405C42.6107 23.5174 42.6738 23.67 42.6738 23.829C42.6738 28.1923 43.5566 29.0751 47.9199 29.0751C48.0789 29.0751 48.2315 29.1382 48.3439 29.2507C48.4564 29.3631 48.5195 29.5157 48.5195 29.6747C48.5195 29.8337 48.4564 29.9862 48.3439 30.0987C48.2315 30.2111 48.0789 30.2743 47.9199 30.2743C43.5566 30.2743 42.6738 31.1571 42.6738 35.5204C42.6738 35.6794 42.6106 35.8319 42.4982 35.9443C42.3857 36.0568 42.2332 36.12 42.0742 36.12ZM40.2148 29.6747C41.0536 30.028 41.7209 30.6953 42.0742 31.5341C42.4276 30.6953 43.0949 30.028 43.9336 29.6747C43.0949 29.3213 42.4276 28.654 42.0742 27.8153C41.7209 28.654 41.0535 29.3213 40.2148 29.6747Z" fill="#97BAFF" />
            <path d="M236.429 176.728C236.27 176.728 236.117 176.665 236.005 176.553C235.892 176.44 235.829 176.288 235.829 176.129C235.829 167.548 233.856 165.575 225.275 165.575C225.116 165.575 224.964 165.512 224.851 165.399C224.739 165.287 224.676 165.134 224.676 164.975C224.676 164.816 224.739 164.664 224.851 164.551C224.964 164.439 225.116 164.376 225.275 164.376C233.856 164.376 235.829 162.403 235.829 153.822C235.829 153.663 235.892 153.511 236.005 153.398C236.117 153.286 236.27 153.223 236.429 153.223C236.588 153.223 236.74 153.286 236.853 153.398C236.965 153.511 237.028 153.663 237.028 153.822C237.028 162.403 239.001 164.376 247.582 164.376C247.741 164.376 247.894 164.439 248.006 164.551C248.118 164.664 248.182 164.816 248.182 164.975C248.182 165.134 248.118 165.287 248.006 165.399C247.894 165.512 247.741 165.575 247.582 165.575C239.001 165.575 237.028 167.548 237.028 176.129C237.028 176.288 236.965 176.44 236.853 176.553C236.74 176.665 236.588 176.728 236.429 176.728ZM231.24 164.975C232.518 165.238 233.69 165.87 234.612 166.792C235.534 167.714 236.166 168.886 236.429 170.164C236.691 168.886 237.323 167.714 238.245 166.792C239.167 165.87 240.34 165.238 241.617 164.975C240.34 164.713 239.167 164.081 238.245 163.159C237.323 162.237 236.691 161.064 236.429 159.787C236.166 161.064 235.535 162.237 234.612 163.159C233.69 164.081 232.518 164.713 231.24 164.975Z" fill="#97BAFF" />
            <path d="M248.074 160.12C247.915 160.12 247.763 160.057 247.65 159.944C247.538 159.832 247.475 159.679 247.475 159.52C247.475 155.157 246.592 154.274 242.229 154.274C242.069 154.274 241.917 154.211 241.805 154.099C241.692 153.986 241.629 153.834 241.629 153.675C241.629 153.516 241.692 153.363 241.805 153.251C241.917 153.138 242.069 153.075 242.229 153.075C246.592 153.075 247.475 152.192 247.475 147.829C247.475 147.67 247.538 147.517 247.65 147.405C247.763 147.293 247.915 147.229 248.074 147.229C248.233 147.229 248.386 147.293 248.498 147.405C248.611 147.517 248.674 147.67 248.674 147.829C248.674 152.192 249.557 153.075 253.92 153.075C254.079 153.075 254.231 153.138 254.344 153.251C254.456 153.363 254.52 153.516 254.52 153.675C254.52 153.834 254.456 153.986 254.344 154.099C254.231 154.211 254.079 154.274 253.92 154.274C249.557 154.274 248.674 155.157 248.674 159.52C248.674 159.679 248.611 159.832 248.498 159.944C248.386 160.057 248.233 160.12 248.074 160.12ZM246.215 153.675C247.054 154.028 247.721 154.695 248.074 155.534C248.428 154.695 249.095 154.028 249.934 153.675C249.095 153.321 248.428 152.654 248.074 151.815C247.721 152.654 247.054 153.321 246.215 153.675Z" fill="#97BAFF" />
        </svg>
        <div class="success-content">
            <p class="title" data-translate-key="success-title">Thank you! form updated successfully.</p>
            {{-- <p class="description" data-translate-key="success-desc">Our experts will review your submission and get back to you within 24 hours to schedule the meeting. --}}
            </p>
            <div class="back-to-dashboard">
                <a href="{{ route('auth.rcic.dashboard') }}" class="dashboard-link btn-outline">
                    <span data-translate-key="back-to-dashboard">Back to Dashboard</span>
                </a>
            </div>
        </div>
</div>
</div>
</div>
</section>

{{-- Add some CSS for the new features --}}
    <style>
    .draft-notification {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        z-index: 10001;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.5s, visibility 0.5s;
    }
    .draft-notification.show {
        opacity: 1;
        visibility: visible;
    }
    .draft-notification.error {
        background-color: #dc3545;
    }
    .form-cta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }
    .form-builder-group-description {
        margin-bottom: 1rem;
        font-size: 0.9rem;
        color: #4b5563; /* A slightly lighter text color */
        line-height: 1.5;
    }
    /* --- NEW CSS FOR VALIDATION --- */
    .form-builder-radio-input-heads.is-invalid {
        border: 1px solid #dc3545; /* Red border */
        border-radius: 8px; /* Match your design */
        padding: 5px;
        background-color: #f8d7da; /* Light red background */
    }

    .main-content-wrapper {
        display: grid;
        /* grid-template-columns: 1fr 350px; */
        gap: 2rem;
    }
    .comment-column {
        border-left: 1px solid #e5e7eb;
        padding-left: 2rem;
    }
    .comment-section-container {
     margin-block: 20px;
    }
    .comment-section-wrapper {
        position: sticky;
        top: 2rem;
    }
    .comment-section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .comment-list-container {
        max-height: 60vh;
        overflow-y: auto;
        margin-bottom: 1rem;
    }
    .comment-item {
        background-color: #f9fafb;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .comment-author {
        font-weight: 600;
    }
    .comment-timestamp {
        font-size: 0.75rem;
        color: #6b7280;
    }
    .comment-body p {
        margin: 0;
        color: #374151;
    }
    #comment-form textarea {
        width: 100%;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        padding: 0.5rem;
        resize: vertical;
    }
    #submit-comment-btn {
        margin-top: 0.5rem;
        background-color: #4f46e5;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        cursor: pointer;
        float: right;
    }
    #submit-comment-btn:hover {
        background-color: #4338ca;
    }
</style>



<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Get Draft Data from PHP ---
    const draftData = @json($draftData ?? null);

    // console.log(draftData);

    // --- TRANSLATION LOGIC ---
    const translator = {
        currentLang: 'en',
        originalTexts: {},
        translations: { 'en': {} },
        monthTranslations: {},
        init() {
            this.gatherOriginals();
            const languageMenu = document.getElementById('languageMenu');
            const languageSwitchBtn = document.getElementById('language-switch-btn');
            const selectedLanguageInput = document.getElementById('selectedLanguage');
            languageSwitchBtn.addEventListener('click', () => languageMenu.classList.toggle('show'));
            languageMenu.addEventListener('click', (e) => {
                if (e.target.tagName === 'LI') {
                    const langCode = e.target.dataset.lang;
                    const langName = e.target.textContent;
                    if (langCode && langCode !== this.currentLang) {
                        languageSwitchBtn.firstChild.textContent = langName + ' ';
                        this.translateTo(langCode);
                        selectedLanguageInput.value = langName;
                    }
                    languageMenu.classList.remove('show');
                }
            });
            document.addEventListener('click', (e) => {
                if (!languageSwitchBtn.contains(e.target) && !languageMenu.contains(e.target)) {
                    languageMenu.classList.remove('show');
                }
            });
        },
        gatherOriginals(rootNode = document) {
            rootNode.querySelectorAll('[data-translate-key]').forEach(el => {
                const key = el.dataset.translateKey;
                if (this.originalTexts[key]) return;
                let text = '';
                if (el.matches('input[placeholder], textarea[placeholder]')) {
                    text = el.placeholder;
                } else {
                    text = el.innerHTML.trim();
                }
                this.originalTexts[key] = text;
            });
            this.translations.en = { ...this.originalTexts };
        },
        async translateTo(lang) {
            if (!lang || lang === this.currentLang) return;
            this.currentLang = lang;
            if (lang === 'en') {
                this.applyTranslations(lang);
                renderCalendar(); return;
            }
            if (this.translations[lang]) {
                this.applyTranslations(lang);
                renderCalendar(); return;
            }
            const loader = document.getElementById('translation-loader');
            loader.style.display = 'flex';
            const promises = [];
            const newTranslations = {};
            for (const key in this.originalTexts) {
                const text = this.originalTexts[key];
                if (!text || !text.trim() || text.trim().startsWith('<')) {
                    newTranslations[key] = text; continue;
                }
                const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${lang}&dt=t&q=${encodeURIComponent(text)}`;
                const promise = fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        if (data && data[0] && data[0][0] && data[0][0][0]) {
                            newTranslations[key] = data[0][0][0];
                        } else { newTranslations[key] = text; }
                    }).catch(() => newTranslations[key] = text);
                promises.push(promise);
            }
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            const dayNames = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

            const monthPromises = monthNames.map(month => {
                const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${lang}&dt=t&q=${encodeURIComponent(month)}`;
                return fetch(url).then(res => res.json()).then(data => (data && data[0] && data[0][0] && data[0][0][0]) ? data[0][0][0] : month).catch(() => month);
            });
            const dayPromises = dayNames.map(day => {
                const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${lang}&dt=t&q=${encodeURIComponent(day)}`;
                return fetch(url).then(res => res.json()).then(data => (data && data[0] && data[0][0] && data[0][0][0]) ? data[0][0][0] : day).catch(() => day);
            });

            await Promise.all(promises);
            const translatedMonths = await Promise.all(monthPromises);
            const translatedDays = await Promise.all(dayPromises);

            this.translations[lang] = newTranslations;
            this.monthTranslations[lang] = { months: translatedMonths, days: translatedDays };

            this.applyTranslations(lang);
            renderCalendar();
            loader.style.display = 'none';
        },
        applyTranslations(lang, rootNode = document) {
            const texts = this.translations[lang];
            if (!texts) return;
            rootNode.querySelectorAll('[data-translate-key]').forEach(el => {
                const key = el.dataset.translateKey;
                if (texts[key] !== undefined) {
                    const translatedText = texts[key];
                    if (el.matches('input[placeholder], textarea[placeholder]')) {
                        el.placeholder = translatedText;
                    } else {
                        if (key === 'add-time-slot-btn') {
                            const countMatch = el.innerHTML.match(/\(\d\/\d\)/);
                            el.innerHTML = `${translatedText.replace(/\(.*\)/, '').trim()} ${countMatch ? countMatch[0] : '(0/3)'}`;
                        } else { el.innerHTML = translatedText; }
                    }
                }
            });
        }
    };

    // --- Intro Screen Elements & Logic ---
    const pageLevelBackButton = document.getElementById('page-level-back-button');
    const startScreen1 = document.getElementById('start-screen-1');
    const startScreen2 = document.getElementById('start-screen-2');
    const mainFormWrapper = document.getElementById('main-form-wrapper');
    const continueToFeaturesBtn = document.getElementById('continue-to-features');
    const startApplicationBtn = document.getElementById('start-application');
    const successScreen = document.querySelector('.submit-success');

    if (continueToFeaturesBtn) {
        continueToFeaturesBtn.addEventListener('click', () => {
            startScreen1.classList.add('hidden');
            startScreen2.classList.remove('hidden');
        });
    }
    if (startApplicationBtn) {
        startApplicationBtn.addEventListener('click', () => {
            startScreen2.classList.add('hidden');
            if (pageLevelBackButton) pageLevelBackButton.classList.add('hidden');
            mainFormWrapper.classList.remove('hidden');
            initializeFormFeatures();
        });
    }
    if (pageLevelBackButton) {
        pageLevelBackButton.addEventListener('click', (e) => {
            if (startScreen2 && !startScreen2.classList.contains('hidden')) {
                e.preventDefault();
                startScreen2.classList.add('hidden');
                startScreen1.classList.remove('hidden');
            }
        });
    }

    // --- Main Form Logic ---
    const stepFormContainer = document.getElementById('step-form-container');
    if (!stepFormContainer) return;

    const stepContents = document.querySelectorAll('.step-form');
    const prevButton = document.getElementById('prev-button');
    const nextButton = document.getElementById('next-button');
    const submitButton = document.getElementById('submit-button');
    const saveDraftButton = document.getElementById('save-draft-button');
    const stepper = document.getElementById('stepper');
    const stepperIndicators = document.querySelectorAll('.stepper .step');
    const stepperPrevBtn = document.getElementById('stepper-prev');
    const stepperNextBtn = document.getElementById('stepper-next');
    const audioButton = document.querySelector('.enable-audio');

    let currentStep = 1;
    const totalSteps = {{ $totalSteps }};
    let isAudioEnabled = false;

    // --- Helper Functions ---
    function addRequiredAsterisks(container = document) {
        container.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
            if (field.offsetParent === null && field.type !== 'hidden') return;
            const parentContainer = field.closest('.form-builder-input, .form-builder-textarea-input, .dynamic-item-wrapper') || field.parentElement;
            if (parentContainer) {
                let labelElement = parentContainer.querySelector('.input-label label, .radio-input-head-text, .calender-description');
                if (labelElement && !labelElement.querySelector('.required-asterisk')) {
                    labelElement.insertAdjacentHTML('beforeend', ' <span class="required-asterisk">*</span>');
                }
            }
        });
    }

    function speakText(text) {
        if (!isAudioEnabled || !text || typeof text !== 'string' || !('speechSynthesis' in window)) return;
        try {
            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(text.trim().replace('*', 'Required.'));
            window.speechSynthesis.speak(utterance);
        } catch (e) {
            console.error("Speech synthesis failed.", e);
            isAudioEnabled = false;
            audioButton.classList.remove('audio-enabled');
            const audioBtnSpan = audioButton.querySelector('span');
            audioBtnSpan.textContent = 'Enable Audio';
            translator.applyTranslations(translator.currentLang, audioBtnSpan.parentElement);
        }
    }

    function toggleAudioFeature() {
        isAudioEnabled = !isAudioEnabled;
        audioButton.classList.toggle('audio-enabled', isAudioEnabled);
        const span = audioButton.querySelector('span');
        if (isAudioEnabled) {
            span.dataset.translateKey = "disable-audio-btn";
            span.textContent = 'Disable Audio';
            translator.originalTexts["disable-audio-btn"] = 'Disable Audio';
            translator.translations['en']["disable-audio-btn"] = 'Disable Audio';
            speakText('Audio has been enabled.');
        } else {
            span.dataset.translateKey = "enable-audio-btn";
            span.textContent = 'Enable Audio';
            window.speechSynthesis.cancel();
        }
        translator.translateTo(translator.currentLang);
    }

    function updateStepperControls() {
        if (!stepper) return;
        const isScrollable = stepper.scrollWidth > stepper.clientWidth;
        stepperPrevBtn.classList.toggle('hidden', !isScrollable);
        stepperNextBtn.classList.toggle('hidden', !isScrollable);
        if (isScrollable) {
            stepperPrevBtn.disabled = stepper.scrollLeft <= 0;
            stepperNextBtn.disabled = stepper.scrollLeft >= (stepper.scrollWidth - stepper.clientWidth - 1);
        }
    }

    // --- **MODIFIED AND IMPROVED** Validation Function ---
    function validateCurrentStep() {
        let isStepValid = true;
        const currentStepElement = document.querySelector(`.step-form[data-step-content="${currentStep}"]`);
        if (!currentStepElement) return false;

        // Clear previous validation highlights for this step
        currentStepElement.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

        // Validate regular input, select, textarea fields
        const requiredFields = currentStepElement.querySelectorAll('input[required]:not([type="radio"]), select[required], textarea[required]');
        requiredFields.forEach(field => {
            // Only validate visible fields
            if (field.offsetParent !== null && field.value.trim() === '') {
                isStepValid = false;
                field.classList.add('is-invalid');
            }
        });

        // **IMPROVED** Validate radio button groups separately and more explicitly
        const radioGroups = {};
        currentStepElement.querySelectorAll('input[type="radio"][required]').forEach(radio => {
            // Only validate visible radio groups
            if(radio.offsetParent !== null) {
                if (!radioGroups[radio.name]) {
                    radioGroups[radio.name] = false; // Mark group as not-yet-validated
                }
            }
        });

        for (const name in radioGroups) {
            const isGroupChecked = currentStepElement.querySelector(`input[name="${name}"]:checked`);
            if (!isGroupChecked) {
                isStepValid = false;
                // Add the invalid class to the visible container for clear visual feedback
                const firstRadioInGroup = currentStepElement.querySelector(`input[name="${name}"]`);
                const radioContainer = firstRadioInGroup.closest('.form-builder-radio-input-heads');
                if (radioContainer) {
                    radioContainer.classList.add('is-invalid');
                }
            }
        }

        return isStepValid;
    }


    function updateButtonVisibility() {
        prevButton.classList.toggle('hidden', currentStep === 1);
        nextButton.classList.toggle('hidden', currentStep >= totalSteps);
        submitButton.classList.toggle('hidden', currentStep !== totalSteps);
    }

    function showStep(stepNumber) {
        currentStep = stepNumber;
        stepContents.forEach(content => { content.classList.add('hidden'); content.classList.remove('active'); });
        stepperIndicators.forEach(indicator => indicator.classList.remove('active'));
        const contentToShow = document.querySelector(`.step-form[data-step-content="${stepNumber}"]`);
        if (contentToShow) { contentToShow.classList.remove('hidden'); contentToShow.classList.add('active'); }
        const indicatorToActivate = document.querySelector(`.stepper .step[data-step-id="${stepNumber}"]`);
        if (indicatorToActivate) {
            indicatorToActivate.classList.add('active');
            indicatorToActivate.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
        updateButtonVisibility();
        window.scrollTo(0, 0);
    }

    // --- Schedule Meeting Logic ---
    const addTimeCtaBtn = document.getElementById('add-time-cta');
    const modalBackdrop = document.getElementById('time-slot-modal-backdrop');
    const saveSlotBtn = document.getElementById('save-slot-btn');
    const calendarGrid = document.getElementById('calendar-grid');
    const currentMonthDisplay = document.getElementById('current-month-display');
    const prevMonthBtn = document.getElementById('prev-month-btn');
    const nextMonthBtn = document.getElementById('next-month-btn');
    const timeOptionsGrid = document.getElementById('time-options-grid');
    const selectedSlotsContainer = document.getElementById('selected-time-slots-container');
    const timeSlotsInputHidden = document.getElementById('time-slots-input-hidden');
    let selectedSlots = [];
    const MAX_SLOTS = 3;
    let currentDate = new Date();
    currentDate.setHours(0, 0, 0, 0);
    let calendarDate = new Date(currentDate);
    let tempSelectedDate = null;
    let tempSelectedTime = null;
    function renderCalendar() {
        if (!calendarGrid) return;
        calendarGrid.innerHTML = '';
        const year = calendarDate.getFullYear();
        const month = calendarDate.getMonth();
        const trans = translator.monthTranslations[translator.currentLang];
        const monthName = (translator.currentLang === 'en' || !trans) ? calendarDate.toLocaleString('default', { month: 'long' }) : trans.months[month];
        currentMonthDisplay.textContent = `${monthName}, ${year}`;
        const dayHeader = document.querySelector('.calendar-grid-header');
        if (trans && trans.days) {
            dayHeader.querySelectorAll('div').forEach((div, i) => div.textContent = trans.days[i]);
        }
        const firstDayOfMonth = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        for (let i = 0; i < firstDayOfMonth; i++) { calendarGrid.insertAdjacentHTML('beforeend', '<div></div>'); }
        for (let i = 1; i <= daysInMonth; i++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'day';
            dayEl.textContent = i;
            const dayDate = new Date(year, month, i);
            if (dayDate < currentDate) {
                dayEl.classList.add('disabled');
            } else {
                dayEl.addEventListener('click', () => selectDate(dayEl, dayDate));
            }
            if (tempSelectedDate && dayDate.getTime() === tempSelectedDate.getTime()) { dayEl.classList.add('selected'); }
            if (dayDate.getTime() === currentDate.getTime()) { dayEl.classList.add('today'); }
            calendarGrid.appendChild(dayEl);
        }
        prevMonthBtn.disabled = (calendarDate.getFullYear() === currentDate.getFullYear() && calendarDate.getMonth() === currentDate.getMonth());
    }
    function selectDate(element, date) {
        tempSelectedDate = date;
        calendarGrid.querySelectorAll('.day.selected').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
        updateSaveButtonState();
    }
    function selectTime(element, time) {
        tempSelectedTime = time;
        timeOptionsGrid.querySelectorAll('.time.selected').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
        updateSaveButtonState();
    }
    function updateSaveButtonState() {
        if (saveSlotBtn) saveSlotBtn.disabled = !(tempSelectedDate && tempSelectedTime);
    }
    function updateSelectedSlotsDisplay() {
        if (!selectedSlotsContainer || !addTimeCtaBtn) return;
        selectedSlotsContainer.innerHTML = '';
        selectedSlots.forEach((slot, index) => {
            const slotDate = new Date(slot.date);
            const trans = translator.monthTranslations[translator.currentLang];
            const monthName = (translator.currentLang === 'en' || !trans) ? slotDate.toLocaleString('en-US', { month: 'long' }) : trans.months[slotDate.getMonth()];
            const dateString = `${monthName} ${slotDate.getDate()}, ${slotDate.getFullYear()}`;
            const timeString = slot.time;
            const slotEl = document.createElement('div');
            slotEl.className = 'selected-time-slot';
            slotEl.innerHTML = `
                <div class="slot-info">
                    <div class="slot"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M16.25 3.125H3.75C3.40482 3.125 3.125 3.40482 3.125 3.75V16.25C3.125 16.5952 3.90482 16.875 3.75 16.875H16.25C16.5952 16.875 16.875 16.5952 16.875 16.25V3.75C16.875 3.40482 16.5952 3.125 16.25 3.125Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M13.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M6.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M3.125 6.875H16.875" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></g></svg><span>${dateString}</span></div>
                    <div class="slot"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 18.3333C14.6024 18.3333 18.3333 14.6023 18.3333 9.99996C18.3333 5.39759 14.6024 1.66663 10 1.66663C5.39763 1.66663 1.66667 5.39759 1.66667 9.99996C1.66667 14.6023 5.39763 18.3333 10 18.3333Z" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 5V10L13.3333 11.6667" stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span>${timeString}</span></div>
                </div>
                <button type="button" class="remove-slot-btn" data-index="${index}" aria-label="Remove slot"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 5L15 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>`;
            selectedSlotsContainer.appendChild(slotEl);
        });
        const addTimeBtnSpan = addTimeCtaBtn.querySelector('span');
        const translatedBase = translator.translations[translator.currentLang]?.['add-time-slot-btn'] || 'Add Time Slot';
        addTimeBtnSpan.textContent = `${translatedBase.replace(/\(.*\)/, '').trim()} (${selectedSlots.length}/${MAX_SLOTS})`;
        addTimeCtaBtn.disabled = selectedSlots.length >= MAX_SLOTS;
        timeSlotsInputHidden.value = selectedSlots.length > 0 ? JSON.stringify(selectedSlots.map(s => ({date: s.date, time: s.time}))) : '';
        document.querySelectorAll('.remove-slot-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const indexToRemove = parseInt(e.currentTarget.getAttribute('data-index'));
                selectedSlots.splice(indexToRemove, 1);
                updateSelectedSlotsDisplay();
            });
        });
    }

    // --- Dynamic Fields Logic ---
    const addResidenceBtn = document.getElementById('add-previous-residence-btn');
    const residenceTemplate = document.getElementById('previous-residence-template');
    const residencesList = document.getElementById('previous-residences-list');
    let residenceIndex = 0;
    function addResidenceRow(data = null) {
        if (!residenceTemplate || !residencesList) return;
        const clone = residenceTemplate.content.cloneNode(true);
        const itemWrapper = clone.querySelector('.dynamic-item-wrapper');
        itemWrapper.querySelectorAll('input, select').forEach(field => {
            const nameAttr = field.getAttribute('name');
            if (nameAttr) field.name = nameAttr.replace('__INDEX__', residenceIndex);
            if (field.id) field.id = field.id.replace('__INDEX__', residenceIndex);
            if (data) {
                const fieldName = nameAttr.match(/\[(\w+)\]$/)[1];
                if(data[fieldName]) field.value = data[fieldName];
            }
        });
        itemWrapper.querySelectorAll('label').forEach(label => {
            if (label.htmlFor) label.htmlFor = label.htmlFor.replace('__INDEX__', residenceIndex);
        });
        translator.applyTranslations(translator.currentLang, clone);
        residencesList.appendChild(clone);
        residenceIndex++;
        addRequiredAsterisks(itemWrapper);
    }
    if (addResidenceBtn) {
        translator.gatherOriginals(residenceTemplate.content);
        addResidenceBtn.addEventListener('click', () => addResidenceRow());
    }
    if(residencesList) {
        residencesList.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-dynamic-item-btn');
            if(removeBtn) removeBtn.closest('.dynamic-item-wrapper').remove();
        });
    }

    // --- DRAFT FUNCTIONALITY ---
    function populateFormFromDraft(data) {
        if (!data) return;
        // comsol.log(data);
        let formData;
        try {
            // Accept both object and JSON string
            if (typeof data === 'string') {
                try {
                    formData = JSON.parse(data);
                } catch (e) {
                    // If it's already an object in string form (e.g., "[object Object]"), fallback
                    console.error("Draft data is not valid JSON string, attempting to use as object:", e);
                    return;
                }
            } else if (typeof data === 'object' && data !== null) {
                formData = data;
            } else {
                console.error("Draft data is neither an object nor a valid JSON string.");
                return;
            }

            Object.entries(formData).forEach(([name, value]) => {
                if (!value) return;
                if (name === 'previous_residences' && Array.isArray(value)) {
                    const radioYes = document.querySelector('input[name="have-you-lived-in-other-countries"][value="yes"]');
                    if(radioYes) {
                        radioYes.checked = true;
                        radioYes.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    value.forEach(residenceData => addResidenceRow(residenceData));
                    return;
                }
                if (name === 'time_slots_data' && value) {
                    try {
                        selectedSlots = typeof value === 'string' ? JSON.parse(value) : value;
                        updateSelectedSlotsDisplay();
                    } catch(e) { console.error("Could not parse time slots data:", e); }
                    return;
                }
                const radio = document.querySelector(`input[type="radio"][name="${name}"][value="${value}"]`);
                if (radio) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change', { bubbles: true }));
                    return;
                }
                const field = document.querySelector(`[name="${name}"]`);
                if (field) {
                    field.value = value;
                }
            });

            // **MODIFICATION**: This part was removed to always start the form from step 1.
            // showStep(1); // Explicitly ensure we start at step 1.

        } catch (e) {
            console.error("Failed to parse or apply draft data:", e);
        }
    }

    function showDraftNotification(message, isError = false) {
        const notification = document.getElementById('draft-status-notification');
        if (!notification) return;
        notification.textContent = message;
        notification.classList.toggle('error', isError);
        notification.classList.add('show');
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    // --- Event Listeners ---
    if(addTimeCtaBtn) addTimeCtaBtn.addEventListener('click', () => {
        tempSelectedDate = null; tempSelectedTime = null; renderCalendar();
        if (timeOptionsGrid) timeOptionsGrid.querySelectorAll('.time.selected').forEach(el => el.classList.remove('selected'));
        updateSaveButtonState();
        if(modalBackdrop) modalBackdrop.classList.remove('hidden');
    });
    if(modalBackdrop) {
        modalBackdrop.addEventListener('click', (e) => { if (e.target === modalBackdrop) modalBackdrop.classList.add('hidden'); });
        modalBackdrop.querySelector('.modal-close-btn')?.addEventListener('click', () => modalBackdrop.classList.add('hidden'));
    }
    if(prevMonthBtn) prevMonthBtn.addEventListener('click', () => { calendarDate.setMonth(calendarDate.getMonth() - 1); renderCalendar(); });
    if(nextMonthBtn) nextMonthBtn.addEventListener('click', () => { calendarDate.setMonth(calendarDate.getMonth() + 1); renderCalendar(); });
    if(timeOptionsGrid) timeOptionsGrid.querySelectorAll('.time').forEach(timeEl => { timeEl.addEventListener('click', () => selectTime(timeEl, timeEl.dataset.time)); });
    if(saveSlotBtn) saveSlotBtn.addEventListener('click', () => {
        if (tempSelectedDate && tempSelectedTime && selectedSlots.length < MAX_SLOTS) {
            selectedSlots.push({ date: tempSelectedDate.toISOString().split('T')[0], time: tempSelectedTime });
            updateSelectedSlotsDisplay();
            modalBackdrop.classList.add('hidden');
        }
    });

    nextButton.addEventListener('click', function () {
        if (!validateCurrentStep()) {
            const firstError = document.querySelector(`.step-form[data-step-content="${currentStep}"] .is-invalid`);
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }
        if (currentStep < totalSteps) {
            showStep(currentStep + 1);
        }
    });

    prevButton.addEventListener('click', function () {
        if (currentStep > 1) showStep(currentStep - 1);
    });

 

    if (saveDraftButton) {
        saveDraftButton.addEventListener('click', async () => {
            saveDraftButton.disabled = true;
            saveDraftButton.textContent = 'Saving...';

            const formData = new FormData(stepFormContainer);
            formData.append('last_step', currentStep);
            formData.append('save_action', 'draft');

            try {
                const response = await fetch("{{ route('form.submit') }}", {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });

                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    showDraftNotification('Draft saved successfully!');
                } else {
                    showDraftNotification(result.message || 'Failed to save draft.', true);
                }
            } catch (error) {
                showDraftNotification('An error occurred while saving. Please try again.', true);
            } finally {
                saveDraftButton.disabled = false;
                saveDraftButton.textContent = 'Save as Draft';
            }
        });
    }


    if (audioButton) audioButton.addEventListener('click', toggleAudioFeature);
    stepperPrevBtn?.addEventListener('click', () => stepper.scrollBy({ left: -250, behavior: 'smooth' }));
    stepperNextBtn?.addEventListener('click', () => stepper.scrollBy({ left: 250, behavior: 'smooth' }));
    stepper?.addEventListener('scroll', updateStepperControls);
    window.addEventListener('resize', updateStepperControls);

    // FIX: ADDED CLICK LISTENER FOR RADIO BUTTON AUDIO
    stepFormContainer.addEventListener('click', (event) => {
        if (!isAudioEnabled) return;

        // Specifically target clicks on the label for a radio button
        const radioLabel = event.target.closest('.form-builder-radio-checkbox');
        if (radioLabel) {
            // Cancel any speech that might be queued (e.g., from a focus event)
            window.speechSynthesis.cancel();

            // Get the text for the specific option clicked (e.g., "Yes", "No")
            const optionTextElement = radioLabel.querySelector('.form-builder-radio-label-text');
            const optionText = optionTextElement ? optionTextElement.textContent.trim() : '';

            // Find the main question for the entire radio group
            const groupHead = radioLabel.closest('.form-builder-radio-input-heads');
            const mainQuestionElement = groupHead ? groupHead.querySelector('.radio-input-head-text') : null;
            let mainQuestionText = '';

            if (mainQuestionElement) {
                // Clone the element to safely remove the asterisk for reading
                const clone = mainQuestionElement.cloneNode(true);
                clone.querySelector('.required-asterisk')?.remove();
                mainQuestionText = clone.textContent.trim();
            }

            // Combine the question and the selected option for a full context announcement
            const textToSpeak = `${mainQuestionText}. ${optionText}.`.trim();

            if (textToSpeak) {
                speakText(textToSpeak);
            }
        }
    }, true);
    
    stepFormContainer.addEventListener('focus', (event) => {
        if (!isAudioEnabled) return;
        const el = event.target; let textToSpeak = '';
        if (el.hasAttribute('aria-describedby')) {
            el.getAttribute('aria-describedby').split(' ').forEach(id => {
                const descEl = document.getElementById(id.trim());
                if (descEl) textToSpeak += descEl.textContent.trim() + ' ';
            });
            textToSpeak = textToSpeak.trim();
        } else {
            const container = el.closest('.form-builder-input, .form-builder-textarea-input, .form-builder-radio-group, .form-builder-radio-checkbox, .form-builder-select, .add-time-cta');
            if (container) {
                let labelText = ''; const label = container.querySelector('label, .radio-input-head-text, .calender-description, span');
                if (label) {
                    const labelClone = label.cloneNode(true);
                    labelClone.querySelector('.required-asterisk')?.remove();
                    labelText = labelClone.textContent.trim();
                }
                let placeholderText = el.getAttribute('placeholder') ? `Example: ${el.getAttribute('placeholder')}` : '';
                textToSpeak = `${labelText} ${placeholderText}`.trim();
            }
        }
        if (textToSpeak) speakText(textToSpeak);
    }, true);
    stepFormContainer.addEventListener('input', (event) => { if (event.target.classList.contains('is-invalid') && event.target.value.trim() !== '') event.target.classList.remove('is-invalid'); });
    
    // --- **IMPROVED** Event listener for immediate feedback ---
    stepFormContainer.addEventListener('change', (event) => {
        const field = event.target;
        if (field.matches('select.is-invalid') && field.value !== '') {
            field.classList.remove('is-invalid');
        }
        if (field.matches('input[type="radio"]')) {
            // When a radio is selected, remove the invalid class from its container
            const radioContainer = field.closest('.form-builder-radio-input-heads');
            if (radioContainer && radioContainer.classList.contains('is-invalid')) {
                radioContainer.classList.remove('is-invalid');
            }
        }
    });

    function initializeFormFeatures() {
        translator.init();
        populateFormFromDraft(draftData);
        addRequiredAsterisks();
        updateStepperControls();
        updateButtonVisibility();
        renderCalendar();
    }

});
</script>
@push('scripts')
    <script>
        $('.submit-success').hide();
        $(document).ready(function () {
            console.log('ready');
            // Hide submit-success before any submission
            $('#step-form-container').show();

            // ajax form
            $('#step-form-container').submit(function (e) {
                e.preventDefault();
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

            $('#comment-form').submit(function (e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');
                var method = 'POST';
                var data = form.serialize();

                $.ajax({
                    url: url,
                    type: method,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            var comment = response.comment;
                            var newCommentHtml = `
                                <div class="comment-item">
                                    <div class="comment-header">
                                        <span class="comment-author">${comment.user_name}</span>
                                        <span class="comment-timestamp">Just now</span>
                                    </div>
                                    <div class="comment-body">
                                        <p>${comment.comment}</p>
                                    </div>
                                </div>
                            `;
                            $('#comment-list-container').prepend(newCommentHtml);
                            $('#comment-textarea').val('');
                            $('#no-comments-message').hide();
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'An unexpected error occurred';
                        
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                errorMessage = Object.values(xhr.responseJSON.errors)
                                    .flat()
                                    .join('<br>');
                            } else if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                        }

                        Swal.fire({
                            title: 'Error',
                            html: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'Ok',
                            confirmButtonColor: '#4C69FF'
                        });
                    }
                });

                // Helper function to escape HTML and prevent XSS
                function escapeHtml(unsafe) {
                    return unsafe
                        .replace(/&/g, "&amp;")
                        .replace(/</g, "&lt;")
                        .replace(/>/g, "&gt;")
                        .replace(/"/g, "&quot;")
                        .replace(/'/g, "&#039;");
                }
            });
        });
    </script>
@endpush


@include('themes.layouts.footer')