<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="{{ url('/styles/admin/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Notionhive</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ url('/styles/admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2"
                    alt="User Image">
            </div>

            <div class="info">
                <a href="{{ route('profile', ['id' => auth()->user()->id]) }}"
                    class="d-block">{{ ucfirst($username) }}</a>
            </div>
        </div>


        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->is('starlight-bridgetech-249/dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\Categories')) ||
                        auth()->user()->id == 1
                    )
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/category*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-3x fa-sync-alt"></i>
                            <p>
                                Category
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('category.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Categories</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('category.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Category</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') || auth()->user()->id == 1)
                    )
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/analytics*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>
                                Analytics & Reports
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('analytics.dashboard') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Analytics Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('analytics.reports') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Generate Reports</p>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="{{ route('analytics.earnings') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Earnings Overview</p>
                                </a>
                            </li> --}}

                            @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') || auth()->user()->id == 1)
                                <li class="nav-item">
                                    <a href="{{ route('purchases.index') }}"
                                        class="nav-link {{ request()->is('starlight-bridgetech-249/purchases*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-shopping-cart"></i>
                                        <p>Earnings Overview</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') || userHasAbility('create,edit,delete', 'App\Models\Teams')) ||
                        auth()->user()->id == 1
                    )
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('starlight-bridgetech-249/teams*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-3x fa-sync-alt"></i>
                            <p>
                                Teams
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('teams.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Teams</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('teams.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Teams</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') || userHasAbility('create,edit,delete', 'App\Models\Coupons')) ||
                        auth()->user()->id == 1
                    )
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/coupons*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ticket-alt"></i>
                            <p>
                                Coupons
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('coupons.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Coupons</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('coupons.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Coupon</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\Categories')) ||
                        auth()->user()->id == 1
                    )
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/service*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-3x fa-sync-alt"></i>
                            <p>
                                Services
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('service-types.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Services Type</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('services.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Services</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- @if (auth()->user()->isA('admin') ||
                (auth()->user()->isA('super_admin') ||
                auth()->user()->id == 1))
                <li class="nav-item">
                    <a href="#"
                        class="nav-link {{ request()->is('starlight-bridgetech-249/chatbots*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Chatbots
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('chatbots.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Chatbots</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('chatbots.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add Chatbot</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif --}}
                @if (
                        auth()->user()->isA('admin') ||
                        (auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\CmsBlock')) ||
                        auth()->user()->id == 1
                    )
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('starlight-bridgetech-249/block*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-th"></i>
                            <p>
                                Blocks
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('block.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Blocks</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('block.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Block</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\Page') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('starlight-bridgetech-249/page*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>

                            <p>
                                Page
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('page.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Pages</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('page.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Page</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') || userHasAbility('create,edit,delete', 'App\Models\Ad') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->is('starlight-bridgetech-249/ads*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>

                            <p>
                                Ads
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('ads.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Ads</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('ads.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Create Ad</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                

                  @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin'))
                    <li class="nav-item {{ request()->is('starlight-bridgetech-249/mailchimp*') ? 'menu-is-opening menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/mailchimp*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Newsletter
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('mailchimp.audiences.index') }}" class="nav-link {{ request()->is('starlight-bridgetech-249/mailchimp/audiences') ? 'active' : '' }}"" >
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Audience</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mailchimp.campaigns.index') }}" class="nav-link {{ request()->is('starlight-bridgetech-249/mailchimp/campaigns') ? 'active' : '' }}"">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Campaigns</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mailchimp.templates.index') }}" class="nav-link {{ request()->is('starlight-bridgetech-249/mailchimp/templates') ? 'active' : '' }}"">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Templates</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mailchimp.settings') }}" class="nav-link {{ request()->is('starlight-bridgetech-249/mailchimp/settings') ? 'active' : '' }}"">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Settings</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\FormBuilder') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/form-builders*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>

                            <p>
                                Form Builder
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('form-builders.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Forms</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('form-builders.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Form</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

             

                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\Menu') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="{{ route('menus.index') }}"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/menus*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bars"></i>
                            <p>
                                Menus</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\User') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/user*') ? 'active' : '' }} {{ request()->is('starlight-bridgetech-249/role') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Users
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('user.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Users</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('user.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add User</p>
                                </a>
                            </li>
                            @if (
                                    auth()->user()->isA('admin') ||
                                    auth()->user()->isA('super_admin') ||
                                    auth()->user()->can('edit', \App\Models\Role::class)
                                )
                                <li class="nav-item">
                                    <a href="{{ route('role.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add Role</p>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->isA('admin'))
                                <li class="nav-item">
                                    <a href="{{ route('user.activity') }}"
                                        class="nav-link {{ request()->is('starlight-bridgetech-249/user/activity') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-history"></i>
                                        <p>User Activity</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif



                @if (auth()->user()->isA('admin') || auth()->user()->isA('super_admin') && userHasAbility('create,edit,delete', 'App\Models\Options') || auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->is('starlight-bridgetech-249/options') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>
                                Settings
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('options.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Theme Options</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>