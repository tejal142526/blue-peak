@extends('web.master')
@section('title', 'Fund')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">BluePeak Private Capital Fund II SCSp</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0 fund-section" style="background-image: url('{{asset('assets/images/fund-bg.png')}}');">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">BluePeak Private Capital Fund II SCSp</li>
                </ol>
            </div>
        </div>
        <div class="fund-wrapper">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h5 class="fund-sub-text">BluePeak Private Capital Fund II SCSp is a 2025 vintage Africa-focused fund backed by leading institutional investors.</h5>
                </div>
                <div class="col-12 col-md-6">
                    <p class="fund-text" style="text-align: justify;">BluePeak Private Capital’s flagship fund, BluePeak Private Capital Fund II SCSp is an impact-driven private capital fund that seeks to provide its investors with superior risk-adjusted returns and downside protection by investing in scalable businesses operating in Africa across several sectors through privately negotiated structured debt-like and equity instruments.</p>
                </div>
                <div class="col-12">
                    <div class="fund-slider">
                        <div class="fund-text">
                            <h2>Vintage <span>2025</span></h2>
                        </div>
                        {{-- <div class="fund-text">
                            <h2>7</h2>
                            <p>Portfolio Companies</p>
                        </div> --}}
                        {{-- <div class="fund-text">
                            <h2>1</h2>
                            <p>Exit</p>
                        </div> --}}
                        {{-- <div class="fund-text">
                            <h2>7</h2>
                            <p>Industries</p>
                        </div> --}}
                        {{-- <div class="fund-text">
                            <h2>25<span>+</span></h2>
                            <p>Countries</p>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
</section>

<div class="row">
    <div class="col-12 mb-4">
    <a href="{{route('portfolio', ['funds' => 2])}}" class="btn-custom-animation mx-auto">
        More about our Portfolio
        <span class="arrow-box">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"/>
            </svg>
        </span>
    </a>
    </div>
</div>


@endsection

@section('pagejsinner')


<script>
  $('.fund-slider').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: false,
  dots: false,
  vertical: true,
  verticalSwiping: true,
  autoplay: true,
  autoplaySpeed: 2000, // time between slides
  speed: 1000, // animation duration for smooth transition
  cssEase: 'ease-in-out' // easing for smoothness
});
  </script>
@endsection