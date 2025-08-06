<!-- Sidebar  -->
<nav class="sidebar">
    <div class="sidebar-header">
        <a href="/" class="sidebar-brand">
            @php
                $setting = App\Models\Setting::first();
            @endphp
            <img class="sidebar-brand_icon"
                src="{{ asset( !empty($setting->logo) ? $setting->logo : 'backend/images/logo.png' ) }}" alt>
        </a>
    </div>
    <!--/.sidebar header-->
    <div class="sidebar-body">
        <nav class="sidebar-nav">
            <ul class="metismenu">
                <li class="nav-label">
                    <span class="nav-label_text">Main Menu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                        class="bi bi-three-dots nav-label_ellipsis m-auto" viewBox="0 0 16 16">
                        <path
                            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3" />
                    </svg>
                </li>
                <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                        <a href="{{route('admin.dashboard')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-speedometer" viewBox="0 0 16 16">
                                <path
                                    d="M8 2a.5.5 0 0 1 .5.5V4a.5.5 0 0 1-1 0V2.5A.5.5 0 0 1 8 2M3.732 3.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 8a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 8m9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5m.754-4.246a.389.389 0 0 0-.527-.02L7.547 7.31A.91.91 0 1 0 8.85 8.569l3.434-4.297a.389.389 0 0 0-.029-.518z" />
                                <path fill-rule="evenodd"
                                    d="M6.664 15.889A8 8 0 1 1 9.336.11a8 8 0 0 1-2.672 15.78zm-4.665-4.283A11.945 11.945 0 0 1 8 10c2.186 0 4.236.585 6.001 1.606a7 7 0 1 0-12.002 0z" />
                            </svg>
                            <span class="ms-2">Dashboard</span>
                        </a>
                </li>
                <li
                    class="{{ request()->routeIs(['admin.category-type.*','admin.category.*']) ? 'mm-active' : '' }}">
                    <a class="has-arrow material-ripple" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                             xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0"
                             viewBox="0 0 35 35" style="enable-background:new 0 0 512 512" xml:space="preserve"
                             class="">
                                <g>
                                    <path
                                        d="M11.933 15.055H3.479A3.232 3.232 0 0 1 .25 11.827V3.478A3.232 3.232 0 0 1 3.479.25h8.454a3.232 3.232 0 0 1 3.228 3.228v8.349a3.232 3.232 0 0 1-3.228 3.228zM3.479 2.75a.73.73 0 0 0-.729.728v8.349a.73.73 0 0 0 .729.728h8.454a.729.729 0 0 0 .728-.728V3.478a.729.729 0 0 0-.728-.728zM11.974 34.75H3.52a3.233 3.233 0 0 1-3.229-3.229v-8.348a3.232 3.232 0 0 1 3.229-3.228h8.454a3.232 3.232 0 0 1 3.226 3.228v8.348a3.232 3.232 0 0 1-3.226 3.229zM3.52 22.445a.73.73 0 0 0-.729.728v8.348a.73.73 0 0 0 .729.729h8.454a.73.73 0 0 0 .728-.729v-8.348a.729.729 0 0 0-.728-.728zM31.522 34.75h-8.454a3.233 3.233 0 0 1-3.229-3.229v-8.348a3.232 3.232 0 0 1 3.229-3.228h8.454a3.232 3.232 0 0 1 3.228 3.228v8.348a3.232 3.232 0 0 1-3.228 3.229zm-8.454-12.3a.73.73 0 0 0-.729.728v8.348a.73.73 0 0 0 .729.729h8.454a.73.73 0 0 0 .728-.729v-8.353a.729.729 0 0 0-.728-.728zM27.3 15.055a7.4 7.4 0 1 1 7.455-7.4 7.437 7.437 0 0 1-7.455 7.4zm0-12.3a4.9 4.9 0 1 0 4.955 4.9A4.935 4.935 0 0 0 27.3 2.75z"
                                        fill="#000000" opacity="1" data-original="#000000" class=""></path>
                                </g>
                            </svg>
                        <span class="ms-2">Category</span>
                    </a>
                    <ul class="nav-second-level">
                        <li class="{{ request()->routeIs('admin.category-type.*') ? 'mm-active' : '' }}"><a
                                href="{{route('admin.category-type.index')}}">Category Type</a></li>
                        <li class="{{ request()->routeIs('admin.category.*') ? 'mm-active' : '' }}"><a
                                href="{{route('admin.category.index')}}">Category</a></li>
                    </ul>
                </li>
                <li class="{{ request()->routeIs('admin.theme.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.theme.index') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path opacity="0.4" d="M22 7.81V13.9L20.37 12.5C19.59 11.83 18.33 11.83 17.55 12.5L13.39 16.07C12.61 16.74 11.35 16.74 10.57 16.07L10.23 15.79C9.52 15.17 8.39 15.11 7.59 15.65L2.67 18.95L2.56 19.03C2.19 18.23 2 17.28 2 16.19V7.81C2 4.17 4.17 2 7.81 2H16.19C19.83 2 22 4.17 22 7.81Z" fill="#292D32"/>
                            <path d="M9.00012 10.38C10.3146 10.38 11.3801 9.31443 11.3801 8C11.3801 6.68556 10.3146 5.62 9.00012 5.62C7.68568 5.62 6.62012 6.68556 6.62012 8C6.62012 9.31443 7.68568 10.38 9.00012 10.38Z" fill="#292D32"/>
                            <path d="M22.0001 13.9V16.19C22.0001 19.83 19.8301 22 16.1901 22H7.81006C5.26006 22 3.42006 20.93 2.56006 19.03L2.67006 18.95L7.59006 15.65C8.39006 15.11 9.52006 15.17 10.2301 15.79L10.5701 16.07C11.3501 16.74 12.6101 16.74 13.3901 16.07L17.5501 12.5C18.3301 11.83 19.5901 11.83 20.3701 12.5L22.0001 13.9Z" fill="#292D32"/>
                        </svg>
                        <span class="ms-2">Theme</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.quote.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.quote.index') }}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.4" d="M20.5 7V15H6.35C4.78 15 3.5 16.28 3.5 17.85V7C3.5 3 4.5 2 8.5 2H15.5C19.5 2 20.5 3 20.5 7Z" fill="#292D32"/>
                            <path d="M20.5 15V18.5C20.5 20.43 18.93 22 17 22H7C5.07 22 3.5 20.43 3.5 18.5V17.85C3.5 16.28 4.78 15 6.35 15H20.5Z" fill="#292D32"/>
                            <path d="M16 7.75H8C7.59 7.75 7.25 7.41 7.25 7C7.25 6.59 7.59 6.25 8 6.25H16C16.41 6.25 16.75 6.59 16.75 7C16.75 7.41 16.41 7.75 16 7.75Z" fill="#292D32"/>
                            <path d="M13 11.25H8C7.59 11.25 7.25 10.91 7.25 10.5C7.25 10.09 7.59 9.75 8 9.75H13C13.41 9.75 13.75 10.09 13.75 10.5C13.75 10.91 13.41 11.25 13 11.25Z" fill="#292D32"/>
                        </svg>
                        <span class="ms-2">Quote</span>
                    </a>
                </li>
                <li class="nav-label">
                    <span class="nav-label_text">Account</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                        class="bi bi-three-dots nav-label_ellipsis m-auto" viewBox="0 0 16 16">
                        <path
                            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3" />
                    </svg>
                </li>

                    <li class="{{ request()->routeIs('admin.profile.edit') ? 'mm-active' : '' }}">
                        <a href="{{route('admin.profile.edit')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-clipboard2-plus" viewBox="0 0 16 16">
                                <path
                                    d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z" />
                                <path
                                    d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z" />
                                <path
                                    d="M8.5 6.5a.5.5 0 0 0-1 0V8H6a.5.5 0 0 0 0 1h1.5v1.5a.5.5 0 0 0 1 0V9H10a.5.5 0 0 0 0-1H8.5z" />
                            </svg>
                            <span class="ms-2">Edit Profile</span>
                        </a>
                    </li>
                    <li
                        class="">
                        <a class="has-arrow material-ripple" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-gear" viewBox="0 0 16 16">
                                <path
                                    d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z" />
                                <path
                                    d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z" />
                            </svg>
                            <span class="ms-2">Settings</span>
                        </a>
                        <ul class="nav-second-level">
                                <li class="{{ request()->routeIs('admin.setting') ? 'mm-active' : '' }}"><a
                                        href="{{route('admin.setting')}}">Application Setting</a></li>
                                <li class="{{ request()->routeIs('admin.dynamic_page.create') ? 'mm-active' : '' }}"><a
                                        href="{{route('admin.dynamic_page.create')}}">
                                        Dynamic Page</a></li>
                                <li class="{{ request()->routeIs('admin.mail.setting') ? 'mm-active' : '' }}"><a
                                        href="{{route('admin.mail.setting')}}">Mail Setting</a></li>
                        </ul>
                    </li>
                <li>
                    <a href="#" onclick="logout(event)" >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z" />
                            <path fill-rule="evenodd"
                                d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z" />
                        </svg>
                        <span class="ms-2">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>

    </div><!-- sidebar-body -->
</nav>
<!-- Page Content  -->
