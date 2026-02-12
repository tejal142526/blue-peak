@extends('web.master')
@section('title', 'Portfolio')

@section('content')
@php
    $default_image = asset('assets/images/no_image_available.jpg');
@endphp
<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Portfolio</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    {{-- <li class="breadcrumb-item" aria-current="page"><a href="">BluePeak</a></li> --}}
                    <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
                </ol>
            </div>

            <div class="col-12 mb-4">
                <p class="sub-text-title text-blue">BluePeak builds trusted, long-term partnerships with portfolio companies, offering strategic and operational support across cycles to ensure sustainable growth and resilience.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray section pb-0">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="portfoilo-select-wrapper">
                    <select class="form-control custom-select" id="industriesFilter">
                        <option value="all">All Industries</option>
                        {{-- <option>1</option> --}}
                        @foreach ($industries as $item)
                            <option value="{{ $item->id }}" {{ request('industries') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>

                    <select class="form-control custom-select" id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="1" {{ request('status') == 1 ? 'selected' : '' }}>In Portfolio</option>
                        <option value="2" {{ request('status') == 2 ? 'selected' : '' }}>Exited</option>
                    </select>

                    <select class="form-control custom-select" id="fundsFilter">
                        <option value="all">All Funds</option>
                        {{-- <option>1</option> --}}
                        @foreach ($funds as $item)
                            <option value="{{ $item->id }}" {{ request('funds') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12">
                <div class="row @if (!$portfolio->hasPages()) pb-4 @endif case_studies_data">
                    @forelse ($portfolio as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('portfolioDetail', ['id' => $item->id]) }}">
                                <div class="portfolio-card">
                                    <div class="portfolio-img">
                                        <img src='{{ asset("storage/assets/portfolio/detailImage/$item->detail_image") }}' alt="" onerror="this.onerror=null; this.src='{{$default_image}}'">
                                    </div>
                                    <div class="portfolio-content">
                                        <div class="portfolio-head d-flex align-items-start justify-content-between">
                                            <ul>
                                                <li>{{ \Carbon\Carbon::parse($item->investment_date)->format('M Y') }}</li>
                                                <li>{{ $item->region }}</li>
                                                <li>{{ $item->investment_ticket }}</li>
                                            </ul>
                                            @if ($item->portfolio_status == 1)
                                                <a href="javascript:void(0)" class="in-portfolio">In Portfolio</a>
                                            @else
                                                <a href="javascript:void(0)" class="in-portfolio exited_class">Exited</a>
                                            @endif
                                        </div>
    
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h4>{{ $item->title }}</h4>
                                            <img src='{{ asset("storage/assets/portfolio/$item->image") }}' class="company-logo" alt="">
                                        </div>
                                        <p>{{ $item->card_content }}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <h3 class="no-case-studies mt-4">No Portfolio Found</h3>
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
        </div>
    </div>
    {{-- <ul class="pagination">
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
    </ul> --}}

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

        @if (filled($portfolio))
            {{ $portfolio->withQueryString()->onEachSide(1)->links('web.pagination.default') }}
        @endif

    </div>
</section>


@endsection

@section('pagejsinner')
<script>
    $(document).ready(function(){
        $(".portfolio-card").matchHeight();
        $('#industriesFilter, #statusFilter, #fundsFilter').on('change', function () {
            const industries = $('#industriesFilter').val();
            const status = $('#statusFilter').val();
            const funds = $('#fundsFilter').val();
    
            const url = new URL(window.location.href);
            const params = url.searchParams;
    
            if (industries !== 'all') {
                params.set('industries', industries);
                params.delete('page');
            } else {
                params.delete('industries');
            }
    
            if (status !== 'all') {
                params.set('status', status);
                params.delete('page');
            } else {
                params.delete('status');
            }
    
            if (funds !== 'all') {
                params.set('funds', funds);
                params.delete('page');
            } else {
                params.delete('funds');
            }
    
            window.history.replaceState({}, '', `${url.pathname}?${params.toString()}`);
            location.reload();
        });

        $(".portfolio-card").matchHeight();
    });
</script>


@endsection