<section class="section">
    <div class="container">
        <form id="step-form-container" class="form-builder-section" action="#" method="post">
            @csrf
            <div class="form-head">
                <h2 class="title">Form Builder Form</h2>
                <p class="form-id">[ IMM 1294 ]</p>
            </div>

            <div class="stepper-container">
                <div class="stepper" id="stepper">
                    <div class="step active">
                        <div class="count">1</div>
                        <div class="label">Personal Information </div>
                    </div>
                    <div class="step">
                        <div class="count">2</div>
                        <div class="label">Contact Information</div>
                    </div>
                    <div class="step">
                        <div class="count">3</div>
                        <div class="label">Details of Study in Canada</div>
                    </div>
                    <div class="step">
                        <div class="count">4</div>
                        <div class="label">Education</div>
                    </div>
                    <div class="step">
                        <div class="count">5</div>
                        <div class="label">Employment</div>
                    </div>
                    <div class="step">
                        <div class="count">6</div>
                        <div class="label">Background Information</div>
                    </div>
                    <div class="step">
                        <div class="count">7</div>
                        <div class="label">Signature</div>
                    </div>

                </div>
            </div>


            <div class="accessibility-cta">
                <button class="enable-audio">
                    <span>Enable Audio</span>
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
                    <button class="language-button" id="language-switch-btn">
                        English <span class="arrow">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2661_1586)">
                                    <path d="M15.5 8L10 13L4.5 8" stroke="#1F2937" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2661_1586">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>

                        </span>
                    </button>
                    <ul class="language-menu" id="languageMenu">
                        <li>English</li>
                        <li>বাংলা</li>
                        <li>Español</li>
                        <li>Français</li>
                    </ul>
                </div>
            </div>


            <div class="form-wrapper">
                <!-- FORM 1  -->
                <div class="step-form active">
                    <div class="form-builder-form-title">
                        Personal Information
                    </div>

                    <div class="form-builder-group grid-cols-2">
                        <div class="form-builder-input col-span-6">
                            <div class="input-label">
                                <label for="first-name">First Name</label>
                                <div class="tooltip">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_2651_28791)">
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
                                            <clipPath id="clip0_2651_28791">
                                                <rect width="16" height="16" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>

                                    <div class="tooltip-content">
                                        <p>Union Cycliste Internationale, the world governing body of cycling. It also
                                            commonly stands
                                            for Unique Client Identifier, which is an identification number used by the
                                            Canadian
                                            immigration and citizenship agency.</p>
                                    </div>
                                    <span class="indicator-icon"></span>
                                </div>
                            </div>
                            <input class="input-field" autocomplete="off" type="text" name="first_name" required>
                        </div>
                        <div class="form-builder-input col-span-6">
                            <div class="input-label">
                                <label for="first-name">First Name</label>
                            </div>
                            <select class="form-builder-select" name="marital_status" required>
                                <option value="">Select a status</option>
                                <option value="single">Single</option>
                                <option value="married">Married</option>
                                <option value="divorced">Divorced</option>
                                <option value="widowed">Widowed</option>
                            </select>
                        </div>


                    </div>
                    <div class="form-builder-radio-group">

                        <div class="form-builder-radio-input-heads">
                            <span class="radio-input-head-text">
                                02. Have you ever used any other name (e.g. Nickname, maiden name, alias, etc.)?
                            </span>
                            <div class="radio-inputs">
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">No</span>
                                        <input type="checkbox" required name="disagree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">Yes</span>
                                        <input type="checkbox" required name="agree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-builder-group">
                            <div class="form-builder-input col-span-6">
                                <input class="input-field"
                                    placeholder="*Family name (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input col-span-6">

                                <input class="input-field"
                                    placeholder="Given name(s) (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                        </div>
                        <div class="form-builder-group grid-cols-4">
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="*Family name (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="*Family name (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input col-span-2">
                                <input class="input-field"
                                    placeholder="*Family name (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>

                        </div>

                    </div>


                    <div class="form-builder-radio-group">

                        <div class="form-builder-radio-input-heads">
                            <span class="radio-input-head-text">
                                02. Have you ever used any other name (e.g. Nickname, maiden name, alias, etc.)?
                            </span>
                            <div class="radio-inputs">
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">No</span>
                                        <input type="checkbox" required name="disagree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">Yes</span>
                                        <input type="checkbox" required name="agree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-builder-group grid-cols-5">
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="*Family name (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="Given name(s) (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="Given name(s) (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="Given name(s) (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>
                            <div class="form-builder-input">
                                <input class="input-field"
                                    placeholder="Given name(s) (as shown on your passport or travel document)"
                                    autocomplete="off" type="text" name="first_name" required>
                            </div>

                        </div>

                    </div>

                    <div class="form-builder-group">
                        <div class="form-builder-input col-span-12">
                            <div class="input-label">
                                <label for="first-name">Date of Birth</label>
                            </div>
                            <input class="input-field" type="text" placeholder="Select birth date" autocomplete="off"
                                name="date">
                            <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none"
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
                            </svg>
                        </div>


                    </div>
                </div>

                <!-- FORM 2 -->
                <div class="step-form">

                </div>

                <!-- FORM 3 -->
                <div class="step-form">

                </div>

                <!-- FORM 4 -->
                <div class="step-form">

                </div>

                <!-- FORM 5 -->
                <div class="step-form">

                </div>

                <!-- FORM 6 -->
                <div class="step-form">

                </div>

                <!-- FORM 7 -->
                <div class="step-form">

                </div>
                <div class="form-cta">
                    <button type="button" id="prev-button" class="nav-link">Previous</button>
                    <button type="button" id="next-button" class="btn-primary">Continue</button>
                    <button type="submit" id="submit" class="btn-primary">Submit</button>
                </div>
            </div>
        </form>
        <div class="submit-success" style="display: none">
            <svg width="290" height="221" viewBox="0 0 290 221" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M39.7457 118.191C43.8218 122.267 47.8979 126.343 51.9741 130.419C56.5495 134.995 61.125 139.57 65.7006 144.146C68.9606 147.406 72.2206 150.666 75.4806 153.926C76.7473 155.192 78.0143 156.459 79.2815 157.727C83.4962 161.941 87.7109 166.156 91.9256 170.371C93.807 172.252 95.6884 174.133 97.5698 176.015C98.3482 176.793 99.3791 178.252 100.571 178.307C101.684 178.359 102.812 178.307 103.926 178.307H144.385C144.587 178.307 144.786 178.266 144.972 178.188C144.989 178.182 145.004 178.175 145.021 178.168C145.068 178.147 145.113 178.124 145.157 178.098C145.29 178.03 145.413 177.942 145.52 177.838C149.033 174.325 152.546 170.812 156.059 167.299C159.918 163.44 163.776 159.582 167.635 155.723L170.847 152.511L180.072 143.286C184.537 138.821 189.002 134.356 193.467 129.891L209.034 114.324L224.903 98.4552L239.209 84.1493C242.79 80.5677 246.372 76.9865 249.953 73.4054C251.699 71.6598 253.473 69.9383 255.192 68.1666C255.268 68.088 255.347 68.0115 255.424 67.9339C255.571 67.7959 255.687 67.6295 255.767 67.445C255.847 67.2604 255.889 67.0616 255.89 66.8605C255.891 66.8391 255.891 66.8179 255.892 66.7965C255.891 66.7774 255.892 66.7586 255.89 66.7398C255.889 66.5383 255.848 66.3389 255.768 66.154C255.688 65.969 255.571 65.8023 255.424 65.664C252.919 63.1591 250.414 60.654 247.909 58.1487C243.938 54.1773 239.967 50.2059 235.995 46.2344C235.076 45.3154 234.157 44.3962 233.238 43.4769C233.088 43.3422 232.919 43.2305 232.737 43.1454C232.721 43.1391 232.707 43.1323 232.692 43.1266C232.505 43.0479 232.305 43.0071 232.103 43.0066H189.107C188.823 43.0066 188.535 42.9918 188.251 43.0066C187.746 43.0389 187.275 43.2693 186.939 43.6475C186.354 44.2128 185.787 44.7987 185.212 45.3737C182.536 48.0505 179.859 50.7271 177.182 53.4037C173.107 57.4797 169.031 61.5555 164.955 65.6312C160.274 70.3122 155.593 74.9931 150.912 79.6739C146.429 84.1575 141.945 88.6412 137.461 93.125L126.898 103.688C125.418 105.168 123.937 106.649 122.457 108.129C121.206 106.879 119.955 105.628 118.704 104.377L108.056 93.729C106.326 91.9983 104.648 90.1809 102.849 88.5211C102.823 88.4978 102.8 88.4722 102.775 88.4479C102.626 88.3134 102.457 88.2017 102.275 88.1164C102.26 88.1102 102.245 88.1031 102.23 88.0974C102.043 88.0188 101.843 87.978 101.641 87.9774H58.4891C58.1661 87.9257 57.836 87.9408 57.5191 88.0218C57.2022 88.1027 56.9053 88.2478 56.6467 88.4481C55.533 89.445 54.5167 90.5781 53.4598 91.6349C51.1393 93.9557 48.8187 96.2763 46.4981 98.5967L34.6668 110.428L34.4601 110.635C34.165 110.939 34 111.346 34 111.77C34 112.194 34.165 112.601 34.4601 112.905L39.7457 118.191ZM88.103 105.39L88.1106 105.382C92.0812 101.412 96.0516 97.4411 100.022 93.4708L101.64 91.8528L104.77 94.9828C108.163 98.3761 111.556 101.769 114.949 105.162L121.321 111.534C123.798 114.01 126.275 116.487 128.751 118.964L137.97 128.182C139.7 129.913 141.378 131.73 143.177 133.39C143.203 133.413 143.226 133.439 143.251 133.463C143.389 133.61 143.555 133.726 143.739 133.806C143.924 133.886 144.123 133.928 144.324 133.928C144.346 133.93 144.367 133.929 144.389 133.93C144.407 133.929 144.426 133.93 144.445 133.929C144.646 133.928 144.845 133.887 145.03 133.807C145.215 133.727 145.382 133.61 145.521 133.463C146.303 132.68 147.086 131.898 147.869 131.115L154.251 124.733L154.259 124.725C157.404 121.58 160.549 118.435 163.694 115.289L163.71 115.273C167.545 111.439 171.38 107.604 175.215 103.768L175.24 103.744C179.433 99.5504 183.626 95.3571 187.82 91.1638L187.835 91.1484L200.512 78.4714C204.472 74.5114 208.433 70.551 212.393 66.5903C214.069 64.9145 215.745 63.2387 217.421 61.5629C219.096 59.8871 220.773 58.2108 222.449 56.5342C224.853 54.1301 227.258 51.7259 229.662 49.3216C230.468 48.5149 231.323 47.7296 232.132 46.9109C234.249 49.0277 236.366 51.1445 238.482 53.2615C242.454 57.2327 246.425 61.2041 250.397 65.1757L252.02 66.7985C251.188 67.6295 250.357 68.4606 249.526 69.2919L239.932 78.8859L226.366 92.4517L210.655 108.163C205.364 113.455 200.072 118.747 194.78 124.038L180.727 138.091L170.349 148.47C168.751 150.068 167.153 151.667 165.554 153.265C162.912 155.907 160.27 158.549 157.629 161.191L144.386 174.433L141.128 171.175L132.08 162.127L131.996 162.043L122.68 152.727C118.491 148.538 114.302 144.348 110.112 140.159L103.891 133.938C102.838 132.885 101.785 131.832 100.733 130.779C97.6978 127.745 94.6632 124.71 91.6286 121.675C89.2308 119.278 86.8329 116.88 84.4348 114.482C83.5377 113.585 82.6655 112.635 81.7535 111.74C83.87 109.623 85.9865 107.507 88.103 105.39Z"
                    fill="#283AFF" />
                <path
                    d="M30.4287 52.7284C30.2697 52.7284 30.1172 52.6652 30.0048 52.5527C29.8923 52.4403 29.8291 52.2878 29.8291 52.1288C29.8291 43.5477 27.8564 41.5751 19.2754 41.5751C19.1164 41.5751 18.9639 41.5119 18.8514 41.3995C18.739 41.287 18.6758 41.1345 18.6758 40.9755C18.6758 40.8164 18.739 40.6639 18.8514 40.5515C18.9639 40.439 19.1164 40.3759 19.2754 40.3759C27.8564 40.3759 29.8291 38.4032 29.8291 29.8221C29.8291 29.6631 29.8923 29.5106 30.0047 29.3982C30.1172 29.2857 30.2697 29.2225 30.4287 29.2225C30.5877 29.2225 30.7403 29.2857 30.8527 29.3982C30.9651 29.5106 31.0283 29.6631 31.0283 29.8221C31.0283 38.4032 33.001 40.3759 41.582 40.3759C41.7411 40.3759 41.8936 40.439 42.006 40.5515C42.1185 40.6639 42.1816 40.8164 42.1816 40.9755C42.1816 41.1345 42.1185 41.287 42.006 41.3995C41.8936 41.5119 41.7411 41.5751 41.582 41.5751C33.001 41.5751 31.0283 43.5477 31.0283 52.1288C31.0283 52.2878 30.9651 52.4403 30.8527 52.5527C30.7402 52.6652 30.5877 52.7284 30.4287 52.7284ZM25.2402 40.9755C26.5177 41.2381 27.6901 41.8697 28.6123 42.7919C29.5345 43.7141 30.166 44.8865 30.4287 46.1639C30.6914 44.8865 31.3229 43.7141 32.2451 42.7919C33.1673 41.8697 34.3397 41.2381 35.6172 40.9755C34.3397 40.7128 33.1673 40.0813 32.2451 39.1591C31.3229 38.2369 30.6914 37.0645 30.4287 35.787C30.166 37.0645 29.5345 38.2369 28.6123 39.1591C27.6901 40.0813 26.5177 40.7128 25.2402 40.9755Z"
                    fill="#97BAFF" />
                <path
                    d="M42.0742 36.12C41.9152 36.12 41.7627 36.0568 41.6503 35.9443C41.5378 35.8319 41.4746 35.6794 41.4746 35.5204C41.4746 31.1571 40.5918 30.2743 36.2285 30.2743C36.0695 30.2743 35.917 30.2111 35.8045 30.0987C35.6921 29.9862 35.6289 29.8337 35.6289 29.6747C35.6289 29.5157 35.6921 29.3631 35.8045 29.2507C35.917 29.1382 36.0695 29.0751 36.2285 29.0751C40.5918 29.0751 41.4746 28.1923 41.4746 23.829C41.4746 23.67 41.5378 23.5174 41.6502 23.405C41.7627 23.2925 41.9152 23.2294 42.0742 23.2294C42.2332 23.2294 42.3858 23.2925 42.4982 23.405C42.6107 23.5174 42.6738 23.67 42.6738 23.829C42.6738 28.1923 43.5566 29.0751 47.9199 29.0751C48.0789 29.0751 48.2315 29.1382 48.3439 29.2507C48.4564 29.3631 48.5195 29.5157 48.5195 29.6747C48.5195 29.8337 48.4564 29.9862 48.3439 30.0987C48.2315 30.2111 48.0789 30.2743 47.9199 30.2743C43.5566 30.2743 42.6738 31.1571 42.6738 35.5204C42.6738 35.6794 42.6106 35.8319 42.4982 35.9443C42.3857 36.0568 42.2332 36.12 42.0742 36.12ZM40.2148 29.6747C41.0536 30.028 41.7209 30.6953 42.0742 31.5341C42.4276 30.6953 43.0949 30.028 43.9336 29.6747C43.0949 29.3213 42.4276 28.654 42.0742 27.8153C41.7209 28.654 41.0535 29.3213 40.2148 29.6747Z"
                    fill="#97BAFF" />
                <path
                    d="M236.429 176.728C236.27 176.728 236.117 176.665 236.005 176.553C235.892 176.44 235.829 176.288 235.829 176.129C235.829 167.548 233.856 165.575 225.275 165.575C225.116 165.575 224.964 165.512 224.851 165.399C224.739 165.287 224.676 165.134 224.676 164.975C224.676 164.816 224.739 164.664 224.851 164.551C224.964 164.439 225.116 164.376 225.275 164.376C233.856 164.376 235.829 162.403 235.829 153.822C235.829 153.663 235.892 153.511 236.005 153.398C236.117 153.286 236.27 153.223 236.429 153.223C236.588 153.223 236.74 153.286 236.853 153.398C236.965 153.511 237.028 153.663 237.028 153.822C237.028 162.403 239.001 164.376 247.582 164.376C247.741 164.376 247.894 164.439 248.006 164.551C248.118 164.664 248.182 164.816 248.182 164.975C248.182 165.134 248.118 165.287 248.006 165.399C247.894 165.512 247.741 165.575 247.582 165.575C239.001 165.575 237.028 167.548 237.028 176.129C237.028 176.288 236.965 176.44 236.853 176.553C236.74 176.665 236.588 176.728 236.429 176.728ZM231.24 164.975C232.518 165.238 233.69 165.87 234.612 166.792C235.534 167.714 236.166 168.886 236.429 170.164C236.691 168.886 237.323 167.714 238.245 166.792C239.167 165.87 240.34 165.238 241.617 164.975C240.34 164.713 239.167 164.081 238.245 163.159C237.323 162.237 236.691 161.064 236.429 159.787C236.166 161.064 235.535 162.237 234.612 163.159C233.69 164.081 232.518 164.713 231.24 164.975Z"
                    fill="#97BAFF" />
                <path
                    d="M248.074 160.12C247.915 160.12 247.763 160.057 247.65 159.944C247.538 159.832 247.475 159.679 247.475 159.52C247.475 155.157 246.592 154.274 242.229 154.274C242.069 154.274 241.917 154.211 241.805 154.099C241.692 153.986 241.629 153.834 241.629 153.675C241.629 153.516 241.692 153.363 241.805 153.251C241.917 153.138 242.069 153.075 242.229 153.075C246.592 153.075 247.475 152.192 247.475 147.829C247.475 147.67 247.538 147.517 247.65 147.405C247.763 147.293 247.915 147.229 248.074 147.229C248.233 147.229 248.386 147.293 248.498 147.405C248.611 147.517 248.674 147.67 248.674 147.829C248.674 152.192 249.557 153.075 253.92 153.075C254.079 153.075 254.231 153.138 254.344 153.251C254.456 153.363 254.52 153.516 254.52 153.675C254.52 153.834 254.456 153.986 254.344 154.099C254.231 154.211 254.079 154.274 253.92 154.274C249.557 154.274 248.674 155.157 248.674 159.52C248.674 159.679 248.611 159.832 248.498 159.944C248.386 160.057 248.233 160.12 248.074 160.12ZM246.215 153.675C247.054 154.028 247.721 154.695 248.074 155.534C248.428 154.695 249.095 154.028 249.934 153.675C249.095 153.321 248.428 152.654 248.074 151.815C247.721 152.654 247.054 153.321 246.215 153.675Z"
                    fill="#97BAFF" />
            </svg>
            <div class="success-content">
                <p class="title">Thank you! Your form has been submitted successfully.</p>
                <p class="description">Our experts will review your submission and get back to you within 24 hours to schedule the meeting.
                </p>
            </div>
        </div>
    </div>
</section>


<form class="form-builder-form" style="display: none;">


    <div class="stepper-container">
        <div class="stepper" id="stepper">
            <div class="step active">
                <div class="count">1</div>
                <div class="label">Personal Information </div>
            </div>
            <div class="step">
                <div class="count">2</div>
                <div class="label">Contact Information</div>
            </div>
            <div class="step">
                <div class="count">3</div>
                <div class="label">Details of Study in Canada</div>
            </div>
            <div class="step">
                <div class="count">4</div>
                <div class="label">Education</div>
            </div>
            <div class="step">
                <div class="count">5</div>
                <div class="label">Employment</div>
            </div>
            <div class="step">
                <div class="count">6</div>
                <div class="label">Background Information</div>
            </div>
            <div class="step">
                <div class="count">7</div>
                <div class="label">Signature</div>
            </div>

        </div>

    </div>


    <div class="form-cta">
        <button type="button" id="prev-button" class="nav-link">Previous</button>
        <button type="button" id="next-button" class="btn-primary">Continue</button>
        <button type="submit" id="submit" class="btn-primary">Submit</button>
    </div>

    <div class="form-builder-group">
        <div class="form-builder-input col-span-6">
            <div class="input-label">
                <label for="first-name">First Name</label>
                <div class="tooltip">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2651_28791)">
                            <path
                                d="M8 14C11.3137 14 14 11.3137 14 8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8C2 11.3137 4.68629 14 8 14Z"
                                stroke="#1F2937" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7.5 7.5H8V11H8.5" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M7.875 5.875C8.22018 5.875 8.5 5.59518 8.5 5.25C8.5 4.90482 8.22018 4.625 7.875 4.625C7.52982 4.625 7.25 4.90482 7.25 5.25C7.25 5.59518 7.52982 5.875 7.875 5.875Z"
                                fill="#1F2937" />
                        </g>
                        <defs>
                            <clipPath id="clip0_2651_28791">
                                <rect width="16" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>

                    <div class="tooltip-content">
                        <p>Union Cycliste Internationale, the world governing body of cycling. It also commonly stands
                            for Unique Client Identifier, which is an identification number used by the Canadian
                            immigration and citizenship agency.</p>
                    </div>
                    <span class="indicator-icon"></span>
                </div>
            </div>
            <input class="input-field" autocomplete="off" type="text" name="first_name" required>
        </div>
        <div class="form-builder-input col-span-6">
            <div class="input-label">
                <label for="first-name">First Name</label>
            </div>
            <select class="form-builder-select" name="marital_status" required>
                <option value="">Select a status</option>
                <option value="single">Single</option>
                <option value="married">Married</option>
                <option value="divorced">Divorced</option>
                <option value="widowed">Widowed</option>
            </select>
        </div>


    </div>

    <div class="form-builder-group">
        <div class="form-builder-input col-span-6">
            <div class="input-label">
                <label for="first-name">01. Full Name</label>
            </div>
            <input class="input-field" placeholder="*Family name (as shown on your passport or travel document)"
                autocomplete="off" type="text" name="first_name" required>
        </div>
        <div class="form-builder-input col-span-6">

            <input class="input-field" placeholder="Given name(s) (as shown on your passport or travel document)"
                autocomplete="off" type="text" name="first_name" required>
        </div>

    </div>

    <div class="form-builder-radio-group">

        <div class="form-builder-radio-input-heads">
            <span class="radio-input-head-text">
                02. Have you ever used any other name (e.g. Nickname, maiden name, alias, etc.)?
            </span>
            <div class="radio-inputs">
                <div class="form-builder-radio-input">
                    <label class="form-builder-radio-checkbox">
                        <span class="form-builder-radio-label-text">No</span>
                        <input type="checkbox" required name="disagree" class="single-check" />
                        <span class="checkmark"></span>
                    </label>
                </div>
                <div class="form-builder-radio-input">
                    <label class="form-builder-radio-checkbox">
                        <span class="form-builder-radio-label-text">Yes</span>
                        <input type="checkbox" required name="agree" class="single-check" />
                        <span class="checkmark"></span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-builder-group">
            <div class="form-builder-input col-span-6">
                <input class="input-field" placeholder="*Family name (as shown on your passport or travel document)"
                    autocomplete="off" type="text" name="first_name" required>
            </div>
            <div class="form-builder-input col-span-6">

                <input class="input-field" placeholder="Given name(s) (as shown on your passport or travel document)"
                    autocomplete="off" type="text" name="first_name" required>
            </div>
        </div>

    </div>


    <div class="form-builder-group">
        <div class="form-builder-input col-span-12">
            <div class="input-label">
                <label for="first-name">Date of Birth</label>
            </div>
            <input class="input-field" type="text" placeholder="Select birth date" autocomplete="off" name="date">
            <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_1433_23590)">
                    <path
                        d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_1433_23590">
                        <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                    </clipPath>
                </defs>
            </svg>
        </div>


    </div>

    <!-- PHONE NUMBER INPUT  -->
    <div class="form-builder-input">
        <div class="input-label">
            <label for="contact-number">Contact Number</label>
        </div>
        <div class="phone-input-container">
            <div class="flag-dropdown" id="flag-dropdown">
                <div id="selected-flag" class="flag" style="background-image: url('https://flagcdn.com/w40/bd.png');">
                </div>
                <div class="arrow">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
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
            <div id="selected-code" class="country-code">+880</div>
            <input autocomplete="pff" class="phone-input" name="phone-number" type="text"
                placeholder="Your phone number" />

            <div id="country-dropdown" class="country-dropdown-menu">
            </div>
        </div>
    </div>
    <!-- <div class="accessibility-cta">
        <button class="enable-audio">
            <span>Enable Audio</span>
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
            <button class="language-button" id="language-switch-btn">
                English <span class="arrow">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2661_1586)">
                            <path d="M15.5 8L10 13L4.5 8" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_2661_1586">
                                <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>

                </span>
            </button>
            <ul class="language-menu" id="languageMenu">
                <li>English</li>
                <li>বাংলা</li>
                <li>Español</li>
                <li>Français</li>
            </ul>
        </div>



    </div> -->
