<div class="dashboard-sidebar">
    <ul class="sidebar-nav">
        <a href="{{ route('auth.rcic.dashboard') }}" class="sidebar-brand">
            <li class="sidebar-nav-item {{ request()->is('rcic/dashboard') ? 'active' : '' }}">
                
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_2479_25514)">
                        <path
                            d="M16.6719 8.56255L10.4219 2.88286C10.3067 2.77745 10.1562 2.71899 10 2.71899C9.84384 2.71899 9.69334 2.77745 9.57812 2.88286L3.32812 8.56255C3.26523 8.62194 3.21486 8.69332 3.17998 8.77248C3.14509 8.85165 3.1264 8.93699 3.125 9.02348V16.25C3.125 16.4158 3.19085 16.5748 3.30806 16.692C3.42527 16.8092 3.58424 16.875 3.75 16.875H16.25C16.4158 16.875 16.5747 16.8092 16.6919 16.692C16.8092 16.5748 16.875 16.4158 16.875 16.25V9.02348C16.8736 8.93699 16.8549 8.85165 16.82 8.77248C16.7851 8.69332 16.7348 8.62194 16.6719 8.56255Z"
                            stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                    <defs>
                        <clipPath id="clip0_2479_25514">
                            <rect width="20" height="20" fill="white" />
                        </clipPath>
                    </defs>
                </svg>
    
                <span class="dash-nav-text">Dashboard</span>
            </li>
        </a>
        <a href="{{ route('auth.rcic.client') }}" class="sidebar-brand">
            <li class="sidebar-nav-item {{ request()->is('rcic/client') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2479_25519)">
                    <path
                        d="M15.625 17.5H4.375C4.20924 17.5 4.05027 17.4342 3.93306 17.3169C3.81585 17.1997 3.75 17.0408 3.75 16.875V3.125C3.75 2.95924 3.81585 2.80027 3.93306 2.68306C4.05027 2.56585 4.20924 2.5 4.375 2.5H11.875L16.25 6.875V16.875C16.25 17.0408 16.1842 17.1997 16.0669 17.3169C15.9497 17.4342 15.7908 17.5 15.625 17.5Z"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11.875 2.5V6.875H16.25" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M7.5 10.625H12.5" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M7.5 13.125H12.5" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_2479_25519">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>


            <span class="dash-nav-text">My Clients</span>
        </li>
        </a>
        <a href="{{ route('auth.rcic.form.review') }}" class="sidebar-brand">
            <li class="sidebar-nav-item {{ request()->is('rcic/form-review') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2479_25527)">
                    <path
                        d="M16.875 3.75H3.125C2.77982 3.75 2.5 4.02982 2.5 4.375V15.625C2.5 15.9702 2.77982 16.25 3.125 16.25H16.875C17.2202 16.25 17.5 15.9702 17.5 15.625V4.375C17.5 4.02982 17.2202 3.75 16.875 3.75Z"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M13.125 6.875C13.125 7.7038 12.7958 8.49866 12.2097 9.08471C11.6237 9.67076 10.8288 10 10 10C9.1712 10 8.37634 9.67076 7.79029 9.08471C7.20424 8.49866 6.875 7.7038 6.875 6.875"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_2479_25527">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>


            <span class="dash-nav-text">Form Review</span>
        </li>
        </a>
        <a href="{{ route('auth.rcic.meetings') }}" class="sidebar-brand">
            <li class="sidebar-nav-item {{ request()->is('rcic/meetings') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2479_25527)">
                    <path
                        d="M16.875 3.75H3.125C2.77982 3.75 2.5 4.02982 2.5 4.375V15.625C2.5 15.9702 2.77982 16.25 3.125 16.25H16.875C17.2202 16.25 17.5 15.9702 17.5 15.625V4.375C17.5 4.02982 17.2202 3.75 16.875 3.75Z"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M13.125 6.875C13.125 7.7038 12.7958 8.49866 12.2097 9.08471C11.6237 9.67076 10.8288 10 10 10C9.1712 10 8.37634 9.67076 7.79029 9.08471C7.20424 8.49866 6.875 7.7038 6.875 6.875"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_2479_25527">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>


            <span class="dash-nav-text">Meetings/<br>Notes</span>
        </li>
        </a>
        <a href="{{ route('auth.rcic.account') }}" class="sidebar-brand">
            <li class="sidebar-nav-item {{ request()->is('rcic/account') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2479_25527)">
                    <path
                        d="M16.875 3.75H3.125C2.77982 3.75 2.5 4.02982 2.5 4.375V15.625C2.5 15.9702 2.77982 16.25 3.125 16.25H16.875C17.2202 16.25 17.5 15.9702 17.5 15.625V4.375C17.5 4.02982 17.2202 3.75 16.875 3.75Z"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M13.125 6.875C13.125 7.7038 12.7958 8.49866 12.2097 9.08471C11.6237 9.67076 10.8288 10 10 10C9.1712 10 8.37634 9.67076 7.79029 9.08471C7.20424 8.49866 6.875 7.7038 6.875 6.875"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_2479_25527">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>


            <span class="dash-nav-text">Account</span>
        </li>
        </a>


    </ul>

    <form action="{{ route('auth.logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2479_25551)">
                    <path d="M13.5938 6.71875L16.875 10L13.5938 13.2812" stroke="#242424" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M8.125 10H16.875" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path
                        d="M8.125 16.875H3.75C3.58424 16.875 3.42527 16.8092 3.30806 16.6919C3.19085 16.5747 3.125 16.4158 3.125 16.25V3.75C3.125 3.58424 3.19085 3.42527 3.30806 3.30806C3.42527 3.19085 3.58424 3.125 3.75 3.125H8.125"
                        stroke="#242424" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <clipPath id="clip0_2479_25551">
                        <rect width="20" height="20" fill="white" />
                    </clipPath>
                </defs>
            </svg>

            <span class="text">Logout</span>
        </button>
    </form>

    <button class="expend-sidebar-btn">
        <svg class="expend-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M17.7806 11.4694C17.8504 11.539 17.9057 11.6217 17.9434 11.7128C17.9812 11.8038 18.0006 11.9014 18.0006 12C18.0006 12.0986 17.9812 12.1962 17.9434 12.2872C17.9057 12.3783 17.8504 12.461 17.7806 12.5306L11.0306 19.2806C10.9609 19.3503 10.8782 19.4056 10.7872 19.4433C10.6961 19.481 10.5985 19.5004 10.5 19.5004C10.4015 19.5004 10.3039 19.481 10.2128 19.4433C10.1218 19.4056 10.0391 19.3503 9.96937 19.2806C9.89969 19.2109 9.84442 19.1282 9.8067 19.0372C9.76899 18.9461 9.74958 18.8485 9.74958 18.75C9.74958 18.6515 9.76899 18.5539 9.8067 18.4628C9.84442 18.3718 9.89969 18.2891 9.96937 18.2194L15.4397 12.75H3C2.80109 12.75 2.61032 12.671 2.46967 12.5303C2.32902 12.3897 2.25 12.1989 2.25 12C2.25 11.8011 2.32902 11.6103 2.46967 11.4697C2.61032 11.329 2.80109 11.25 3 11.25H15.4397L9.96937 5.78062C9.82864 5.63989 9.74958 5.44902 9.74958 5.25C9.74958 5.05098 9.82864 4.86011 9.96937 4.71938C10.1101 4.57864 10.301 4.49958 10.5 4.49958C10.699 4.49958 10.8899 4.57864 11.0306 4.71938L17.7806 11.4694ZM20.25 3C20.0511 3 19.8603 3.07902 19.7197 3.21967C19.579 3.36032 19.5 3.55109 19.5 3.75V20.25C19.5 20.4489 19.579 20.6397 19.7197 20.7803C19.8603 20.921 20.0511 21 20.25 21C20.4489 21 20.6397 20.921 20.7803 20.7803C20.921 20.6397 21 20.4489 21 20.25V3.75C21 3.55109 20.921 3.36032 20.7803 3.21967C20.6397 3.07902 20.4489 3 20.25 3Z"
                fill="#242424" />
        </svg>
    </button>
</div>