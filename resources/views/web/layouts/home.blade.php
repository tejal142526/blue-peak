@extends('web.master')
@section('title', 'Home')

@section('content')

<section class="main-wrapper">
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp
    <!-- Slider 1: Image -->
    <div class="slider-banner-image swiper mySwiper2">
        <div class="swiper-wrapper">
        @foreach ($news as $item)
                <div class="section-home-banner swiper-slide pt-0" style="background-image: url('{{ asset('storage/assets/images/news/banner/'.$item->banner_image) }}')">
                    <div class="container position-relative">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-7">
                                <h1 class="banner-title">Backing businesses where performance meets impact</h1>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
        {{-- <div class="section-home-banner swiper-slide pt-0" style="background-image: url('{{asset('assets/images/banner-1.png')}}')">
                <div class="container position-relative">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-7">
                            <h1 class="banner-title">Unlocking scale for Afri'ca most impactful businesses.</h1>
                        </div>
                    </div>
                </div>
            </div> --}}
            {{-- <div class="section-home-banner swiper-slide pt-0" style="background-image: url('{{asset('assets/images/banner-2.png')}}')">
                <div class="container position-relative">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-7">
                            <h1 class="banner-title">Unlocking scale for Afri'ca most impactful businesses.</h1>
                        </div>
                    </div>
                </div>
            </div>--}}

            {{-- <div class="section-home-banner swiper-slide pt-0" style="background-image: url('{{asset('assets/images/banner-3.png')}}')">
                <div class="container position-relative">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-7">
                            <h1 class="banner-title">Unlocking scale for Afri'ca most impactful businesses.</h1>
                        </div>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="section-home-banner swiper-slide pt-0" style="background-image: url('{{asset('assets/images/banner-4.png')}}')">
                <div class="container position-relative">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-12 col-lg-7">
                            <h1 class="banner-title">Unlocking scale for Afri'ca most impactful businesses.</h1>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->
    </div>

    <!-- Slider 2: Content -->
    <div class="slider-banner-content swiper mySwiper">
        <div class="swiper-wrapper">
                @foreach ($news as $item)
                    <div class="swiper-slide">
                        <div class="news-content">
                            <a href='{{ route("newsDetails", ['id' => $item->id]) }}' target="_blank">{{ $item->title }}</a>
                            <span>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.0039 9.414L7.39691 18.021L5.98291 16.607L14.5889 8H7.00391V6H18.0039V17H16.0039V9.414Z" fill="#AFABAB"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                @endforeach
            {{-- <div class="swiper-slide">
                <div class="news-content">
                    <a href="javascript:void(0)">Driving Growth Through Private Credit and Climate Finance: Insights from SuperReturn 2024</a>
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0039 9.414L7.39691 18.021L5.98291 16.607L14.5889 8H7.00391V6H18.0039V17H16.0039V9.414Z" fill="#AFABAB"/>
                        </svg>
                    </span>
                </div>
            </div> --}}

            {{-- <div class="swiper-slide">
                <div class="news-content">
                    <a href="javascript:void(0)">BluePeak Wins Best Sustainable Fund Manager of the Year at SuperReturn Africa Awards</a>
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0039 9.414L7.39691 18.021L5.98291 16.607L14.5889 8H7.00391V6H18.0039V17H16.0039V9.414Z" fill="#AFABAB"/>
                        </svg>
                    </span>
                </div>
            </div> --}}

            {{-- <div class="swiper-slide">
                <div class="news-content">
                    <a href="javascript:void(0)">BluePeak Announces USD 15 Million Sustainability-Linked Investment in Sancella S.A.</a>
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0039 9.414L7.39691 18.021L5.98291 16.607L14.5889 8H7.00391V6H18.0039V17H16.0039V9.414Z" fill="#AFABAB"/>
                        </svg>
                    </span>
                </div>
            </div> --}}

            {{-- <div class="swiper-slide">
                <div class="news-content">
                    <a href="javascript:void(0)">Celebrating 5 Years of Growth at BluePeak</a>
                    <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0039 9.414L7.39691 18.021L5.98291 16.607L14.5889 8H7.00391V6H18.0039V17H16.0039V9.414Z" fill="#AFABAB"/>
                        </svg>
                    </span>
                </div>
            </div> --}}

        </div>
        <!-- <div class="swiper-scrollbar"></div> -->
    </div>

</section>

<section class="revenue-section">
    <div class="revenue-slider">
        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/assets.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>$240m+</h5>
                    <p>Total capital raised</p>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/total-revenue.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>$1.8b+</h5>
                    <p>Total revenues generated by portfolio companies</p>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/office.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>4 Offices</h5>
                    <p>London, Luxembourg, Tunis, Nairobi</p>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/country-operation.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>25+</h5>
                    <p>Countries of operation</p>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/employee.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>10,000+</h5>
                    <p>Employees across portfolio companies</p>
                </div>
            </div>
        </div>
    </div>
   
</section>

<section class="about-section">
    <div class="about-img card-about" style="background-image: url('{{asset('assets/images/about-bg.png')}}');">

    </div>
    <div class="about-content card-about">
        <div class="title-wrapper">
            <div class="">
                <div class="row">
                    <div class="col-12">
                        <h1>
                            <img src="{{asset('assets/images/icons/about-icon.svg')}}" alt="">
                            About BluePeak
                        </h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="inner-content">
            <p class="sub-text-2 mb-3 text-align-justify">BluePeak Private Capital is an asset management firm focused on delivering long-term value by providing flexible financing solutions across diverse markets.</p>
            <p class="sub-text-2 mb-3 text-align-justify">Established in 2019, BluePeak addresses critical financing gaps, supporting businesses in their growth paths.</p>
            <p class="sub-text-2 mb-3 text-align-justify">With a team of seasoned professionals, BluePeak provides customized investment strategies spanning the private capital space to meet the unique needs of portfolio companies. The approach leverages deep market insights and a disciplined investment process to drive sustainable growth and attractive returns.</p>
            <div class="drive-wrapper">
                <div class="drive-item">
                    {{-- <img src="{{asset('assets/images/icons/bluepeak.svg')}}" alt=""> --}}
                    <p class="ms-0">Our mission is to build partnerships that deliver attractive returns by supporting 
                        impactful growth across our markets.</p>
                </div>
            </div>
            <div>
                <a href="{{route('overview')}}" class="btn-custom-animation">
                    More About BluePeak
                    <span class="arrow-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0035 9.40804L7.41153 18L6 16.5885L14.591 7.99651H7.01922V6L18 6V16.9808H16.0035V9.40804Z" fill="white"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section presence-section">
    <div class="container">
        <div clas="row">
            <div class="col-12">
                <div class="title-wrapper bg-transparent">
                    <h1 class="mx-auto">
                        <img src="{{asset('assets/images/icons/presence.svg')}}" alt="">
                        Presence
                    </h1>
                </div>
            </div>
            <div class="col-12">
                <p class="sub-text mb-3 text-blue text-center">Strategic Presence in Key Growth Markets</p>
                <p class="sub-text-2 text-center">BluePeak maintains a strong presence in leading investment hubs, enabling close <br> proximity to dynamic markets and fostering meaningful partnerships.</p>
            </div>
            <div class="col-12">
                <div class="map">
                    <img src="{{asset('assets/images/map.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>



<section class="funds-section bg-gray">
    <div class="title-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="mx-auto">
                        <img src="{{asset('assets/images/icons/funds.svg')}}" alt="">
                        Funds
                    </h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-9 mx-auto text-center py-4 mt-2">
                <p class="sub-text">BluePeak invests in high-potential mid-size businesses across key markets, <br> focusing on scalable opportunities that deliver long-term value.</p>
            </div>
            
            <div class="col-12">
                <ul class="funds-list">
                    <li>
                        <img src="{{asset('assets/images/icons/flexible.png')}}" alt="">
                        Flexible Capital <br> Solutions 
                    </li>
                    <li>
                        <img src="{{asset('assets/images/icons/diversified.png')}}" alt="">
                        Diversified <br> Strategy
                    </li>

                    <li>
                        <img src="{{asset('assets/images/icons/attractive.png')}}" alt="">
                        Attractive <br> Returns
                    </li>

                    <li>
                        <img src="{{asset('assets/images/icons/positive.png')}}" alt="">
                        Positive <br>
                        Impact
                    </li>
                </ul>
            </div>

            <div class="col-12 col-md-11 mx-auto">
                <p class="text-center sub-text-2">Through a disciplined approach, we deploy flexible capital solutions that align with the unique needs of each business, while ensuring financial performance and positive impact. Our diversified investment strategy fosters resilience and creates value for both investors and the communities in which we operate.</p>
            </div>
            <div class="col-12 text-center mt-4 pt-3">
                <a href="{{route('fund')}}" class="btn-custom-animation mx-auto">
                More about our Funds
                    <span class="arrow-box">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0035 9.40804L7.41153 18L6 16.5885L14.591 7.99651H7.01922V6L18 6V16.9808H16.0035V9.40804Z" fill="white"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="sustainability-section">
    <div class="container">
        <div class="title-wrapper bg-transparent">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h1 class="text-white mx-auto">
                            <img src="{{asset('assets/images/icons/sustainability.svg')}}" alt="">
                            Sustainability
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5 sustainability-content">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 mx-auto">
                <p class="sub-text text-blue text-center">Sustainability is at the heart of BluePeak’s investment philosophy. We integrate global sustainability principles into investment decisions, prioritizing resilience, inclusivity, and climate action to ensure long-term growth that benefits businesses and communities alike.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-12 col-lg-6">
                <div class="widget-frame" style="background-image: url('{{asset('assets/images/esg-bg.png')}}');">
                    <div class="position-relative">
                        <h2><span>01.</span> ESG Framework</h2>
                        <p>ESG is embedded in every step of the BluePeak investment process. From due diligence to execution, we adhere to global ESG standards, ensuring that our investments align with environmental stewardship, social responsibility, and governance excellence.</p>
                        <div class="line"></div>
                        <h5>Our Process</h5>
                        <ul class="p-0">
                            <ul>
                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/due-diligence.png')}}" alt="">
                                        </div>
                                        Due Diligence
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/investment-execution.png')}}" alt="">
                                        </div>
                                        Investment Execution
                                    </div>
                                </li>

                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/monitoring-reporting.png')}}" alt="">
                                        </div>
                                        Monitoring & Reporting
                                    </div>
                                </li>
                            </ul>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-6">
                <div class="widget-frame" style="background-image: url('{{asset('assets/images/imact-bg.png')}}');">
                    <div class="position-relative">
                        <h2><span>02.</span> Impact</h2>
                        <p>BluePeak is committed to creating measurable, positive impact. Through our reliable impact data tracking system, we ensure that every investment contributes to social and environmental progress while delivering superior risk adjusted returns.</p>
                        <div class="line"></div>
                        <h5>Our Core Focus</h5>
                        <ul class="p-0">
                            <ul>
                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/inclusivity.png')}}" alt="">
                                        </div>
                                        Inclusivity
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/resilience.png')}}" alt="">
                                        </div>
                                        Resilience
                                    </div>
                                </li>

                                <li>
                                    <div>
                                        <div class="img">
                                            <img src="{{asset('assets/images/icons/climate-action.png')}}" alt="">
                                        </div>
                                        Climate Action
                                    </div>
                                </li>
                            </ul>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 d-flex align-items-end justify-content-end mb-2 mb-md-0">
                <a href="{{ route('sustainability') }}"  target="_blank" class="btn-custom-animation high_adjst">
                More about our Sustainability Approach
                    <span class="arrow-box">                
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0035 9.40804L7.41153 18L6 16.5885L14.591 7.99651H7.01922V6L18 6V16.9808H16.0035V9.40804Z" fill="white"/>
                        </svg>
                    </span>
                </a>
            </div>
            <div class="col-12 col-md-6 mt-2 mb-md-0">

                <a href="{{asset('assets/pdfs/BluePeak-Sustainability-Report-2023.pdf')}}" target="_blank" class="btn-custom-animation-2">
                    Download our Sustainability Report
                    <span class="arrow-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.002 14.149L11.002 1.99817L12.9982 1.99817L12.9989 14.1483L18.3529 8.7943L19.7647 10.206L12.0001 17.9706L4.23548 10.206L5.64723 8.7943L11.002 14.149Z" fill="#595959"/>
                            <rect x="4" y="20" width="16" height="2" fill="#595959"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="title-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>
                    <img src="{{asset('assets/images/icons/portfolio.svg')}}" alt="">
                    Portfolio
                </h1>
            </div>
        </div>
    </div>
</div>

<section class="section bg-gray mb-5">
    <div class="container">
        <div class="row">
            <div class="col-12 column-head d-flex align-items-center justify-content-between ps-0 mb-5">
                <p class="sub-text mobile-text">Backing resilient and defensive businesses across high-growth markets.</p>
                <a href="{{route('portfolio')}}" class="btn-custom-animation">
                    More about our Portfolio
                    <span class="arrow-box">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0035 9.40804L7.41153 18L6 16.5885L14.591 7.99651H7.01922V6L18 6V16.9808H16.0035V9.40804Z" fill="white"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
        <div class="row portfolio-slider case_studies_data">
            @forelse ($portfolio as $item)
                <div class="col-12 col-md-4">
                    <a href="{{ route('portfolioDetail', ['id' => $item->id]) }}">
                        <div class="portfolio-card">
                            <div class="portfolio-img">
                                <img src='{{ asset("storage/assets/portfolio/detailImage/$item->detail_image") }}' alt=""  onerror="this.onerror=null; this.src='{{$default_image}}'">
                            </div>
                            <div class="portfolio-content">
                                <div class="portfolio-head d-flex align-items-start justify-content-between">
                                    <ul>
                                        <li>{{ \Carbon\Carbon::parse($item->investment_date)->format('M Y') }}</li>
                                        <li>{{ $item->region }}</li>
                                        <li>{{ $item->investment_ticket }}</li>
                                    </ul>
                                    {{-- <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a> --}}
                                    @if ($item->portfolio_status == 1)
                                        <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a>
                                    @else
                                        <a href="javascript:void(0)" class="in-portfolio exited_class">Exited</a>
                                    @endif
                                </div>
    
                                <div class="d-flex align-items-center justify-content-between">
                                    <h4>{{ $item->title }}</h4>
                                    {{-- <img src="{{asset('assets/images/icons/africure.png')}}" class="company-logo" alt=""> --}}
                                    <img src='{{ asset("storage/assets/portfolio/$item->image") }}' class="company-logo" alt="">
                                </div>
                                <p>{{ $item->card_content }}</p>
                            </div>
                        </div>
                    </a>
                </div>
                
            @empty
                <h3 class="no-case-studies">No Data Found</h3>
            @endforelse

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>Apr 2022</li>
                                <li>Pan-Africa</li>
                                <li>US$ 25m</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4>Africure Pharmaceuticals</h4>
                            <img src="{{asset('assets/images/icons/africure.png')}}" class="company-logo" alt="">
                        </div>
                        <p>Boosting Africure’s local manufacturing capacity to improve access to essential and affordable medicines across Africa.</p>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>Apr 2022</li>
                                <li>Pan-Africa</li>
                                <li>US$ 25m</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4>Africure Pharmaceuticals</h4>
                            <img src="{{asset('assets/images/icons/africure.png')}}" class="company-logo" alt="">
                        </div>
                        <p>Boosting Africure’s local manufacturing capacity to improve access to essential and affordable medicines across Africa.</p>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>Apr 2022</li>
                                <li>Pan-Africa</li>
                                <li>US$ 25m</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4>Africure Pharmaceuticals</h4>
                            <img src="{{asset('assets/images/icons/africure.png')}}" class="company-logo" alt="">
                        </div>
                        <p>Boosting Africure’s local manufacturing capacity to improve access to essential and affordable medicines across Africa.</p>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>

@endsection

@section('pagejsinner')
<script>
    $('.revenue-slider').slick({
        autoplay: true,
        autoplaySpeed: 3000, // 3 seconds
        arrows: false,       // optional: hide arrows
        dots: true ,
        slidesToShow: 3,
        loop: true,
        responsive: [
            {
            breakpoint: 1024,
                settings: {
                    slidesToShow: 2
                }
            },
            {
            breakpoint: 600,
                settings: {
                    slidesToShow: 1
                }
            }
        ]         
    });

    $('.portfolio-slider').slick({
        autoplay: true,
        autoplaySpeed: 3000, // 3 seconds
        arrows: true,       // optional: hide arrows
        dots: false ,
        slidesToShow: 3,
        responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        arrows: false,
        dots: true ,
        
      }
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
        arrows: false,
        dots: true ,
        
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        arrows: false,
        dots: true ,
        
      }
    }
  ]
            
    });


    $(".revenue-card").matchHeight();
    $(".portfolio-card").matchHeight();
    $(".card-about").matchHeight();
    $(".slider-banner-content .news-content a").matchHeight();
    
