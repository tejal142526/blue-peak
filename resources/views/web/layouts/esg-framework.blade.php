@extends('web.master')
@section('title', 'ESG Framework')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">ESG Framework</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('sustainability')}}">Sustainability</a></li>
            <li class="breadcrumb-item active" aria-current="page">ESG Framework</li>
        </ol>
    </div>
</section>

<section class="section case_studies_sect pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="case_studies_cont">
                    <h2>BluePeak's ESG standards align with global best practices and <br/>adapt iteratively to directives, rooted in the IFC Sustainability <br/>Framework and other leading benchmarks.</h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section esg_sect pt-0">
    <div class="esg_title">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3>
                        Our ESG Approach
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
                        
                        <p>ESG considerations are integrated into every phase of our investment process-due diligence, post-investment monitoring, and exit. We focus on identifying and mitigating key ESG risks, while creating value by incorporating relevant factors throughout the investment lifecycle.
                        </p>

                        <ul class="esg_blog_sect mb-4">
                            <li>
                                <div class="esg_cont">
                                    <span><img src="{{asset('assets/images/icons/esg_icon1.svg')}}" alt=""></span>
                                    <strong>Compliance/ KYC</strong>
                                </div>
                            </li>
                            <li>
                                 <div class="esg_cont">
                                    <span><img src="{{asset('assets/images/icons/esg_icon2.svg')}}" alt=""></span>
                                    <strong>Anti-corruption</strong>
                                </div>
                            </li>
                            <li>
                                <div class="esg_cont">
                                    <span><img src="{{asset('assets/images/icons/esg_icon3.svg')}}" alt=""></span>
                                    <strong>E&S Policies and Procedures</strong>
                                </div>
                            </li>
                            <li>
                                <div class="esg_cont">
                                    <span><img src="{{asset('assets/images/icons/esg_icon4.svg')}}" alt=""></span>
                                    <strong>IFC Performance Standards</strong>
                                </div>
                            </li>
                        </ul>

                        <p>
                           During due diligence, ESG risks are thoroughly assessed. When compliance cannot be demonstrated, we work with our partners to develop action plans to address these issues before moving forward with the investment. Post-investment, we ensure ongoing monitoring with regular reporting on action plan progress and adherence to ESG principles and covenants.
                        </p>
                        <p>
                            BluePeak takes an active, hands-on approach with portfolio companies, striving to act as a partner to ensure timely access to ESG updates and facilitating corrective action when necessary.
                        </p>

                        <a href="{{asset('assets/pdfs/BluePeak-ESG-Policy.pdf')}}" target="_blank" class="btn-custom-animation-2 chnge_colr mt-2">
                            Read our ESG Policy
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
                    <div class="esg_img">
                        <img src="{{asset('assets/images/esg_img.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('pagejsinner')
    

@endsection