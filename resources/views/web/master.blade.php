<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') {{ config('app.name', 'BluePeak') }}</title>
    @yield('meta-tags')
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick-theme.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-mapme/1.0.0/jquery.mapme.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/style2.css') }}"> -->
    <link href="{{ asset('assets/images/favicon.png') }}" rel="icon" />
    @yield('css')
    @yield('style')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4D76CD" />
</head>

<body>

<div class="preloader">
        <div class="d-flex align-items-center justify-content-center position-fixed w-100 h-100">
            <div class="loader"></div>
        </div>
    </div>
    <div class="overlay"></div>
    

        <header class="header navbar position-fixed">
            <div class="container container-main navbar-container">
                <div class="row w-100">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <div class="menu-main d-flex align-items-center w-100">
                            <div class="menu-logo">
                                <a href="{{route('home')}}">
                                    <img class="logo" src="{{asset('assets/images/footer-logo.png')}}" alt="logo">
                                </a>
                            </div>
                            <div class="navbar-nav-main w-100">
                                <div class="d-flex align-items-center w-100 justify-content-end inner-nav">
                                    <ul class="d-flex menu-item">
                                        <li class="{{ Route::is('home', 'overview', 'people', 'csr') ? 'active' : '' }}">
                                            <a href="javascript:void(0);">BluePeak</a>
                                            <div class="dropdown-menu-list">
                                                <span class="tooltip-arrow"></span>
                                                <a href="{{route('overview')}}">Overview</a>
                                                <a href="{{route('people')}}">Our People</a>
                                                <a href="{{route('csr')}}">Corporate Social Responsibility</a>
                                            </div>
                                        </li>
                                        <li class="{{ Route::is('fund', 'fund2') ? 'active' : '' }}">
                                            <a href="javascript:void(0);"> Funds</a>
                                            <div class="dropdown-menu-list">
                                                <span class="tooltip-arrow"></span>
                                                <a href="{{route('fund')}}">BluePeak Private Capital Fund I SCSp </a>
                                                <a href="{{route('fund2')}}">BluePeak Private Capital Fund II SCSp</a>
                                            </div>
                                        </li>
                                        <li class="{{ Route::is('portfolio') ? 'active' : '' }}"><a href="{{route('portfolio')}}">Portfolio</a></li>
                                        <li class="{{ Route::is('sustainability', 'esg', 'impact', 'reporting-publications', 'webCaseStudyList') ? 'active' : '' }}">
                                            <a href="javascript:void(0);">Sustainability</a>
                                            <div class="dropdown-menu-list">
                                                <span class="tooltip-arrow"></span>
                                                <a href="{{route('sustainability')}}">Overview</a>
                                                <a href="{{route('esg')}}">ESG Framework</a>
                                                <a href="{{route('impact')}}">Impact Strategy</a>
                                                <a href="{{route('reporting-publications')}}">Reporting & Publications</a>
                                                <a href="{{route('webCaseStudyList')}}">Case Studies</a>
                                            </div>
                                        </li>
                                        <li><a href="https://pearonline.com/login/" target="_blank">Investor Login</a></li>
                                        {{-- <li><a href="javascript:void(0);"> <img class="logo" src="{{asset('assets/images/icons/search.svg')}}" alt="message"></a></li> --}}
                                        <li class="hm-menu">
                                            <a href="javascript:void(0);">
                                                <img src="{{asset('assets/images/icons/hm.svg')}}" alt="message">
                                            </a>
                                            <div class="dropdown-menu-list">
                                                <span class="tooltip-arrow"></span>
                                                <a href="{{route('webNewsList')}}">News & PR</a>
                                                <a href="{{route('contact-us')}}">Contact Us</a>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="menu-btn">
                            <div class="line transition"></div>
                            <div class="line transition"></div>
                            <div class="line transition"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mobile-menu">
                <ul class="d-flex menu-item">
                    <li class="active">
                        <a href="javascript:void(0);">BluePeak</a>
                        <div class="dropdown-menu-list">
                            <span class="tooltip-arrow"></span>
                            <a href="{{route('home')}}">Overview</a>
                            <a href="{{route('people')}}">Our Pepole</a>
                            <a href="{{route('csr')}}">Corporate Social Responsibility</a>
                        </div>
                    </li>
                    <li>
                        <a href="javascript:void(0);"> Funds</a>
                        <div class="dropdown-menu-list">
                            <span class="tooltip-arrow"></span>
                            <a href="{{route('fund')}}">BluePeak Private Capital Fund SCSp </a>
                            <a href="{{route('fund2')}}">BluePeak Private Capital Fund II SCSp</a>
                        </div>
                    </li>
                    <li><a href="{{route('portfolio')}}">Portfolio</a></li>
                    <li>
                        <a href="javascript:void(0);">Sustainability</a>
                        <div class="dropdown-menu-list">
                            <span class="tooltip-arrow"></span>
                            <a href="{{route('sustainability')}}">Overview</a>
                            <a href="{{route('esg')}}">ESG Framework</a>
                            <a href="{{route('impact')}}">Impact Strategy</a>
                            <a href="{{route('reporting-publications')}}">Reporting & Publications</a>
                            <a href="{{route('webCaseStudyList')}}">Case Studies</a>
                        </div>
                    </li>
                    <li><a href="https://pearonline.com/login/" target="_blank">Investor Login</a></li>
                    {{-- <li><a href="javascript:void(0);"> <img class="logo" src="{{asset('assets/images/icons/search.svg')}}" alt="message"></a></li> --}}
                    <li class="hm-menu">
                        <a href="javascript:void(0);">
                            <img src="{{asset('assets/images/icons/hm.svg')}}" alt="message">
                        </a>
                        <div class="dropdown-menu-list">
                            <span class="tooltip-arrow"></span>
                            <a href="{{route('webNewsList')}}">News & PR</a>
                            <a href="{{route('contact-us')}}">Contact Us</a>
                        </div>
                    </li>
                </ul>
            </div>
        </header>


        @yield('content')


        <footer class="footer-section">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-4 mb-lg-0 text-md-start text-lg-start pe-5">
                        <a href="javascript:void(0);"><img class="footer-logo mb-4" src="{{asset('assets/images/footer-logo.png')}}" alt="logo"></a>
                        <!-- <p class="footer-text mb-1">
                            Aviation Connect is a leading platform for industry professionals to stay updated on aviation news, upcoming events, and job openings. We connect businesses, innovators, and experts, fostering collaboration and progress in the aerospace sector. 
                        <p> -->
                    </div>
                    <div class="col-12 col-md-12 col-lg-8">
                        <div class="row guuter-xs-newsletter">
                            <div class="col-6 col-md-4 my-3">
                                <h4 class="footer-title">BluePeak</h4>
                                <ul class="footer-link">
                                    <li><a href="{{route('overview')}}">Overview</a></li>
                                    <li><a href="{{route('people')}}">Our People</a></li>
                                    <li><a href="{{route('csr')}}">Corporate Social Responsibility</a></li>
                                    <li><a href="{{route('fund')}}">Funds</a></li>
                                    <li><a href="{{route('portfolio')}}">Portfolio</a></li>
                                    <li><a href="{{route('webNewsList')}}">News</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-md-4 my-3">
                                <h4 class="footer-title">Sustainability</h4>
                                <ul class="footer-link">
                                    <li><a href="{{route('sustainability')}}">Overview</a></li>
                                    <li><a href="{{route('esg')}}">ESG Framework</a></li>
                                    <li><a href="{{route('impact')}}">Impact Strategy</a></li>
                                    <li><a href="{{route('reporting-publications')}}">Reporting & Publications</a></li>
                                    <li><a href="{{route('webCaseStudyList')}}">Case Studies</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-md-4 my-3">
                                <h4 class="footer-title">Support</h4>
                                <ul class="footer-link">
                                    <li><a href="{{route('contact-us')}}">Contact Us</a></li>
                                    <li><a href="{{route('grievance-view')}}">Grievance Mechanism</a></li>
                                    <li><a href="javascript:void(0)" id="internal-grievance">Internal Grievance</a></li>
                                </ul>

                                <div class="mt-5">
                                    <h4 class="footer-title">Follow us on</h4>
                                    <ul class="footer-link">
                                        <li><a href="https://uk.linkedin.com/company/bluepeak-private-capital" target="_blank"><img class="me-2" src="{{asset('assets/images/icons/linkedIn.svg')}}" alt="linkdin">LinkedIn</a></li>
                                    </ul>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <hr class="line">
                <div class="copyright-section position-relative">
                   
                    <p class="copyright-text">© 2025 BluePeak Capital. All rights reserved.</p>
                    <ul class="privacy-list">
                        <li><a href="https://products.privasee.io/privacy-portal/63dcd4e051d2fa00138919ef" target="_blank">Privacy Policy</a></li>
                        {{-- <li><a href="">Terms of service</a></li> --}}
                    </ul>
                </div>
            </div>
        </footer>

    </div>


