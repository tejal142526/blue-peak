@extends('web.master')
@section('title', 'News & PR')

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp
<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">News & PR</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-0 pb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">News & PR</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mt-4">
                <div class="row @if (!$news->hasPages()) pb-4 @endif case_studies_data">
                    @forelse ($news as $item)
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
                                            @if ($item->news_tags->isNotEmpty())
                                                <a href="javascript:void(0)" class="in-portfolio">{{ \Illuminate\Support\Str::limit($item->news_tags->first()->name, 10) }}</a>
                                            @endif
                                            {{-- <a href="javascript:void(0)" class="in-portfolio">News</a> --}}
                                        </div>
    
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h4 class="w-100"><a href="{{route('newsDetails', ['id' => $item->id])}}">{{ $item->title }}</a></h4>
                                        </div>
                                        <p>{!! \Illuminate\Support\Str::limit(@$item->news_contents->first()->description, 100) !!}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <h3 class="no-case-studies">No News Found</h3>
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
        </div>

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

            @if (filled($news))
                {{-- {{ $news->withQueryString()->onEachSide(1)->links('web.pagination.default') }} --}}
                {{ $news->appends(request()->except('news_page'))->onEachSide(1)->links('web.pagination.default') }}
            @endif

        </div>
    </div>
</section>

<section class="bg-gray section pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="title-wrapper bg-transparent">
                    <h1>
                        <img src="{{asset('assets/images/icons/press-release.svg')}}" alt="">
                        Press Release
                    </h1>
                </div>
            </div>
            <div class="col-12 case_studies_data" id="press-release-container">
                    @forelse ($pressReleases as $item)
                        <div class="press-card">
                            <div class="press-img">
                                <img src='{{asset("storage/assets/images/pressRelease/$item->image")}}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                            </div>
                            <div class="press-content">
                                <h2>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y')}}</h2>
                                <h3>{{ $item->title }}</h3>
                                <p>{!! \Illuminate\Support\Str::limit($item->content, 100) !!}</p>
                                <a href="{{ $item->url }}" target="_blank" class="read-more">Read More</a>
                            </div>
                        </div>
                    @empty
                    <h3 class="no-case-studies">No Press Releases Found</h3>
                @endforelse

                {{-- <div class="press-card">
                    <div class="press-img">
                        <img src="{{asset('assets/images/press-img.png')}}" alt="">
                    </div>
                    <div class="press-content">
                        <h2>12 FEB 2025</h2>
                        <h3>BluePeak Private Capital holds first close of flagship BluePeak Private Capit...</h3>
                        <p>Walid Cherif, co-founder and Managing Director of BluePeak Private Capital, says: “I am particularly delighted and pleased to have reached this important milestone for BluePeak. It’s quite an achievement for a firm that was launched less than 2 years ago. The quality of investors who supported us and led the first close of this flagship...</p>
                        <a href="javascript:void(0)" class="read-more">Read More</a>
                    </div>
                </div> --}}

            </div>
            @if(filled($pressReleases))
                @if ($pressReleases->hasMorePages())
                    <div class="col-12 text-center">
                        <a href="javascript:void(0)" class="btn btn-primary" id="load-more-press-releases" data-next-page="{{ route('getMorePressReleases', ['page' => 2]) }}"
                            >Load more press releases</a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>


@endsection

@section('pagejsinner')
<script>

    $('.news-card').matchHeight();
    $('#load-more-press-releases').on('click', function () {
        let button = $(this);
        let nextPage = button.attr('data-next-page');

        if (!nextPage) return;

        $.get(nextPage, function (response) {
            response.data.forEach(function (item) {
                let cardHtml = `
                <div class="press-card">
                    <div class="press-img">
                        <img src="/storage/assets/images/pressRelease/${item.image}" alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                    </div>
                    <div class="press-content">
                        <h2>${formatDate(item.created_at)}</h2>
                        <h3>${item.title}</h3>
                        <p>${truncateText(item.content, 100)}</p>
                        <a href="${item.url}" target="_blank" class="read-more">Read More</a>
                    </div>
                </div>`;

                $('#press-release-container').append(cardHtml);
            });

            if (response.next_page_url) {
                button.attr('data-next-page', response.next_page_url);
            } else {
                button.hide();
            }
        });
    });
</script>

@endsection