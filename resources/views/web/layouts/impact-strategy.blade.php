@extends('web.master')
@section('title', 'Impact Strategy')

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp
<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Impact Strategy</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('sustainability')}}">Sustainability</a></li>
            <li class="breadcrumb-item active" aria-current="page">Impact Strategy</li>
        </ol>
    </div>
</section>

<section class="section case_studies_sect pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="case_studies_cont">
                    <h2>Our impact approach centers on contributions to SDG 5, 8, and 13, <br/>fostering sustainable outcomes. Three pillars address key <br/>challenges and align with the UN’s global agenda.</h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section impact_strategy_sect">
                <div class="impact_strategy_cont">
                    <div class="container">
                        <p>We aim to invest in companies that support our core impact objectives around:</p>
                    </div>

                    <div class="container">
                        <div class="slider slider-nav">
                            <div>
                                <div class="impact_strategy_blog">
                                    <span>
                                        <img src="{{asset('assets/images/impact_strategy/img1.png')}}" alt="">
                                    </span>
                                    <div class="btn_sect red_colr">
                                        Inclusivity
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="impact_strategy_blog">
                                    <span>
                                        <img src="{{asset('assets/images/impact_strategy/img2.png')}}" alt="">
                                    </span>
                                    <div class="btn_sect dark_colr">
                                        Resilience
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="impact_strategy_blog">
                                    <span>
                                        <img src="{{asset('assets/images/impact_strategy/img3.png')}}" alt="">
                                    </span>
                                    <div class="btn_sect green_colr">
                                        Climate Change
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="slider slider-for mt-4 pt-2">
                        <div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="impact_strategy_txt">
                                            <h3>Inclusivity</h3>
                                            <div class="d-flex column-head gap-5 mt-5">
                                                <span>
                                                    <img src="{{asset('assets/images/case_studies/gender_equality_img.svg')}}" alt="">
                                                </span>
                                                <div class="impact_strategy_right">
                                                    <div class="mb-4 pb-3">
                                                        <h5>Impact Strategy</h5>
                                                        <p>Maximise economic participation for women and reduce inequalities, including by providing access to high-quality, affordable goods and services.</p>
                                                    </div>
                                                    <div class="mb-4 pb-3">
                                                        <h5>What do we strive for?</h5>
                                                        <p>At BluePeak, we are convinced that gender equality in our team and portfolio companies’ teams is a driver of improved performance, through better representation of the communities we serve. We have managed to drive gender equality by working closely with management teams to build inclusive workplaces.</p>
                                                    </div>
                                                    <div>
                                                        <h5>2X Challenge</h5>
                                                        <div class="d-flex column-head gap-4 align-items-center">
                                                            <p>In March 2022, we decided to go a step further and to mark our intentionality on equality, and signed up for the 2X Challenge.</p>
                                                            <img class="challenge_img" src="{{asset('assets/images/sustainability/2x_challenge_logo.svg')}}" alt="">
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="impact_strategy_txt">
                                            <h3>Resilience</h3>
                                            <div class="d-flex column-head gap-5 mt-5">
                                                <span>
                                                    <img src="{{asset('assets/images/case_studies/economic_growth_img.svg')}}" alt="">
                                                </span>
                                                <div class="impact_strategy_right">
                                                    <div class="mb-4 pb-3">
                                                        <h5>Impact Strategy</h5>
                                                        <p>Enable new & growing businesses to flourish, supporting them to embrace digital innovation, strengthen local manufacturing capacity, and improve job quality - driving an increase of productivity for the African economy.</p>
                                                    </div>
                                                    <div class="mb-4 pb-3">
                                                        <h5>What do we strive for?</h5>
                                                        <p>Through our partnerships, we aim to foster resilience and drive economic growth across the continent. Our approach to resilience is driven by the potential to invest across a variety of industries, which promote fundamental qualities to build sustainable and inclusive growth.</p>
                                                    </div>
                                                    

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="impact_strategy_txt">
                                            <h3>Climate Action</h3>
                                            <div class="d-flex column-head gap-5 mt-5">
                                                <span>
                                                    <img src="{{asset('assets/images/icons/climate_action_img.svg')}}" alt="">
                                                </span>
                                                <div class="impact_strategy_right">
                                                    <div class="mb-4 pb-3">
                                                        <h5>Impact Strategy</h5>
                                                        <p>Invest in innovative and scalable solutions that directly reduce greenhouse gas emissions, while promoting responsible consumption and production methods.</p>
                                                    </div>
                                                    <div class="mb-4 pb-3">
                                                        <h5>What do we strive for?</h5>
                                                        <p>Climate forms an integral part of our impact strategy, and we are working on strengthening our policies and reporting procedures to better assess physical and transition risks while supporting the portfolio companies in identifying opportunities to reduce their CO² intensity during the life of the investment.</p>
                                                    </div>
                                                    <a href="{{asset('assets/pdfs/BluePeak - Climate Change Policy.pdf')}}" target="_blank" class="btn-custom-animation-2 chnge_colr mt-3">
                                                        Climate Policy
                                                        <div class="arrow-box">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M11.002 14.149L11.002 1.99817L12.9982 1.99817L12.9989 14.1483L18.3529 8.7943L19.7647 10.206L12.0001 17.9706L4.23548 10.206L5.64723 8.7943L11.002 14.149Z" fill="#FFFFFF"></path>
                                                                <rect x="4" y="20" width="16" height="2" fill="#FFFFFF"></rect>
                                                            </svg>
                                                        </div>
                                                    </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    

                </div>
