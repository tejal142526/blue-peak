@extends('web.master')
@section('title', 'Case Studies Details')

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp

<section class="main-wrapper-details">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('sustainability')}}">Sustainability</a></li>
            <li class="breadcrumb-item" aria-current="page"><a href="{{route('webCaseStudyList')}}">Case Studies</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{$caseStudies->title}}</li>
        </ol>
    </div>
</section>

<section class="section case_details_sect py-0">
    <div class="case_details_cont d-flex align-items-center">
        <div class="container">
            <div class="case_details_head d-flex gap-5 align-items-center">
                <a href="{{route('webCaseStudyList')}}">
                    <img src="{{asset('assets/images/icons/left_arrow.svg')}}" alt="">
                </a>
                <div class="case_details_txt">
                    <div class="d-flex align-items-center justify-content-between">
                        <h1>{{filled($caseStudies->title) ? $caseStudies->title :"-"}}</h1>
                        <span><img src='{{asset("storage/assets/caseStudies/caseStudyImage/$caseStudies->image")}}' alt=""></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="case_details mt-5 mb-3">
        <div class="container">
            <div class="inner_case_details">
                 <div class="row">
                        <div class="col-12 col-lg-7">
                           <div class="left_details">
                                @if(filled($caseStudies->header_data))
                                    <span class="header-span">{{$caseStudies->header_data}}</span>
                                @endif
                                <div class="mt-5 mb-4">
                                    {!! $caseStudies->content !!}
                                </div>
                                <h2 class="mt-2 pt-3"><span class="text-huge" style="color:hsl(0,0%,0%);">Investment Additionality</span></h2>

                                {{-- <div class="mt-5">
                                    <h2>Investment Intentionality</h2>
                                    <p>Our investment supports the growth ambitions of Africure to boost local medication production. This investment aims to enhance Africa’s pharmaceutical resilience and move towards a more self-sufficient future.</p>
                                </div>
                                <div class="mt-5">
                                    <h2>Investment Additionality</h2>
                                    <p>The investment contributes to the sustainable expansion of the company’s operations in Africa, by increasing access to high-quality logistics services while lowering associated emissions and boosting regional connectivity.</p>
                                </div> --}}
                           </div>
                        </div>
                        <div class="col-12 col-lg-5">
                            <?php 
                                if(strpos($caseStudies->case_study_image, '.mp4') !== false || strpos($caseStudies->case_study_image, '.webm') !== false || strpos($caseStudies->case_study_image, '.ogg') !== false) {
                                    $newClass = "no-after";
                                } else {
                                    $newClass = "";
                                }
                            ?>
                            <div class="case_studies_img position-relative d-block {{$newClass}} mb-4" id="detail-video">
                                @if(strpos($caseStudies->case_study_image, '.mp4') !== false || strpos($caseStudies->case_study_image, '.webm') !== false || strpos($caseStudies->case_study_image, '.ogg') !== false)
                                    <video controls class="w-100">
                                        <source src='{{asset("storage/assets/caseStudies/detailImage/$caseStudies->case_study_image")}}' type="video/mp4">
                                        <source src='{{asset("storage/assets/caseStudies/detailImage/$caseStudies->case_study_image")}}' type="video/webm">
                                        <source src='{{asset("storage/assets/caseStudies/detailImage/$caseStudies->case_study_image")}}' type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                    {{-- <a href="javascript:void(0)" class="play_btn">
                                        <img src="{{ asset('assets/images/icons/play_btn.svg') }}" alt="Play Video">
                                    </a> --}}
                                @else
                                    <img src='{{asset("storage/assets/caseStudies/detailImage/$caseStudies->case_study_image")}}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                                    {{-- <a href="javascript:void(0)" class="play_btn">
                                        <img src="{{ asset('assets/images/icons/play_btn.svg') }}" alt="Play Button">
                                    </a> --}}
                                @endif
                            </div>

                        </div>
                        <div class="col-12 left_details">
                            {{-- {!! $caseStudies->content2 !!} --}}
                        </div>
                 </div>
                 <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                        @if($caseStudies->is_inclusivity == 1 || $caseStudies->is_resilience == 1 || $caseStudies->is_climate_change == 1)
                            <table class="case_details_table">
                                <thead>
                                    <tr>
                                        <th>Impact Theme</th>
                                        <th>SDG</th>
                                        <th>2023-2024 Achievements</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($caseStudies->is_inclusivity == 1)
                                        <tr>
                                            <td><img src="{{asset('assets/images/icons/inclusivity_icon.svg')}}" alt="">Inclusivity</td>
                                            {{-- <td><img src="{{asset('assets/images/case_studies/gender_equality_img.svg')}}" alt=""></td> --}}
                                            @php
                                                $inclusivitySdg = explode(',', $caseStudies->inclusivity_sdg);
                                            @endphp
                                            <td>
                                                @foreach ($inclusivitySdg as $item)
                                                    @php
                                                        $inclusivityImage = $sdgs->find($item)->image;
                                                    @endphp
                                                    <img src='{{asset("assets/images/sdg/$inclusivityImage")}}' class="inclusivity-image" alt="">
                                                @endforeach
                                            </td>
                                            <td>
                                                {{-- <ul>
                                                    <li>
                                                        <strong>10%</strong>
                                                        <p>of female employees in leadership positions</p>
                                                    </li>
                                                    <li>
                                                        <strong>14%</strong>
                                                        <p>of females on the board of directors</p>
                                                    </li>
                                                    <li>
                                                        <strong>40%</strong>
                                                        <p>female FTE representation</p>
                                                    </li>
                                                </ul> --}}
                                                <div class="ck-editor-content inclusivity_content_data">
                                                    {!! $caseStudies->inclusivity_content !!}
                                                </div>
                                            </td>
                                            
                                        </tr>
                                    @endif
                                    @if($caseStudies->is_resilience == 1)
                                        <tr>
                                            <td><img src="{{asset('assets/images/icons/resilience_icon.svg')}}" alt="">Resilience</td>
                                            {{-- <td><img src="{{asset('assets/images/case_studies/good_health_img.svg')}}" alt="">
                                            <img src="{{asset('assets/images/case_studies/economic_growth_img.svg')}}" alt=""></td> --}}
                                            @php
                                                $resilienceSdg = explode(',', $caseStudies->resilience_sdg);
                                            @endphp
                                            <td>
                                                @foreach ($resilienceSdg as $item)
                                                    @php
                                                        $resilienceImage = $sdgs->find($item)->image;
                                                    @endphp
                                                    <img src='{{asset("assets/images/sdg/$resilienceImage")}}' class="inclusivity-image" alt="">
                                                @endforeach
                                            </td>
                                            <td>
                                                {{-- <ul>
                                                    <li>
                                                        <strong>15 million</strong>
                                                        <p>units of malaria drugs sold</p>
                                                    </li>
                                                    <li class="align-items-center">
                                                        <strong>272 million</strong>
                                                        <p>units of chronic disease medicines provided <br/>
                                                            <b>(17% increase vs 2023)</b></p>
                                                    </li>
                                                    <li class="align-items-center">
                                                        <strong>29</strong>
                                                        <p>diseases/conditions addressed by Africure’s drugs
                                                            <b>(up from 23 before investment)</b></p>
                                                    </li>
                                                </ul> --}}
                                                <div class="ck-editor-content inclusivity_content_data">
                                                    {!! $caseStudies->resilience_content !!}
                                                </div>
                                            </td>
                                            
                                        </tr>
                                    @endif
                                    @if($caseStudies->is_climate_change == 1)
                                        <tr>
                                            <td><img class="climate-change" src="{{asset('assets/images/icons/climate_icon.svg')}}" alt="">Climate Change</td>
                                            {{-- <td><img src="{{asset('assets/images/case_studies/good_health_img.svg')}}" alt="">
                                            <img src="{{asset('assets/images/case_studies/economic_growth_img.svg')}}" alt=""></td> --}}

                                            @php
                                                $climageSdg = explode(',', $caseStudies->climate_sdg);
                                            @endphp
                                            <td>
                                                @foreach ($climageSdg as $item)
                                                    @php
                                                        $climateImage = $sdgs->find($item)->image;
                                                    @endphp
                                                    <img src='{{asset("assets/images/sdg/$climateImage")}}' class="inclusivity-image" alt="">
                                                @endforeach
                                            </td>
                                            <td>
                                                {{-- <ul>
                                                    <li>
                                                        <strong>15 million</strong>
                                                        <p>units of malaria drugs sold</p>
                                                    </li>
                                                    <li class="align-items-center">
                                                        <strong>272 million</strong>
                                                        <p>units of chronic disease medicines provided <br/>
                                                            <b>(17% increase vs 2023)</b></p>
                                                    </li>
                                                    <li class="align-items-center">
                                                        <strong>29</strong>
                                                        <p>diseases/conditions addressed by Africure’s drugs
                                                            <b>(up from 23 before investment)</b></p>
                                                    </li>
                                                </ul> --}}
                                                <div class="ck-editor-content inclusivity_content_data">
                                                    {!! $caseStudies->climage_change_content !!}
                                                </div>

                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        @endif
                        </div>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col-12 mb-4 column-head mt-4 mt-md-5 d-flex align-items-center gap-4">
                        <a href="{{$caseStudies->website_link ?? "javascript:void(0)"}}" target="_blank" class="btn-custom-animation">
                        Visit Website
                            <span class="arrow-box">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.63336 12.1959L4.74789 14.0813C3.96621 14.863 2.70035 14.863 1.91933 14.0815C1.13815 13.3003 1.13815 12.0343 1.91917 11.2533L5.69077 7.4817C6.47179 6.70065 7.73778 6.70065 8.5188 7.4817C8.77916 7.74207 9.20131 7.74207 9.46167 7.4817C9.72203 7.22134 9.72203 6.79919 9.46167 6.53883C8.1599 5.23706 6.04966 5.23706 4.74789 6.53883L0.97633 10.3104C-0.325443 11.6122 -0.325443 13.7224 0.97633 15.0242C2.27795 16.3266 4.38834 16.3266 5.6908 15.0242L7.57626 13.1387C7.83663 12.8783 7.83663 12.4562 7.57626 12.1958C7.3159 11.9355 6.89372 11.9355 6.63336 12.1959Z" fill="white"/>
                                    <path d="M15.0241 0.97633C13.7223 -0.325443 11.6114 -0.325443 10.3097 0.97633L8.0475 3.23848C7.78714 3.49884 7.78714 3.92099 8.0475 4.18135C8.30787 4.44171 8.73002 4.44171 8.99038 4.18135L11.2525 1.9192C12.0335 1.13815 13.3002 1.13815 14.0812 1.9192C14.8623 2.70022 14.8623 3.96621 14.0812 4.74723L9.93297 8.89554C9.15192 9.67659 7.88596 9.67659 7.10494 8.89554C6.84458 8.63518 6.42243 8.63518 6.16207 8.89554C5.90171 9.1559 5.90171 9.57805 6.16207 9.83841C7.46384 11.1402 9.57407 11.1402 10.8758 9.83841L15.0241 5.69014C16.3259 4.38837 16.3259 2.2781 15.0241 0.97633Z" fill="white"/>
                                </svg>

                            </span>
                        </a>

                       @if ($caseStudies->has_portfolio)
                       <?php 
                            if(filled($caseStudies->portfolio_id)) {
                                $url = route("portfolioDetail",["id" => "$caseStudies->portfolio_id"]);
                            } else {
                                $url = "javascript:void(0)";
                            }
                        ?>
                        <a href="{{ $url }}" class="btn-custom-animation-2">
                            View details
                            <span class="arrow-box">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="#595959"/>
                                </svg>

                            </span>
                        </a>
                       @endif
                    </div>
                 </div>
            </div>
        </div>
    </div>
</section>

@endsection



@section('pagejsinner')


@endsection