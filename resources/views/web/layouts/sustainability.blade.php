@extends('web.master')
@section('title', 'Sustainability')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Sustainability</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sustainability</li>
        </ol>
    </div>
</section>

<section class="section case_studies_sect pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="case_studies_cont">
                    <h2>Sustainability is at the heart of BluePeak’s investment philosophy.</h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section sustainability_sect pt-0">
    <div class="sustainability_title">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3>
                        <img src="{{asset('assets/images/icons/sustainability_icon.svg')}}" alt="">
                        Sustainability
                    </h3>
                </div>
            </div>
        </div>
    </div>
    <div class="sustainability_cont mt-4">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-7">             
                    <div class="sustainability_cont_left">
                        <div class="drive-wrapper">
                            <div class="drive-item">
                                <p>Our approach to sustainability is based on a multi-faceted framework, which is focused on investments and performance while engaging with all stakeholders to generate sustainable outcomes.</p>
                            </div>
                        </div>

                        <p>We consider impact and ESG to be interconnected, where ESG aims to manage risks and prevent negative outcomes that could harm people and the environment, and impact is about creating positive changes for stakeholders through our investments.</p>
                        <p>
                            We developed policies and procedures that detail how ESG and impact considerations are integrated into our investment process. This ensures that BluePeak’s activities comply with agreed ESG standards while identifying opportunities to foster</p>

                        <ul>
                            <li>
                                <strong>1. Inclusivity</strong>
                                <img src="{{asset('assets/images/case_studies/gender_equality_img.svg')}}" alt="">
                            </li>
                            <li>
                                <strong>2. Resilience</strong>
                                <img src="{{asset('assets/images/case_studies/economic_growth_img.svg')}}" alt="">
                            </li>
                            <li>
                                <strong>3. Climate Action</strong>
                                <img src="{{asset("assets/images/sdg/climate_action.svg")}}" alt="">
                            </li>
                        </ul>
                        <p>across our portfolio. It helps BluePeak to identify and manage ESG risks by conducting detailed due diligence before investing and adequately supervising investments during the life of the investment and at the exit.</p>
                        <p>Our focus is on collaborating with SMEs to enhance their market position through direct engagement with management. We assist them in achieving their objectives of creating a sustainable business while generating a lasting positive impact.</p>

                        <a href="{{asset('assets/pdfs/BluePeak-Sustainability-Report-2023.pdf')}}" target="_blank" class="btn-custom-animation-2 chnge_colr mt-3">
                            Download Sustainability Report 2023
                            <div class="arrow-box">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.002 14.149L11.002 1.99817L12.9982 1.99817L12.9989 14.1483L18.3529 8.7943L19.7647 10.206L12.0001 17.9706L4.23548 10.206L5.64723 8.7943L11.002 14.149Z" fill="#FFFFFF"></path>
                                    <rect x="4" y="20" width="16" height="2" fill="#FFFFFF"></rect>
                                </svg>
                            </div>
                        </a>


                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="sustainability_img">
                        <img src="{{asset('assets/images/sustainability/sustainability_img.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section framework_sect">
    <div class="sustainability_title no_bg mb-4 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3>
                        BluePeak Sustainability Framework
                    </h3>
                </div>
            </div>
        </div>
    </div>
    <div class="label_sect mb-4">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>Strategy</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="strategy_sect mb-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-3">
                    <div class="strategy_cont">
                        <span class="mb-3">
                            <img src="{{asset('assets/images/icons/esg_icon.svg')}}" alt="">
                        </span>
                        <h5 class="mb-2 pb-1">ESG</h5>
                        <p>Drive & support implementation of best-in-class ESG frameworks and procedures.</p>
                    </div>
                </div>
                <div class="col-12 mb-md-0 mb-3 col-lg-3">
                    <div class="strategy_cont">
                        <span class="mb-3">
                            <img src="{{asset('assets/images/icons/impact_icon.svg')}}" alt="">
                        </span>
                        <h5 class="mb-2 pb-1">Impact</h5>
                        <p>Track the positive impact of investments by defining clear measurable KPIs.</p>
                    </div>
                </div>
                <div class="col-12 mb-md-0 mb-3 col-lg-3">
                    <div class="strategy_cont">
                        <span class="mb-3">
                            <img src="{{asset('assets/images/icons/gender_icon.png')}}" alt="">
                        </span>
                        <h5 class="mb-2 pb-1">Gender</h5>
                        <p>Integrate gender considerations across all stages of its investment process using the 2x criteria.</p>
                    </div>
                </div>
                <div class="col-12 mb-md-0 mb-3 col-lg-3">
                    <div class="strategy_cont">
                        <span class="mb-3">
                            <img src="{{asset('assets/images/icons/climate_icon.svg')}}" alt="">
                        </span>
                        <h5 class="mb-2 pb-1">Climate</h5>
                        <p>Consider climate risk and resilience and drive improved resource usage and efficiency.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="label_sect bg_wid_cnge mb-4">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>Commitments</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="commitments_sect mb-5 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row justify-content-center" style="padding-top: 40px">
                        <div class="col-10 col-md-10 d-flex align-items-center commitments-head justify-content-between">
                                <div class="commitments_cont_left">
                                    <img src="{{asset('assets/images/sustainability/ifc.svg')}}" alt="" style="width:85%">
                                </div>
                                <div class="commitments_cont_right">
                                    <img src="{{asset('assets/images/sustainability/group-logo.svg')}}" alt="" style="width:85%">
                                </div>
                        </div>
                        <!-- <div class="col-12 col-md-6">
                            <div class="commitments_cont_right">
                                <div class="row align-items-center">
                                    <div class="col-12">
                                        <img src="{{asset('assets/images/sustainability/group-logo.png')}}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <!-- <div class="d-flex column-head gap-5">
                        <div class="commitments_cont_left">
                            <img src="{{asset('assets/images/sustainability/ifc.png')}}" alt="">
                        </div>
                        <div class="commitments_cont_right">
                            <div class="row align-items-center">
                                <div class="col-12 col-lg-9 mb-5 pb-2">
                                    <img src="{{asset('assets/images/sustainability/group-logo.png')}}" alt="">
                                </div>
                                <div class="col-12 col-lg-3 mb-5 pb-2">
                                    <img src="{{asset('assets/images/sustainability/sfdr_logo.svg')}}" alt="">
                                </div>
                                <div class="col-12 col-lg-6 mb-5 pb-2">
                                    <img src="{{asset('assets/images/sustainability/opim_logo.svg')}}" alt="">
                                </div>
                                <div class="col-12 col-lg-6 mb-5 pb-2">
                                    <img src="{{asset('assets/images/sustainability/pri_logo.svg')}}" alt="">
                                </div>
                                <div class="col-12 col-lg-5">   
                                    <img src="{{asset('assets/images/sustainability/2x_challenge_logo.svg')}}" alt="">
                                </div>
                                <div class="col-12 col-lg-7">
                                    <img src="{{asset('assets/images/sustainability/tcfd_logo.svg')}}" alt="">
                                </div> 
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-6 mb-4">
                <div class="commitments_blogs">
                    <span>
                        <img src="{{asset('assets/images/sustainability/img1.png')}}" alt="">
                    </span>
                    <div class="commitments_txt">
                        <p>Our ESG framework follows global best practices, ensuring risk management while creating long-term value for businesses and communities.</p>
                        <a href="{{route('esg')}}" class="btn-custom-animation">
                            ESG Framework
                            <span class="arrow-box">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 mb-4">
                <div class="commitments_blogs">
                    <span>
                        <img src="{{asset('assets/images/sustainability/img2.png')}}" alt="">
                    </span>
                    <div class="commitments_txt">
                        <p>We invest with purpose, delivering measurable social and environmental impact alongside strong financial returns.</p>
                        <a href="{{route('impact')}}" class="btn-custom-animation">
                            Impact Strategy
                            <span class="arrow-box">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="commitments_blogs">
                    <span>
                        <img src="{{asset('assets/images/sustainability/img3.png')}}" alt="">
                    </span>
                    <div class="commitments_txt">
                        <p>Explore our latest reports, insights, and ESG disclosures.</p>
                        <a href="{{route('reporting-publications')}}" class="btn-custom-animation">
                            Reports & Publications
                            <span class="arrow-box">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="commitments_blogs">
                    <span>
                        <img src="{{asset('assets/images/sustainability/img4.png')}}" alt="">
                    </span>
                    <div class="commitments_txt">
                        <p>Discover how our investments create meaningful impact through real-world examples of business transformation and sustainable development.</p>
                        <a href="{{route('webCaseStudyList')}}" class="btn-custom-animation">
                            Case Studies
                            <span class="arrow-box">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>


@endsection



@section('pagejsinner')
    

@endsection