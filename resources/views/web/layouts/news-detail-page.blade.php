@extends('web.master')
@section('title', 'News Detail')
@section('meta-tags')
    <meta property="og:title" content="{{ $news->meta_title }}" />
    <meta property="og:description" content="{{ $news->meta_description }}" />
    <meta property="og:url" content="{{ Request::fullUrl() }}" />
    <meta property="og:site_name" content="BluePeak" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content='{{asset("storage/assets/images/news/$news->image")}}' />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $news->meta_title }}" />
    <meta name="twitter:description" content="{{ $news->meta_description }}" />
    <meta name="twitter:image" content="{{asset("storage/assets/images/news/$news->image")}}" />
@endsection

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp
<section class="section py-0 main-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-4 pb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('webNewsList')}}">News & PR</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ filled($news->title) ? $news->title : "-" }}</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="news-head"></div>
    <div class="news-main-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="news-wrapper">
                        <a href="{{route('webNewsList')}}"><img src="{{asset('assets/images/icons/btn-icon.svg')}}" class="icon-prev" alt=""></a>
                        <div class="news-wrapper-content w-100">
                            <p class="news-subtext text-center">{{ \Carbon\Carbon::parse($news->created_at)->format('d M Y')}}</p>
                            <h2 class="news-title text-center">{{ filled($news->title) ? $news->title : "-" }}</h2>
                            <ul class="news-list">
                                @if ($news->news_tags->isNotEmpty())
                                    @foreach ($news->news_tags as $item)
                                        <li>{{ $item->name }}</li>
                                    @endforeach
                                @endif
                                {{-- <li>News</li>
                                <li>Funds</li>
                                <li>Capital</li>
                                <li>Deals</li>
                                <li>Intelligence</li> --}}
                            </ul>
                            <img src="{{asset("storage/assets/images/news/$news->image")}}" class="news-banner-image" alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">

                            <div class="news-middle-wrapper">
                                <ul class="news-social-list">
                                    <li><a href="javascript:void(0)"><img src="{{asset('assets/images/icons/copy.svg')}}" alt="" onclick="myFunction()"></a></li>
                                    <li><a href="https://www.linkedin.com/shareArticle?mini=true&url={{ Request::fullUrl() }}" target="_blank"><img src="{{asset('assets/images/icons/linkdin-icon.svg')}}" alt=""></a></li>
                                    <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ Request::fullUrl() }}" target="_blank"><img src="{{asset('assets/images/icons/facebook-icon.svg')}}" alt=""></a></li>
                                    <li><a href="http://twitter.com/share?text={{$news->title}}&url={{ Request::fullUrl() }}" target="_blank"><img src="{{asset('assets/images/icons/x-icon.svg')}}" alt=""></a></li>
                                </ul>
                                <div class="news-content">
                                    {{-- <p>BluePeak Private Capital – an alternative asset management firm with a strong focus on impact in Africa – has invested in ieng, a pan-African provider of engineering and construction, operations and maintenance, and hybrid power solutions to Africa’s burgeoning telecom sector.</p>
                                    <p>The USD20 million growth capital supports ieng’s geographic expansion plan across the continent, enabling the company to provide innovative and cost-effective solutions to a broader range of clients and industries, solidifying its position as a leading provider of end-to-end infrastructure services and cutting-edge solutions. </p>
                                    <p>In addition, the investment advances ieng’s strategy to meet growing consumer demand for telecom infrastructure services, boosting connectivity for last-mile access and deepening the firms’ footprint by providing catalytic capital for new contracts with blue-chip clients.</p>
                                    <img src="{{asset('assets/images/news-banner-image.png')}}" class="img-fluid mb-4" alt="">
                                    <p>BluePeak’s USD20 million investment promotes UN’s Sustainable Development Goal 3 Good Health and Well-being, Goal 5 Gender Equality, Goal 7 Affordable and Clean Energy, Goal 8 Decent Work and Economic Growth, and Goal 9 Industry Innovation and Infrastructure.</p> --}}
                                    {!! @$news->news_contents->first()->description !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-gray pb-0 mt-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/press-release.svg')}}" alt="">
                        Related News
                    </h1>
                </div>
            </div>
        </div>

        <div class="row case_studies_data">
            @forelse ($relatedNews as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{route('newsDetails', ['id' => $item->id])}}">
                        <div class="portfolio-card news-card mt-0">
                            <div class="portfolio-img">
                                <img src='{{asset("storage/assets/images/news/$item->image")}}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                            </div>
                            <div class="portfolio-content">
                                <div class="portfolio-head d-flex align-items-start justify-content-between">
                                    <ul>
                                        <li>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y')}}</li>
                                    </ul>
                                    {{-- <a href="javascript:void(0)" class="in-portfolio">News</a> --}}
                                    @if ($news->news_tags->isNotEmpty())
                                        <a href="javascript:void(0)" class="in-portfolio">{{ \Illuminate\Support\Str::limit($item->news_tags->first()->name, 10) }}</a>
                                    @endif
                                </div>
    
                                <div class="d-flex align-items-center justify-content-between">
                                    <h4 class="w-100"><a href="javascript:void(0)">{{ filled($item->title) ? $item->title : "-" }}</a></h4>
                                </div>
                                <p>{!! \Illuminate\Support\Str::limit(@$item->news_contents->first()->description, 100) !!}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <h3 class="no-case-studies">No Related News Found</h3>
            @endforelse

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card news-card mt-0">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>12 FEB 2025</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">News</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="w-100"><a href="">BluePeak’s inaugural fund invests in ieng</a></h4>
                        </div>
                        <p>The USD20 million growth capital supports ieng’s geographic expansion plan across the continent, enabling the company to...</p>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card news-card mt-0">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>12 FEB 2025</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">News</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="w-100"><a href="">BluePeak’s inaugural fund invests in ieng</a></h4>
                        </div>
                        <p>The USD20 million growth capital supports ieng’s geographic expansion plan across the continent, enabling the company to...</p>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-12 col-md-4">
                <div class="portfolio-card news-card mt-0">
                    <div class="portfolio-img">
                        <img src="{{asset('assets/images/portfolio-img.png')}}" alt="">
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                            <ul>
                                <li>12 FEB 2025</li>
                            </ul>
                            <a href="javascript:void(0)" class="in-portfolio">News</a>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="w-100"><a href="">BluePeak’s inaugural fund invests in ieng</a></h4>
                        </div>
                        <p>The USD20 million growth capital supports ieng’s geographic expansion plan across the continent, enabling the company to...</p>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>

@endsection

@section('pagejsinner')
<script>
    $(".news-card").matchHeight();

    function myFunction() {
        navigator.clipboard.writeText(window.location.href);
        toastr.success("URL Copied!");
    }
</script>

@endsection