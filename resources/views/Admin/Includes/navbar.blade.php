<style>
    #sidebar-menu #side-menu li a {
        display: flex !important;
    }

    #sidebar-menu>ul>li>a i {
        line-height: unset;
    }
</style>
{{-- statrt Topbar --}}
<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-end mb-0">
       

        <li class="dropdown notification-list topbar-dropdown">
            <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="{{ !empty(Auth::guard('master_admins')->user()->user_profile_image_path) && Storage::exists(Auth::guard('master_admins')->user()->user_profile_image_path) ? url('/').Storage::url(Auth::guard('master_admins')->user()->user_profile_image_path) : URL::asset('package_assets/images/default-images/profile-image.png')}}" alt="user-image" class="rounded-circle">
                <span class="pro-user-name ms-1"> {{ !empty(Auth::guard('master_admins')->user()->user_name) ? Auth::guard('master_admins')->user()->user_name : '' }} <i class="mdi mdi-chevron-down"></i></span>
            </a>
            <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">Welcome {{ !empty(Auth::guard('master_admins')->user()->user_name) ? Auth::guard('master_admins')->user()->user_name : '' }}!</h6>
                    <div class="text-center mt-1" style="background-color: #f3f9ff;"><span>{{ App\Helpers\Helpers\Helper::getRoleName() }}</span></div>
                </div>

                <a href="Javascript:;" class="dropdown-item notify-item">
                    <i class="fe-user"></i>
                    <span>My Account</span>
                </a>

                {{-- <a href="javascript:;" class="dropdown-item notify-item">
                    <i class="fe-lock"></i>
                    <span>Lock Screen</span>
                </a> --}}

                <div class="dropdown-divider"></div>

                <a href="{{ url('admin/logout') }}" class="dropdown-item notify-item">
                    <i class="fe-log-out"></i>
                    <span>Logout</span>
                </a>

            </div>
        </li>
    </ul>

    <div class="logo-box">
        <a href="{{ url('/admin/dashboard') }}" class="logo logo-light text-center">
            <span class="logo-sm">
                <img src="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) : URL::asset('package_assets/images/logo.svg') }}" alt="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name : '' }}" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) : URL::asset('package_assets/images/logo.svg') }}" alt="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name : '' }}" height="16">
            </span>
        </a>
        <a href="{{ url('/admin/dashboard') }}" class="logo logo-dark text-left">
            <span class="logo-sm">
                <img src="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) : URL::asset('package_assets/images/logo.svg') }}" alt="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name : '' }}" height="22">
            </span>
            <span class="logo-lg text-dark fs-4 text-left ms-3">
                <!-- <img src="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) : URL::asset('package_assets/images/logo.svg') }}" alt="{{ !empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name : '' }}" height="40"> -->
                 <h1>LOGO</h1>
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">
        <li>
            <button class="button-menu-mobile disable-btn waves-effect">
                <i class="fe-menu"></i>
            </button>
        </li>
    </ul>

</div>
<!-- end Topbar -->

<!-- ========== Left Sidebar Start ========== -->
@php
$role_id = Auth::guard('master_admins')->user()->role_id;
$RolesPrivileges = App\Models\Master\Role_privilege::where('status', 'active')->where('id', $role_id)->select('privileges')->first();
@endphp
<div class="left-side-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">
            <ul id="side-menu">
                @if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'dashboard_view'))
                <li>
                    <a href="{{ url('/admin/dashboard') }}">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboard </span>
                    </a>
                </li>
                @endif
                <li class="master">
                    <a href="#master" data-bs-toggle="collapse">
                        <i class="mdi mdi-chart-pie"></i>
                        <span> CMS</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="master">
                        <ul class="nav-second-level">
                            <li class="service-list">
                                <a href="{{ url('admin/home') }}">
                                    <span> Home </span>
                                </a>
                            </li>
                            <li class="service-list">
                                <a href="{{ url('admin/about') }}">
                                    <span>About Us </span>
                                </a>
                            </li>
                            <li class="service-list d-none">
                                <a href="{{ url('admin/category') }}">
                                    <span>Portfolio Category </span>
                                </a>
                            </li>
                            <li class="service-list d-none">
                                <a href="{{ url('admin/testimonials') }}">
                                    <span>Testimonials  </span>
                                </a>
                            </li>
                            <li class="service-list">
                                <a href="{{ url('admin/legal') }}">
                                    <span>Legal Content  </span>
                                </a>
                            </li>
                           
                            
                        </ul>
                    </div>

                </li>
                <li class="Services d-none">
                    <a href="{{ url('admin/services') }}" class="d-flex">
                        <i class="mdi mdi-tools"></i>
                        <span> Services </span>
                    </a>
                </li>
                <li class="Portfolio d-none">
                    <a href="{{ url('admin/portfolio') }}" class="d-flex">
                        <i class="mdi mdi-folder-account-outline"></i>
                        <span> Portfolio's </span>
                    </a>
                </li>
                <li class="Careers d-none">
                    <a href="{{ url('admin/careers') }}" class="d-flex">
                        <i class="mdi mdi-briefcase-outline"></i>
                        <span> Careers </span>
                    </a>
                </li>
                <li class="Blog">
                    <a href="{{ url('admin/blogs') }}" class="d-flex">
                        <i class="mdi mdi-file-document-edit"></i>
                        <span> Blogs </span>
                    </a>
                </li>
                <li class="Applicant d-none">
                    <a href="{{ url('admin/applicant') }}" class="d-flex">
                        <i class="mdi mdi-account-check-outline"></i>
                        <span> Career Applicant </span>
                    </a>
                </li>

                @if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'training_view'))
                <li class="training d-none">
                    <a href="{{ url('admin/contact') }}">
                        <i class="mdi mdi-contacts"></i>
                        <span>Contact Enquiry</span>
                    </a>
                </li>
                @endif
                @if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'settings_view'))
                <li class="setting">
                    <a href="#setting" data-bs-toggle="collapse">
                        <i class="mdi mdi-cog-outline"></i>
                        <span> Settings </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="setting">
                        <ul class="nav-second-level">
                            @if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'general_setting_view'))
                            <li class="general-setting  d-none">
                                <a href="{{ url('/admin/general-setting') }}">
                                    <span> General Settings</span>
                                </a>
                            </li>
                            @endif
                            @if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'visual_setting_view'))
                            <li class="visual-setting d-none">
                                <a href="{{ url('/admin/visual-setting') }}">
                                    <span> Visual Settings</span>
                                </a>
                            </li>
                            @endif
                            <li class="change-password">
                                <a href="{{ url('/admin/change-password') }}">
                                    <span> Change Password</span>
                                </a>
                            </li>
                            <li class="logout">
                                <a href="{{ url('admin/logout') }}">
                                    <span> Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif
            </ul>
        </div>
    </div>
</div>