</script>

<script>
    // document.addEventListener("DOMContentLoaded", function () {


    // var swiper = new Swiper(".mySwiper", {
    //   spaceBetween: 10,
    //   slidesPerView: 3.2,
    //   freeMode: true,
    //   watchSlidesProgress: true,
    // });
    // var swiper2 = new Swiper(".mySwiper2", {
    //     spaceBetween: 10,
    //     // loop: true,
    //     initialSlide: -1,

    //     navigation: {
    //         nextEl: ".swiper-button-next",
    //         prevEl: ".swiper-button-prev",
    //     },
    //     thumbs: {
    //         swiper: swiper,
    //     },
    //     scrollbar: {
    //         el: ".swiper-scrollbar",
    //         hide: true,
    //     },
    //     });
    // });
    // const slides = document.querySelectorAll('.mySwiper .swiper-slide');
    // const swiperContainer = document.querySelector('.mySwiper .swiper-wrapper');

    // // Simply append the slides back to the swiper container in the same order.
    // swiperContainer.append(...Array.from(slides)); // Appending them back in the same order

    // Step 1: Grab slides and move the first one to the end
// If you're just trying to reorder slides before init
const swiperContainer = document.querySelector('.mySwiper .swiper-wrapper');
const slides = Array.from(document.querySelectorAll('.mySwiper .swiper-slide'));
// swiperContainer.appendChild(slides[0]);

// Thumbnail swiper (no fade, no freeMode, no reverseDirection)
const swiper = new Swiper(".mySwiper", {
  spaceBetween: 10,
  slidesPerView: 3,
  
  slideToClickedSlide: true,
  watchSlidesProgress: true,
  breakpoints: {
    1100: {
    slidesPerView: 3,
    },
    1024: {
    slidesPerView: 2,
    },
    767: {
    slidesPerView: 2,
    },
    600: {
    slidesPerView: 1,
    },
    0: {
    slidesPerView: 1,
    }
}  
  
});

// Main swiper (with fade effect and loop)
const swiper2 = new Swiper(".mySwiper2", {
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  effect: 'fade',
  fadeEffect: {
    crossFade: true,
  },
  speed: 1000,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  thumbs: {
    swiper: swiper,
  },
  scrollbar: {
    el: ".swiper-scrollbar",
    hide: true,
  },
});




  </script>
@endsection