</section>

<section class="section disclosure_sect">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-5 column-head justify-content-center align-items-center">
                    <span>
                        <img src="{{asset('assets/images/sustainability/opim_logo.svg')}}" alt="">
                    </span>
                    <a href="{{asset('assets/pdfs/2024-Disclosure-Statement.pdf')}}" target="_blank" class="btn-custom-animation-2 chnge_colr">
                        Disclosure Statement
                        <div class="arrow-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.002 14.149L11.002 1.99817L12.9982 1.99817L12.9989 14.1483L18.3529 8.7943L19.7647 10.206L12.0001 17.9706L4.23548 10.206L5.64723 8.7943L11.002 14.149Z" fill="#FFFFFF"></path>
                                <rect x="4" y="20" width="16" height="2" fill="#FFFFFF"></rect>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section case_studies_sect py-0">
    <div class="case_studies_bg pt-5 pb-3">
        <div class="container">
            <h2>
                <img src="{{asset('assets/images/icons/case_studies_icon.png')}}" alt="">
                Case Studies
            </h2>
             <div class="row mt-5 portfolio-slider mb-0 case_studies_data">
                @forelse ($caseStudy as $item)
                    <div class="col-12 col-lg-4 mb-5 case_study_matchheight">
                        <a href='{{route("webCaseStudyDetail", ["id" => $item->id])}}' class="case_studies_blogs">
                            <div class="case_studies_img position-relative d-block">
                                <img src='{{asset("storage/assets/caseStudies/card/$item->card_image")}}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                                <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>

                            </div>
                            <div class="case_studies_txt">
                                <h3>{{ filled($item->title) ? $item->title : "-" }}</h3>
                                <p>{{ filled($item->card_content) ? $item->card_content : "-" }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <h3 class="no-case-studies">No Case studies found</h3>
                @endforelse
                        {{-- <div class="col-12 col-lg-4 mb-5">
                            <a href="javascript:void(0)" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img2.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>
                                </div>
                                <div class="case_studies_txt">
                                    
                                    <h3>Watu Credit</h3>
                                    <p>Leading the transition to clean mobility while fostering financial inclusion in East Africa</p>
                                </div>
                            </a>
                        </div> --}}
                        {{-- <div class="col-12 col-lg-4 mb-5">
                             <a href="" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img3.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>
                                </div>
                                <div class="case_studies_txt">
                                    
                                    <h3>Africure Pharmaceuticals</h3>
                                    <p>Accelerating Africa’s self-reliance and boosting access to affordable medicines</p>
                                </div>
                            </a>
                        </div> --}}
             </div>
        </div>
    </div>
</section>

@endsection

@section('pagejsinner')
   
    <script>

        $(document).ready(function() {

            $(".case_study_matchheight").matchHeight();
            $('.slider-for').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: true, // Enable fade effect
                asNavFor: '.slider-nav'
            });

            $('.slider-nav').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                asNavFor: '.slider-for',
                dots: true,
                centerMode: true,
                focusOnSelect: true,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: 1,
                            dots: true,
                            arrows: false
                        }
                    }
                ]
            });

            $('.portfolio-slider').slick({
                autoplay: true,
                autoplaySpeed: 3000, // 3 seconds
                arrows: true,       // optional: hide arrows
                dots: true ,
                slidesToShow: 3,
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
  
        });

        $(".case_studies_blogs").matchHeight();
   
    </script>

@endsection