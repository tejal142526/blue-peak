@extends('web.master')
@section('title', 'CSR')

@section('content')

<section class="main-wrapper">

</section>

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Corporate Social Responsibility</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route("home")}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">BluePeak</a></li>
            <li class="breadcrumb-item active" aria-current="page">Corporate Social Responsibility</li>
        </ol>
    </div>
</section>

<section class="section focus_area_sect pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="focus_area_cont">
                    <h2>
                        <img src="{{asset('assets/images/icons/focus_icon.png')}}" alt="">
                        Our 3 Focus Areas
                    </h2>

                    <div class="row my-4 py-4">
                        <div class="col-12 col-lg-4 mb-4 mb-md-0">
                            <div class="focus_area_blogs">
                                <span>
                                    <img src="{{asset('assets/images/csr/csr_img1.png')}}" alt="">
                                    <div class="focus_area_blogs_img d-flex gap-5">
                                        <img src="{{asset('assets/images/csr/gender_equality_img.svg')}}" alt="">
                                        <img src="{{asset('assets/images/csr/inequalities_img.svg')}}" alt="">
                                    </div>
                                </span>
                                <div class="focus_area_txt">
                                    <div class="focus_area_details">Women empowerment</div>
                                    <p>Promote gender equality and empower women</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4 mb-4 mb-md-0">
                            <div class="focus_area_blogs">
                                <span>
                                    <img src="{{asset('assets/images/csr/csr_img2.png')}}" alt="">
                                    <div class="focus_area_blogs_img d-flex gap-5">
                                        <img src="{{asset('assets/images/csr/no_poverty_img.svg')}}" alt="">
                                        <img src="{{asset('assets/images/csr/economic_growth_img.svg')}}" alt="">
                                    </div>
                                </span>
                                <div class="focus_area_txt">
                                    <div class="focus_area_details">Livelihoods enhancements</div>
                                    <p>Improve wellbeing & alleviate poverty</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="focus_area_blogs">
                                <span>
                                    <img src="{{asset('assets/images/csr/csr_img3.png')}}" alt="">
                                    <div class="focus_area_blogs_img d-flex gap-5">
                                        <img src="{{asset('assets/images/csr/climate_action_img.svg')}}" alt="">
                                    </div>
                                </span>
                                <div class="focus_area_txt">
                                    <div class="focus_area_details">Environmental sustainability</div>
                                    <p>Support environmental sustainability, ecological balance, & conservation of natural resources</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{asset('assets/pdfs/CSR-Policy.pdf')}}" target="_blank" class="btn-custom-animation-2 bg_chnge">
                    Corporate Social Responsibility Policy
                    <span class="arrow-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.002 14.149L11.002 1.99817L12.9982 1.99817L12.9989 14.1483L18.3529 8.7943L19.7647 10.206L12.0001 17.9706L4.23548 10.206L5.64723 8.7943L11.002 14.149Z" fill="#FFFFFF"/>
                            <rect x="4" y="20" width="16" height="2" fill="#FFFFFF"/>
                        </svg>
                    </span>
                </a>

                </div>
            </div>
        </div>
    </div>
</section>


