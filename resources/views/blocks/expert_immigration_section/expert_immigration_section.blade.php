<!-- expert-immigration-section -->
<section class="section expert-immigration-section">
    <div class="container">
        <div class="expert-immigration-container">
            <div class="text-content">
                <h1 class="title">{!! $data->title !!}</h1>
                <p class="description">{!! $data->description !!}</p>
            </div>
            <form class="form-container" id="contact-us-form" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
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
                        <input class="phone-input" name="phone-number" type="text" placeholder="Enter phone" required />

                        <div id="country-dropdown" class="country-dropdown-menu">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Enter your email address" required>
                </div>
                <div class="form-group select-wrapper ">
                    <select class="form-control form-select" name="purpose" required>
                        <option value="">Select Your Goal</option>
                        <option value="student">Migrate as a Student</option>
                        <option value="tourist">Visit as a Tourist</option>
                        <option value="super_visa">Super Visa</option>
                        <option value="permanent">Apply for Permanent Residency</option>
                        <option value="work">Apply for Work Permit/Extension</option>
                        <option value="pgwp">Apply for Post-Graduation Work Permit</option>
                        <option value="airport">Airport Meet and Greet Service</option>
                        <option value="driving">Driving Instruction</option>
                        <option value="rcic">Connect with Immigration Consultant (RCIC)</option>
                        <option value="insurance">Connect with Insurance Agent</option>
                        <option value="realtor">Connect with Realtor</option>
                        <option value="accountant">Connect with Tax Accountant</option>
                        <option value="driving_learn">Learn Driving in Canada</option>
                        <option value="housing_info">Housing and Neighborhood Information</option>
                        <option value="handyman">Hire Handyman Services</option>
                        <option value="settlement">Settlement Services Training</option>
                        <option value="employment">Employment Assistance and Training</option>
                        <option value="restaurant">Restaurant Discount Packages</option>
                        <option value="vehicle">Vehicle Finding/Financing Assistance</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea class="form-control" name="user_message" placeholder="Write your message here" required></textarea>
                </div>
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>
