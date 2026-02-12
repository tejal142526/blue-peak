<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="keywords" content="">
        <link rel="icon" href="{{ asset('assets/admin/images/logo/favicon.png') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('assets/admin/images/logo/favicon.png') }}" type="image/x-icon">
        <title>@yield('title') {{ config('app.name', 'Blue Peak Admin') }}</title>
        <!-- Google font-->
        <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
        <!-- Font Awesome-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/fontawesome.css')}}">
        <!-- ico-font-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/icofont.css')}}">
        <!-- Themify icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/themify.css')}}">
        <!-- Flag icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/flag-icon.css')}}">
        <!-- Feather icon-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/feather-icon.css')}}">
        <!-- Plugins css start-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/scrollbar.css')}}">
        @yield('css')
        <!-- Plugins css Ends-->
        <!-- Bootstrap css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/bootstrap.css')}}?v=0201221455">
        <!-- App css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/style.css')}}?v=0201221455">
        <link id="color" rel="stylesheet" href="{{asset('assets/admin/css/color-1.css')}}" media="screen">
        <!-- Responsive css-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/responsive.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/custom.css')}}?v=2304221853">
        {{-- Toastr --}}
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">

        @yield('style')
    </head>
    <body>
        <!-- loader starts-->
        <div class="loader-wrapper">
            <div class="loader-index"><span></span></div>
            <svg>
                <defs></defs>
                <filter id="goo">
                    <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
                    <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
                </filter>
            </svg>
        </div>
        <!-- loader ends-->
        <!-- tap on top starts-->
        <div class="tap-top"><i data-feather="chevrons-up"></i></div>
        <!-- tap on tap ends-->
        <!-- page-wrapper Start-->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">
            <!-- Page Header Start-->
            <div class="page-header">
                <div class="header-wrapper row m-0">
                    <div class="header-logo-wrapper col-auto p-0">
                        <div class="logo-wrapper"><a href="{{route('dashboard')}}"><img class="img-fluid" src="{{ asset('assets/admin/images/logo/favicon.png') }}" alt=""></a></div>
                        <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
                    </div>
                    <div class="left-header col horizontal-wrapper ps-0">&nbsp;</div>
                    <div class="nav-right col-8 pull-right right-header p-0">
                        <ul class="nav-menus">
                            <!-- <li>
                                <div class="mode"><i class="fa fa-moon-o"></i></div>
                            </li> -->
                            <li class="profile-nav p-0 me-0">
                                <div class="media profile-media">
                                    <img class="b-r-10" src="{{URL::asset('assets/admin/images/avatar/avatar2.jpg')}}" alt="" />
                                    <div class="media-body">
                                        <span class="text-uppercase">{{Auth::user()->name}}</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Page Header Ends   -->
            <!-- Page Body Start-->
            <div class="page-body-wrapper">
                <!-- Page Sidebar Start-->
                <div class="sidebar-wrapper">
                    <div>
                        <div class="logo-wrapper" style="padding: 10px 30px;">
                            <a href="{{route('dashboard')}}"><img class="img-fluid for-light" src="{{ asset('assets/admin/images/logo/logo.svg') }}" alt="" style="width:110px;" /><img class="img-fluid for-dark" src="{{ asset('assets/admin/images/logo/logo.svg') }}" alt="" style="width:110px;"></a>
                            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
                            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
                        </div>
                        <div class="logo-icon-wrapper"><a href="{{route('dashboard')}}"><img class="img-fluid" src="{{ asset('assets/admin/images/logo/favicon.png') }}" alt="" width="30px"></a></div>
                        <nav class="sidebar-main">
                            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                            <div id="sidebar-menu">
                                <ul class="sidebar-links" id="simple-bar">
                                    <li class="back-btn">
                                        <a href="{{route('dashboard')}}"><img class="img-fluid" src="{{ asset('assets/admin/images/logo/favicon.png') }}" alt=""></a>
                                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-dashboard" class="sidebar-link sidebar-title link-nav" href="{{route('dashboard')}}"><i data-feather="home"> </i><span>Dashboard</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-news" class="sidebar-link sidebar-title link-nav" href="{{route('news.index')}}"><i data-feather="database"></i><span>News</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-newsTags" class="sidebar-link sidebar-title link-nav" href="{{route('newsTags.index')}}"><i data-feather="database"></i><span>News Tags</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-pressRelease" class="sidebar-link sidebar-title link-nav" href="{{route('pressRelease.index')}}"><i data-feather="database"></i><span>Press Release</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-grievanceMechanism" class="sidebar-link sidebar-title link-nav" href="{{route('grievanceMechanism')}}"><i data-feather="database"></i><span>External Grievance</span></a>
                                    </li>
                                    {{-- <li class="sidebar-list">
                                        <a id="nav-personalDetails" class="sidebar-link sidebar-title link-nav" href="{{route('personalDetails')}}"><i data-feather="database"></i><span>Personal Details</span></a>
                                    </li> --}}
                                    <li class="sidebar-list">
                                        <a id="nav-caseStudies" class="sidebar-link sidebar-title link-nav" href="{{route('caseStudies.index')}}"><i data-feather="database"></i><span>Case Studies</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-contactus" class="sidebar-link sidebar-title link-nav" href="{{route('contactUs')}}"><i data-feather="database"></i><span>Contact Us</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-internalGrievance" class="sidebar-link sidebar-title link-nav" href="{{route('internalGrievance')}}"><i data-feather="database"></i><span>Internal Grievance</span></a>
                                    </li>
                                    <li class="sidebar-list">
                                        <a id="nav-passwordChange" class="sidebar-link sidebar-title link-nav" href="{{route('passwordChange')}}"><i data-feather="database"></i><span>Internal Grievance Password Change</span></a>
                                    </li>
                                    {{-- <li id="nav-submissions-box" class="sidebar-list">
                                        <a id="nav-submissions" class="sidebar-link sidebar-title">
                                            <i data-feather="arrow-down-circle"></i><span>Submissions</span>
                                        </a>
                                        <ul class="sidebar-submenu" style="display: none;">
                                            <li id="nav-admission-form">
                                                <a href="">Admission form</a>
                                            </li>
                                            <li id="nav-book-visit">
                                                <a href="">Book A Visit</a>
                                            </li>
                                            <li id="nav-newsletter">
                                                <a href="">Newsletter</a>
                                            </li>
                                            <li id="nav-startups">
                                                <a href="">Startups</a>
                                            </li>
                                        </ul>
                                    </li> --}}
                                    <li class="sidebar-list border-top">
                                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i data-feather="log-in"></i><span>Logout</span></a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hide">@csrf</form>
                                    </li>
                                </ul>
                            </div>
                            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                        </nav>
                    </div>
                </div>

                <!-- Page Sidebar Ends-->
                <div class="page-body">
                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-6">
                                    @yield('breadcrumb-title')
                                </div>
                                <div class="col-6">
                                    <ol class="breadcrumb">
                                        @yield('breadcrumb-items')
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Container-fluid starts-->
                    @yield('content')
                    <!-- Container-fluid Ends-->
                </div>
                <!-- footer start-->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 footer-copyright">
                                <!-- <p class="mb-0">Copyright {{date('Y')}} {{ config('app.name', 'Bookster') }} All rights reserved.</p> -->
                                &nbsp;
                            </div>
                            <div class="col-md-6">
                                <p class="pull-right mb-0">Developed by Appic</p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <!-- latest jquery-->
        <script src="{{asset('assets/admin/js/jquery-3.5.1.min.js')}}"></script>
        <script src="{{asset('assets/admin/js/datepicker/daterange-picker/moment.min.js')}}"></script>
        <!-- Bootstrap js-->
        <script src="{{asset('assets/admin/js/bootstrap/bootstrap.js')}}?v=0201221455"></script>
        <!-- feather icon js-->
        <script src="{{asset('assets/admin/js/icons/feather-icon/feather.min.js')}}"></script>
        <script src="{{asset('assets/admin/js/icons/feather-icon/feather-icon.js')}}"></script>
        <!-- scrollbar js-->
        <script src="{{asset('assets/admin/js/scrollbar/simplebar.js')}}"></script>
        <script src="{{asset('assets/admin/js/scrollbar/custom.js')}}?v=0201221455"></script>
        <!-- Sidebar jquery-->
        <script src="{{asset('assets/admin/js/config.js')}}"></script>
        <!-- Plugins JS start-->
        @yield('script')
        <script src="{{asset('assets/admin/js/sidebar-menu.js')}}"></script>
        <script src="{{asset('assets/admin/js/notify/bootstrap-notify.min.js')}}"></script>
        <!-- Plugins JS Ends-->
        <!-- Theme js-->
        <script src="{{asset('assets/admin/js/script.js')}}?v=0201221455"></script>
        {{-- Toastr --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script type="text/javascript">
        function as() {
            var array = new Array();
            array['base_url_image'] = '{{url('/')}}/assets/admin/images/';
            return array;
        }
        </script>
        <script src="{{asset('assets/admin/js/common.js')}}?v=1100230622"></script>
        <script>
            $(document).ready(function() {
                @yield('pagejsready')
                @if(session()->has('successmessage'))
                    functions.notification('success','{{ session()->get("successmessage") }}');
                @endif
                @if(session()->has('errormessage'))
                    functions.notification('failed','{{ session()->get("errormessage") }}');
                @endif
            });
        </script>
        @yield('pagejsinner')
    </body>
</html>
