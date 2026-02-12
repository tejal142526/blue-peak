@extends('web.master')
@section('title', 'Our People')

@section('content')

<section class="section py-0 main-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-4 pb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('home')}}">BluePeak</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="{{route('people')}}">Our People</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $member['name'] }}</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="people-head"></div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="people-details-wrapper">
                    <a href="{{route('people')}}"><img src="{{asset('assets/images/icons/btn-icon.svg')}}" alt=""></a>

                    <img src="{{ asset('assets/images/teams/'.$member['image']) }}" alt="" class="people-img-2">

                    <div class="people-content">
                        <h3 class="mb-2">{{ $member['name'] }}</h3>
                        <h4>{{ $member['position'] }}</h4>
                        <h5>Joined: {{ $member['joined'] }}</h5>
                        @if(filled($member['focus']))
                            <h5>Focus: {{ $member['focus'] }}</h5>
                        @endif
                        {!! $member['data'] !!}
                        {!! $member['education'] !!}
                        @php
                            if(!filled($member['linked_in'])){
                                $member['linked_in'] = "javascript:void(0)";
                            }
                        @endphp
                        <a href="{{ $member['linked_in'] }}" target="_blank" class="mt-4 d-inline-block w-auto">
                            <svg width="41" height="40" viewBox="0 0 41 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M36.3849 0H4.0796C1.82599 0 0 1.79034 0 3.99875V36.0013C0 38.21 1.82599 40 4.0796 40H36.3846C38.6382 40 40.4642 38.2097 40.4642 36.0013V3.99905C40.4645 1.79064 38.6385 0 36.3849 0ZM12.9842 31.6499H7.54001V14.5395H12.9842V31.6499ZM10.2262 12.4397C8.50731 12.4397 7.39694 11.2497 7.39694 9.7808C7.39694 8.27611 8.54269 7.12159 10.2979 7.12159C12.0526 7.12159 13.1275 8.27611 13.1629 9.7808C13.1629 11.25 12.0525 12.4397 10.2262 12.4397ZM32.861 31.6499H27.4171V22.1673C27.4171 19.9631 26.6286 18.4585 24.6586 18.4585C23.1544 18.4585 22.2594 19.4732 21.8653 20.4528C21.7222 20.803 21.6859 21.2926 21.6859 21.7828V31.6502H16.242V19.998C16.242 17.8636 16.1703 16.0794 16.099 14.5395H20.8266L21.0776 16.9189H21.185C21.9013 15.7989 23.6565 14.1545 26.5932 14.1545C30.1747 14.1545 32.8607 16.499 32.8607 21.5376V31.6499H32.861Z" fill="#1A3660"/>
                            </svg>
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