</form>

<div class="time-slot-modal">
    <h2 class="calender-title">Select Preferred Time Slot</h2>
    <p class="calender-description">Choose your preferred date and time for the meeting with your RCIC consultant.</p>
    <div class="selector-container">
        <div class="date-selector" id="date-selector"></div>
        <div class="time-selector" id="time-selector"></div>
    </div>
    <button class="save-btn" id="save-btn">Save time slot</button>
</div>

<br>
<br>
<br>


<div class="server-apply-form-start-screen">
    <p class="screen-title">Thank You for Choosing Student Visa Application Assistance!</p>
    <p class="screen-description">To successfully apply for a Canadian Student Visa, you’ll need to complete the
        following official government forms. These forms are mandatory and must be completed accurately to proceed with
        your application.</p>
    <ul class="screen-lists">
        <li>
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M33.3327 36.6654H6.66602V3.33203H26.666V9.9987H33.3327V36.6654ZM9.99935 33.332H29.9993V13.332H23.3327V6.66536H9.99935V33.332Z"
                    fill="#242424" />
                <path d="M26.6673 18.332H13.334V21.6654H26.6673V18.332Z" fill="#242424" />
                <path d="M26.6673 25H13.334V28.3333H26.6673V25Z" fill="#242424" />
            </svg>
            <span>IMM 1294 – Application for Study Permit Made Outside of Canada</span>
        </li>
    </ul>

    <button class="screen-cta">Continue & Next</button>