<!-- login modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog login-modal">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-wrapper">
            <div class="row">
                <form method="post" id="login-form" action="{{ route('grievance-login') }}">
                    @csrf
                    <input type="hidden" name="login_type" value="website">
                    <div class="col-12">
                        <h2 class="login-title">Login</h2>
                        <p class="login-subtext">Enter login details for Internal Grievance</p>
                    </div>
                    <div class="col-12 col-md-12 mb-3">
                        <div class="form-group">
                            <input type="text" name="email" placeholder="Username or Email Address" class="form-control" data-parsley-type="email" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 characters and Maximum 100 characters are allowed" minlength="1" maxlength="100" autocomplete="nope" data-parsley-required="true" data-parsley-required-message="Email is required" required/>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 mb-3">
                        <div class="form-group">
                            <input type="password" name="password" placeholder="Password" class="form-control"/>
                        </div>
                    </div>
                    {{-- <div class="col-12 mb-3">
                        <label class="checkbox">
                            <input type="checkbox" name="remember" value="1">
                            <span class="label-check"></span><span class="ml-2">Remember me</span>
                        </label>
                    </div> --}}
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </div>
                </form>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/common.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mousewheel/3.1.13/jquery.mousewheel.min.js"></script>
    <!-- Raphael JS (required for MapMe) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
    <!-- MapMe plugin (using Mapael) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mapael/2.2.0/js/jquery.mapael.min.js"></script>
    <!-- World map data -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mapael/2.2.0/js/maps/world_countries.min.js"></script>
    <script src="{{ asset('assets/js/matchheight.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{asset('assets/admin/js/parsley/parsley.min.js')}}"></script>
<!-- In your head or before closing body tag -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @yield('script')


    <script>
        $(document).ready(function() {
            $('#login-form').parsley();
            @yield('pagejsready')

            $('.menu-btn').on('click', function() {
                $('.mobile-menu').toggleClass('active'); // toggles class on click
                $('.menu-btn').toggleClass('active'); // toggles class on click
            });
        });

        window.addEventListener("scroll", function () {
      const header = document.querySelector(".header");
      if (window.scrollY > 100) {
        header.classList.add("active");
      } else {
        header.classList.remove("active");
      }
    });
        
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.options.timeOut = 3000;
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
        @yield('pagejsinner')
</body>
</html>