<section class="section py-0">
    <div class="row">
        <div class="col-12">
            <div class="accordion-container">
                <div class="set mb-3">
                    <a href="javascript:void(0)" class="active">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <span class="d-flex gap-5">
                                        <i class="fa fa-plus"></i> Enhance access to medical <br/>services across Africa 
                                    </span>
                                </div>
                            </div>
                            
                        </div>  
                    </a>
                    <div class="content" style="display: block;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="accordion_cont">
                                        <div class="d-flex column-head align-items-center justify-content-between pb-5">
                                            <div>
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('assets/images/csr/blue_peak_logo_blue.svg')}}" alt="">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('assets/images/csr/africare_logo.svg')}}" alt="">
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <span>
                                                    <img src="{{asset('assets/images/csr/medical_service_img.png')}}" alt="">
                                                </span>
                                            </div>
                                        </div>
                                        <p>In June 2023, we committed to our first CSR initiative by providing support to Africare, that addresses various healthcare challenges to enhance access to medical services across Africa.</p>
                                        <p>Our funding is supporting Africare’s develop and implement an expanded cervical cancer screening and management across Ghana.</p>
                                        <p>Sub-Saharan Africa has the highest rates of cervical cancer in the world, largely attributed to low cervical cancer screening coverage. Cervical cancer is the most common cause of death among women in 21 of the 48 countries across the region.</p>
                                        <p>Considering that Sub-Saharan Africa carries the highest burden of cervical cancer, ways to increase accessibility and use of preventive services are urgently required. According to <strong>WHO,</strong> preliminary mitigations through an early screening that detects pre-cancer and early cancer lesions via colposcopy and ablative procedures can significantly help in reducing death rates.</p>

                                        <div class="row mt-3 mb-4">
                                            <div class="col-12 col-lg-6 mb-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/cancer_icon.svg')}}" alt="">
                                                    <p><b>Cervical cancer</b> is the most common cause of death among women in</p>
                                                    <strong>21</strong>
                                                    <p>out of 48 countries across the region</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 mb-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/equipment_icon.svg')}}" alt="">
                                                    <strong>5</strong>
                                                    <p>new screening and treatment rooms equipped with modern equipment for the diagnosis and management of cervical cancer</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/woman_icon.svg')}}" alt="">
                                                    <strong>1040</strong>
                                                    <p>women benefited from screening</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/mid_wives_icon.svg')}}" alt="">
                                                    <strong>13</strong>
                                                    <p>mid-wives and nurses have been trained to screen and counsel patients</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/screening_sites_icon.svg')}}" alt="">
                                                    <strong>6</strong>
                                                    <p>screening sites in rural health centers across Northern Ghana</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="set">
                    <a href="javascript:void(0)">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <span class="d-flex gap-5">
                                        <i class="fa fa-plus"></i> CSR Initiative 2
                                    </span>
                                </div>
                            </div>
                            
                        </div>  
                    </a>
                    <div class="content">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="accordion_cont">
                                        <div class="d-flex column-head align-items-center justify-content-between pb-5">
                                            <div>
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('assets/images/csr/blue_peak_logo_blue.svg')}}" alt="">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('assets/images/csr/africare_logo.svg')}}" alt="">
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <span>
                                                    <img src="{{asset('assets/images/csr/medical_service_img.png')}}" alt="">
                                                </span>
                                            </div>
                                        </div>
                                        <p>In June 2023, we committed to our first CSR initiative by providing support to Africare, that addresses various healthcare challenges to enhance access to medical services across Africa.</p>
                                        <p>Our funding is supporting Africare’s develop and implement an expanded cervical cancer screening and management across Ghana.</p>
                                        <p>Sub-Saharan Africa has the highest rates of cervical cancer in the world, largely attributed to low cervical cancer screening coverage. Cervical cancer is the most common cause of death among women in 21 of the 48 countries across the region.</p>
                                        <p>Considering that Sub-Saharan Africa carries the highest burden of cervical cancer, ways to increase accessibility and use of preventive services are urgently required. According to <strong>WHO,</strong> preliminary mitigations through an early screening that detects pre-cancer and early cancer lesions via colposcopy and ablative procedures can significantly help in reducing death rates.</p>

                                        <div class="row mt-3 mb-4">
                                            <div class="col-12 col-lg-6 mb-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/cancer_icon.svg')}}" alt="">
                                                    <p><b>Cervical cancer</b> is the most common cause of death among women in</p>
                                                    <strong>21</strong>
                                                    <p>out of 48 countries across the region</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 mb-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/equipment_icon.svg')}}" alt="">
                                                    <strong>5</strong>
                                                    <p>new screening and treatment rooms equipped with modern equipment for the diagnosis and management of cervical cancer</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/woman_icon.svg')}}" alt="">
                                                    <strong>1040</strong>
                                                    <p>women benefited from screening</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/mid_wives_icon.svg')}}" alt="">
                                                    <strong>13</strong>
                                                    <p>mid-wives and nurses have been trained to screen and counsel patients</p>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4">
                                                <div class="medical_service_txt">
                                                    <img src="{{asset('assets/images/icons/screening_sites_icon.svg')}}" alt="">
                                                    <strong>6</strong>
                                                    <p>screening sites in rural health centers across Northern Ghana</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                
            </div>
        </div>
    </div>
</section>



@endsection



@section('pagejsinner')
    
<script>

$(document).ready(function() {
  $(".set:first-child > a").addClass("active");
  $(".set:first-child > a i").removeClass("fa-plus").addClass("fa-minus");
  $(".set:first-child .content").slideDown(0); 

  $(".set > a").on("click", function() {
    if ($(this).hasClass("active")) {
      $(this).removeClass("active");
      $(this).siblings(".content").slideUp(200);
      $(this).find("i").removeClass("fa-minus").addClass("fa-plus");
    } else {
      $(".set > a").removeClass("active");
      $(".set > a i").removeClass("fa-minus").addClass("fa-plus");
      $(".content").slideUp(200);

      $(this).addClass("active");
      $(this).find("i").removeClass("fa-plus").addClass("fa-minus");
      $(this).siblings(".content").slideDown(200);
    }
  });
});



</script>



@endsection