</div>


<br>
<br>
<br>
<section class="section">
    <div class="container">
        <form id="step-form-container" class="form-builder-section" action="#" method="post">
            @csrf
            <div class="form-head">
                <h2 class="title">Form Builder Form</h2>
                <p class="form-id">[ IMM 1294 ]</p>
            </div>

            <div class="stepper-container">
                <div class="stepper" id="stepper">
                    <div class="step active">
                        <div class="count">1</div>
                        <div class="label">Personal Information </div>
                    </div>
                    <div class="step">
                        <div class="count">2</div>
                        <div class="label">Contact Information</div>
                    </div>
                    <div class="step">
                        <div class="count">3</div>
                        <div class="label">Details of Study in Canada</div>
                    </div>
                    <div class="step">
                        <div class="count">4</div>
                        <div class="label">Education</div>
                    </div>
                    <div class="step">
                        <div class="count">5</div>
                        <div class="label">Employment</div>
                    </div>
                    <div class="step">
                        <div class="count">6</div>
                        <div class="label">Background Information</div>
                    </div>
                    <div class="step">
                        <div class="count">7</div>
                        <div class="label">Signature</div>
                    </div>

                </div>
            </div>


            <div class="accessibility-cta">
                <button class="enable-audio">
                    <span>Enable Audio</span>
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
                    <button class="language-button" id="language-switch-btn">
                        English <span class="arrow">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2661_1586)">
                                    <path d="M15.5 8L10 13L4.5 8" stroke="#1F2937" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2661_1586">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>

                        </span>
                    </button>
                    <ul class="language-menu" id="languageMenu">
                        <li>English</li>
                        <li>বাংলা</li>
                        <li>Español</li>
                        <li>Français</li>
                    </ul>
                </div>
            </div>


            <div class="form-wrapper">
                <!-- FORM 1  -->
                <div class="step-form active">
                    <div class="form-builder-form-title">
                        Signature
                    </div>

                    <p class="form-text">Citizenship and Immigration Canada (CIC), or an organization at CIC’s request,
                        may want to contact you in the future to ask you about any services you received from CIC prior
                        to the application process (such as participation in an information forum), during the
                        application process (including the application process itself as well as orientation or
                        accreditation services), and services received after arriving in Canada (including settlement,
                        integration, and citizenship). CIC will use this information, along with the information
                        provided by other individuals, for research, performance measurement, or evaluation purposes.
                        CIC will not use this information to make any decisions about you personally.</p>
                    <div class="form-builder-radio-group">
                        <div class="form-builder-radio-input-heads">
                            <span class="radio-input-head-text">
                                02. Have you ever used any other name (e.g. Nickname, maiden name, alias, etc.)?
                            </span>
                            <div class="radio-inputs">
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">No</span>
                                        <input type="checkbox" required name="disagree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="form-builder-radio-input">
                                    <label class="form-builder-radio-checkbox">
                                        <span class="form-builder-radio-label-text">Yes</span>
                                        <input type="checkbox" required name="agree" class="single-check" />
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="form-text">I understand that CIC is collecting this personal information to assess whether
                        I should be granted a study permit and will use this information to verify my eligibility for a
                        study permit as well as my compliance with the conditions of my study permit. CIC may disclose
                        my personal information to CBSA to enforce the requirements of the Immigration and Refugee
                        Protection Act .</p>
                    <p class="form-text">I also understand that CIC may disclose my personal information to my
                        designated learning institution to inquire whether I am in compliance with the conditions of my
                        study permit. I consent to the disclosure of my personal information by my designated learning
                        institution to CIC for the purpose of determining whether I am in compliance with these
                        conditions. Failure to provide such consent will result in a refusal to grant a study permit.
                    </p>
                    <p class="form-text">I declare that I have answered all questions in this application fully and
                        truthfully.</p>

                    <div class="form-builder-group grid-cols-5">
                        <div class="form-builder-textarea-input col-span-3">
                            <div class="input-label">
                                <label for="first-name">Signature of Applicant or Parent/Legal Guardian’s for a person
                                    under 18 years of age.</label>
                            </div>
                            <textarea class="input-field" autocomplete="off" name="first_name" required></textarea>
                        </div>
                        <div class="form-builder-textarea-input col-span-2">
                            <div class="input-label">
                                <label for="first-name">Date: YYYY-MM-DD</label>
                            </div>
                            <textarea class="input-field" autocomplete="off" name="first_name" required></textarea>
                        </div>
                    </div>


                    <button class="add-time-cta">
                        Add Time Slot (0/3)
                    </button>

                    <div class="selected-time-slot">
                        <div class="slot">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2651_35216)">
                                    <path
                                        d="M16.25 3.125H3.75C3.40482 3.125 3.125 3.40482 3.125 3.75V16.25C3.125 16.5952 3.40482 16.875 3.75 16.875H16.25C16.5952 16.875 16.875 16.5952 16.875 16.25V3.75C16.875 3.40482 16.5952 3.125 16.25 3.125Z"
                                        stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M13.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3.125 6.875H16.875" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2651_35216">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                            <span>May 26, 2025</span>
                        </div>
                        <div class="slot">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2651_35216)">
                                    <path
                                        d="M16.25 3.125H3.75C3.40482 3.125 3.125 3.40482 3.125 3.75V16.25C3.125 16.5952 3.40482 16.875 3.75 16.875H16.25C16.5952 16.875 16.875 16.5952 16.875 16.25V3.75C16.875 3.40482 16.5952 3.125 16.25 3.125Z"
                                        stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M13.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3.125 6.875H16.875" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2651_35216">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                            <span>May 26, 2025</span>
                        </div>
                    </div>

                </div>



                <!-- FORM 3 -->
                <div class="step-form">

                </div>

                <!-- FORM 4 -->
                <div class="step-form">

                </div>

                <!-- FORM 5 -->
                <div class="step-form">

                </div>

                <!-- FORM 6 -->
                <div class="step-form">

                </div>

                <!-- FORM 7 -->
                <div class="step-form">

                </div>
                <div class="form-cta">
                    <button type="button" id="prev-button" class="nav-link">Previous</button>
                    <button type="button" id="next-button" class="btn-primary">Continue</button>
                    <button type="submit" id="submit" class="btn-primary">Submit</button>
                </div>
            </div>
        </form>
        <div class="submit-success" style="display: none">
            <svg width="290" height="221" viewBox="0 0 290 221" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M39.7457 118.191C43.8218 122.267 47.8979 126.343 51.9741 130.419C56.5495 134.995 61.125 139.57 65.7006 144.146C68.9606 147.406 72.2206 150.666 75.4806 153.926C76.7473 155.192 78.0143 156.459 79.2815 157.727C83.4962 161.941 87.7109 166.156 91.9256 170.371C93.807 172.252 95.6884 174.133 97.5698 176.015C98.3482 176.793 99.3791 178.252 100.571 178.307C101.684 178.359 102.812 178.307 103.926 178.307H144.385C144.587 178.307 144.786 178.266 144.972 178.188C144.989 178.182 145.004 178.175 145.021 178.168C145.068 178.147 145.113 178.124 145.157 178.098C145.29 178.03 145.413 177.942 145.52 177.838C149.033 174.325 152.546 170.812 156.059 167.299C159.918 163.44 163.776 159.582 167.635 155.723L170.847 152.511L180.072 143.286C184.537 138.821 189.002 134.356 193.467 129.891L209.034 114.324L224.903 98.4552L239.209 84.1493C242.79 80.5677 246.372 76.9865 249.953 73.4054C251.699 71.6598 253.473 69.9383 255.192 68.1666C255.268 68.088 255.347 68.0115 255.424 67.9339C255.571 67.7959 255.687 67.6295 255.767 67.445C255.847 67.2604 255.889 67.0616 255.89 66.8605C255.891 66.8391 255.891 66.8179 255.892 66.7965C255.891 66.7774 255.892 66.7586 255.89 66.7398C255.889 66.5383 255.848 66.3389 255.768 66.154C255.688 65.969 255.571 65.8023 255.424 65.664C252.919 63.1591 250.414 60.654 247.909 58.1487C243.938 54.1773 239.967 50.2059 235.995 46.2344C235.076 45.3154 234.157 44.3962 233.238 43.4769C233.088 43.3422 232.919 43.2305 232.737 43.1454C232.721 43.1391 232.707 43.1323 232.692 43.1266C232.505 43.0479 232.305 43.0071 232.103 43.0066H189.107C188.823 43.0066 188.535 42.9918 188.251 43.0066C187.746 43.0389 187.275 43.2693 186.939 43.6475C186.354 44.2128 185.787 44.7987 185.212 45.3737C182.536 48.0505 179.859 50.7271 177.182 53.4037C173.107 57.4797 169.031 61.5555 164.955 65.6312C160.274 70.3122 155.593 74.9931 150.912 79.6739C146.429 84.1575 141.945 88.6412 137.461 93.125L126.898 103.688C125.418 105.168 123.937 106.649 122.457 108.129C121.206 106.879 119.955 105.628 118.704 104.377L108.056 93.729C106.326 91.9983 104.648 90.1809 102.849 88.5211C102.823 88.4978 102.8 88.4722 102.775 88.4479C102.626 88.3134 102.457 88.2017 102.275 88.1164C102.26 88.1102 102.245 88.1031 102.23 88.0974C102.043 88.0188 101.843 87.978 101.641 87.9774H58.4891C58.1661 87.9257 57.836 87.9408 57.5191 88.0218C57.2022 88.1027 56.9053 88.2478 56.6467 88.4481C55.533 89.445 54.5167 90.5781 53.4598 91.6349C51.1393 93.9557 48.8187 96.2763 46.4981 98.5967L34.6668 110.428L34.4601 110.635C34.165 110.939 34 111.346 34 111.77C34 112.194 34.165 112.601 34.4601 112.905L39.7457 118.191ZM88.103 105.39L88.1106 105.382C92.0812 101.412 96.0516 97.4411 100.022 93.4708L101.64 91.8528L104.77 94.9828C108.163 98.3761 111.556 101.769 114.949 105.162L121.321 111.534C123.798 114.01 126.275 116.487 128.751 118.964L137.97 128.182C139.7 129.913 141.378 131.73 143.177 133.39C143.203 133.413 143.226 133.439 143.251 133.463C143.389 133.61 143.555 133.726 143.739 133.806C143.924 133.886 144.123 133.928 144.324 133.928C144.346 133.93 144.367 133.929 144.389 133.93C144.407 133.929 144.426 133.93 144.445 133.929C144.646 133.928 144.845 133.887 145.03 133.807C145.215 133.727 145.382 133.61 145.521 133.463C146.303 132.68 147.086 131.898 147.869 131.115L154.251 124.733L154.259 124.725C157.404 121.58 160.549 118.435 163.694 115.289L163.71 115.273C167.545 111.439 171.38 107.604 175.215 103.768L175.24 103.744C179.433 99.5504 183.626 95.3571 187.82 91.1638L187.835 91.1484L200.512 78.4714C204.472 74.5114 208.433 70.551 212.393 66.5903C214.069 64.9145 215.745 63.2387 217.421 61.5629C219.096 59.8871 220.773 58.2108 222.449 56.5342C224.853 54.1301 227.258 51.7259 229.662 49.3216C230.468 48.5149 231.323 47.7296 232.132 46.9109C234.249 49.0277 236.366 51.1445 238.482 53.2615C242.454 57.2327 246.425 61.2041 250.397 65.1757L252.02 66.7985C251.188 67.6295 250.357 68.4606 249.526 69.2919L239.932 78.8859L226.366 92.4517L210.655 108.163C205.364 113.455 200.072 118.747 194.78 124.038L180.727 138.091L170.349 148.47C168.751 150.068 167.153 151.667 165.554 153.265C162.912 155.907 160.27 158.549 157.629 161.191L144.386 174.433L141.128 171.175L132.08 162.127L131.996 162.043L122.68 152.727C118.491 148.538 114.302 144.348 110.112 140.159L103.891 133.938C102.838 132.885 101.785 131.832 100.733 130.779C97.6978 127.745 94.6632 124.71 91.6286 121.675C89.2308 119.278 86.8329 116.88 84.4348 114.482C83.5377 113.585 82.6655 112.635 81.7535 111.74C83.87 109.623 85.9865 107.507 88.103 105.39Z"
                    fill="#283AFF" />
                <path
                    d="M30.4287 52.7284C30.2697 52.7284 30.1172 52.6652 30.0048 52.5527C29.8923 52.4403 29.8291 52.2878 29.8291 52.1288C29.8291 43.5477 27.8564 41.5751 19.2754 41.5751C19.1164 41.5751 18.9639 41.5119 18.8514 41.3995C18.739 41.287 18.6758 41.1345 18.6758 40.9755C18.6758 40.8164 18.739 40.6639 18.8514 40.5515C18.9639 40.439 19.1164 40.3759 19.2754 40.3759C27.8564 40.3759 29.8291 38.4032 29.8291 29.8221C29.8291 29.6631 29.8923 29.5106 30.0047 29.3982C30.1172 29.2857 30.2697 29.2225 30.4287 29.2225C30.5877 29.2225 30.7403 29.2857 30.8527 29.3982C30.9651 29.5106 31.0283 29.6631 31.0283 29.8221C31.0283 38.4032 33.001 40.3759 41.582 40.3759C41.7411 40.3759 41.8936 40.439 42.006 40.5515C42.1185 40.6639 42.1816 40.8164 42.1816 40.9755C42.1816 41.1345 42.1185 41.287 42.006 41.3995C41.8936 41.5119 41.7411 41.5751 41.582 41.5751C33.001 41.5751 31.0283 43.5477 31.0283 52.1288C31.0283 52.2878 30.9651 52.4403 30.8527 52.5527C30.7402 52.6652 30.5877 52.7284 30.4287 52.7284ZM25.2402 40.9755C26.5177 41.2381 27.6901 41.8697 28.6123 42.7919C29.5345 43.7141 30.166 44.8865 30.4287 46.1639C30.6914 44.8865 31.3229 43.7141 32.2451 42.7919C33.1673 41.8697 34.3397 41.2381 35.6172 40.9755C34.3397 40.7128 33.1673 40.0813 32.2451 39.1591C31.3229 38.2369 30.6914 37.0645 30.4287 35.787C30.166 37.0645 29.5345 38.2369 28.6123 39.1591C27.6901 40.0813 26.5177 40.7128 25.2402 40.9755Z"
                    fill="#97BAFF" />
                <path
                    d="M42.0742 36.12C41.9152 36.12 41.7627 36.0568 41.6503 35.9443C41.5378 35.8319 41.4746 35.6794 41.4746 35.5204C41.4746 31.1571 40.5918 30.2743 36.2285 30.2743C36.0695 30.2743 35.917 30.2111 35.8045 30.0987C35.6921 29.9862 35.6289 29.8337 35.6289 29.6747C35.6289 29.5157 35.6921 29.3631 35.8045 29.2507C35.917 29.1382 36.0695 29.0751 36.2285 29.0751C40.5918 29.0751 41.4746 28.1923 41.4746 23.829C41.4746 23.67 41.5378 23.5174 41.6502 23.405C41.7627 23.2925 41.9152 23.2294 42.0742 23.2294C42.2332 23.2294 42.3858 23.2925 42.4982 23.405C42.6107 23.5174 42.6738 23.67 42.6738 23.829C42.6738 28.1923 43.5566 29.0751 47.9199 29.0751C48.0789 29.0751 48.2315 29.1382 48.3439 29.2507C48.4564 29.3631 48.5195 29.5157 48.5195 29.6747C48.5195 29.8337 48.4564 29.9862 48.3439 30.0987C48.2315 30.2111 48.0789 30.2743 47.9199 30.2743C43.5566 30.2743 42.6738 31.1571 42.6738 35.5204C42.6738 35.6794 42.6106 35.8319 42.4982 35.9443C42.3857 36.0568 42.2332 36.12 42.0742 36.12ZM40.2148 29.6747C41.0536 30.028 41.7209 30.6953 42.0742 31.5341C42.4276 30.6953 43.0949 30.028 43.9336 29.6747C43.0949 29.3213 42.4276 28.654 42.0742 27.8153C41.7209 28.654 41.0535 29.3213 40.2148 29.6747Z"
                    fill="#97BAFF" />
                <path
                    d="M236.429 176.728C236.27 176.728 236.117 176.665 236.005 176.553C235.892 176.44 235.829 176.288 235.829 176.129C235.829 167.548 233.856 165.575 225.275 165.575C225.116 165.575 224.964 165.512 224.851 165.399C224.739 165.287 224.676 165.134 224.676 164.975C224.676 164.816 224.739 164.664 224.851 164.551C224.964 164.439 225.116 164.376 225.275 164.376C233.856 164.376 235.829 162.403 235.829 153.822C235.829 153.663 235.892 153.511 236.005 153.398C236.117 153.286 236.27 153.223 236.429 153.223C236.588 153.223 236.74 153.286 236.853 153.398C236.965 153.511 237.028 153.663 237.028 153.822C237.028 162.403 239.001 164.376 247.582 164.376C247.741 164.376 247.894 164.439 248.006 164.551C248.118 164.664 248.182 164.816 248.182 164.975C248.182 165.134 248.118 165.287 248.006 165.399C247.894 165.512 247.741 165.575 247.582 165.575C239.001 165.575 237.028 167.548 237.028 176.129C237.028 176.288 236.965 176.44 236.853 176.553C236.74 176.665 236.588 176.728 236.429 176.728ZM231.24 164.975C232.518 165.238 233.69 165.87 234.612 166.792C235.534 167.714 236.166 168.886 236.429 170.164C236.691 168.886 237.323 167.714 238.245 166.792C239.167 165.87 240.34 165.238 241.617 164.975C240.34 164.713 239.167 164.081 238.245 163.159C237.323 162.237 236.691 161.064 236.429 159.787C236.166 161.064 235.535 162.237 234.612 163.159C233.69 164.081 232.518 164.713 231.24 164.975Z"
                    fill="#97BAFF" />
                <path
                    d="M248.074 160.12C247.915 160.12 247.763 160.057 247.65 159.944C247.538 159.832 247.475 159.679 247.475 159.52C247.475 155.157 246.592 154.274 242.229 154.274C242.069 154.274 241.917 154.211 241.805 154.099C241.692 153.986 241.629 153.834 241.629 153.675C241.629 153.516 241.692 153.363 241.805 153.251C241.917 153.138 242.069 153.075 242.229 153.075C246.592 153.075 247.475 152.192 247.475 147.829C247.475 147.67 247.538 147.517 247.65 147.405C247.763 147.293 247.915 147.229 248.074 147.229C248.233 147.229 248.386 147.293 248.498 147.405C248.611 147.517 248.674 147.67 248.674 147.829C248.674 152.192 249.557 153.075 253.92 153.075C254.079 153.075 254.231 153.138 254.344 153.251C254.456 153.363 254.52 153.516 254.52 153.675C254.52 153.834 254.456 153.986 254.344 154.099C254.231 154.211 254.079 154.274 253.92 154.274C249.557 154.274 248.674 155.157 248.674 159.52C248.674 159.679 248.611 159.832 248.498 159.944C248.386 160.057 248.233 160.12 248.074 160.12ZM246.215 153.675C247.054 154.028 247.721 154.695 248.074 155.534C248.428 154.695 249.095 154.028 249.934 153.675C249.095 153.321 248.428 152.654 248.074 151.815C247.721 152.654 247.054 153.321 246.215 153.675Z"
                    fill="#97BAFF" />
            </svg>
            <div class="success-content">
                <p class="title">Thank you! Your form has been submitted successfully.</p>
                <p class="description">Our experts will review your submission and get back to you within 24 hours to schedule the meeting.
                </p>
            </div>
        </div>
    </div>
</section>