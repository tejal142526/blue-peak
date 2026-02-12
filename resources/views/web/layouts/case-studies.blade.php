@extends('web.master')
@section('title', 'Case Studies')

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Case Studies</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('sustainability')}}">Sustainability</a></li>
            <li class="breadcrumb-item active" aria-current="page">Case Studies</li>
        </ol>
    </div>
</section>

<section class="section case_studies_sect py-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="case_studies_cont">
                    {{-- <h2>Our portfolio companies embody what’s possible when <br/> sustainability meets innovation. <br/> Here are some of the stories we’re proud to share.</h2> --}}
                    <h2>Beyond our three core investment themes, we also seek to identify additional impact themes specific to each investee company.<br/> Here are some of the stories we’re proud to share.</h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section case_studies_sect pb-0">
    <div class="case_studies_bg pt-5">
        <div class="container">
             <div class="row @if (!$caseStudies->hasPages()) pb-4 @endif case_studies_data">
                @forelse ($caseStudies as $item)
                    <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
                        <a href="{{route('webCaseStudyDetail', ['id' => $item->id])}}" class="case_studies_blogs">
                            <div class="case_studies_img position-relative d-block">
                                <img src='{{asset("storage/assets/caseStudies/card/$item->card_image")}}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                                <div class="arrow"><img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""></div>
                            </div>
                            <div class="case_studies_txt">
                                <h3>{{$item->title}}</h3>
                                <p>{{$item->card_content}}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <h3 class="no-case-studies">No Case Study Found</h3>
                @endforelse
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
                            <a href="javascript:void(0)" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img1.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>

                                </div>
                                <div class="case_studies_txt">
                                    <h3>Prime Logistics</h3>
                                    <p>Increasing access to high-quality logistics services while lowering associated emissions</p>
                                </div>
                            </a>
                        </div> --}}
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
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
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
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
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
                             <a href="javascript:void(0)" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img4.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>
                                </div>
                                <div class="case_studies_txt">
                                    
                                    <h3>Teyliom Finance</h3>
                                    <p>Fostering financial inclusion in Francophone West Africa.</p>
                                </div>
                            </a>
                        </div> --}}
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
                             <a href="javascript:void(0)" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img5.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>
                                </div>
                                <div class="case_studies_txt">
                                    
                                    <h3>Grit Real Estate</h3>
                                    <p>Catalyzing the growth of light industrials in Africa.</p>
                                </div>
                            </a>
                        </div> --}}
                        {{-- <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-5">
                             <a href="javascript:void(0)" class="case_studies_blogs">
                                <div class="case_studies_img position-relative d-block">
                                    <img src="{{asset('assets/images/case_studies/case-studies_img6.jpeg')}}" alt="">
                                    <div class="arrow"> <img src="{{asset('assets/images/icons/arrow_effect.svg')}}" alt=""> </div>

                                </div>
                                <div class="case_studies_txt">
                                    
                                    <h3>iENG</h3>
                                    <p>Bridging africa’s digital divide by enabling greener communication.</p>
                                </div>
                            </a>
                        </div> --}}
             </div>
        </div>
    </div>
    <div class="">
       <div class="row">
            {{-- <div class="col-12 pb-5">
                <ul class="pagination mt-0 pt-3">
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.8388 17.8146C14.13 18.0873 14.5722 18.0554 14.8268 17.7437C15.0811 17.4317 15.0514 16.9579 14.7604 16.6852L9.76265 12.0001L14.7607 7.31479C15.0519 7.04206 15.0813 6.56828 14.8271 6.25654C14.5725 5.94454 14.1303 5.91267 13.8391 6.18541L8.23917 11.4354C8.08716 11.5777 8 11.7837 8 12.0001C8 12.2166 8.08716 12.4223 8.23917 12.5648L13.8388 17.8146Z" fill="#53585C"/>
                            </svg>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.1612 6.18543C9.86996 5.9127 9.42776 5.94456 9.1732 6.2563C8.91891 6.5683 8.94864 7.04208 9.2396 7.31481L14.2374 11.9999L9.23934 16.6852C8.94813 16.9579 8.91865 17.4317 9.17295 17.7435C9.4275 18.0555 9.8697 18.0873 10.1609 17.8146L15.7608 12.5646C15.9128 12.4223 16 12.2163 16 11.9999C16 11.7834 15.9128 11.5777 15.7608 11.4352L10.1612 6.18543Z" fill="#53585C"/>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div> --}}
            @if (filled($caseStudies))
                {{ $caseStudies->withQueryString()->onEachSide(1)->links('web.pagination.default') }}
            @endif
        </div>
    </div>
</section>

@endsection



@section('pagejsinner')
    

@endsection