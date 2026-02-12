@extends('web.master')
@section('title', 'Our People')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Our People</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-0 pb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="javascript:void(0)">BluePeak</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Our People</li>
                </ol>
            </div>
            <div class="col-12 mb-4">
                <div class="row">
                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 1]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/walid-cherif.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Walid Cherif</h4>
                                <p>Co-Founder & Managing Partner</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 2]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/adam-hadidi.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Adam Hadidi</h4>
                                <p>Co-Founder & Senior Partner</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 3]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/rami-matar.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Rami Matar</h4>
                                <p>Co-Founder & Senior Partner</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 4]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/fulton-shiundu.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Fulton Shiundu</h4>
                                <p>Director</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 5]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/malih-turki.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Malih Turki</h4>
                                <p>Finance & Operations Director</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 6]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/selma-cherif.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Selma Cherif</h4>
                                <p>Principal, Sustainability & Stakeholder Engagement</p>
                            </div>
                        </a>
                    </div>


                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 7]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/malek-charfeddine.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Malek Charfeddine</h4>
                                <p>Senior Associate</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 8]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/nesserine-kallel.png')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Nesserine Kallel</h4>
                                <p>Senior Associate</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 9]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/Sirine-Rouissi.jpg')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Sirine Rouissi</h4>
                                <p>Analyst</p>
                            </div>
                        </a>
                    </div>
                    

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 10]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/Amira-Belghaouia.jpg')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Amira Belghaouia</h4>
                                <p>Analyst</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 11]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/Emma-Farthing.jpg')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Emma Farthing</h4>
                                <p>E&S Officer</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 12]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/Sarra-Ben-Cheikh-Ahmed.jpg')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Sarra Ben Cheikh Ahmed</h4>
                                <p>E&S Associate</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <a href="{{ route('peopleDetails', ['id' => 13]) }}">
                            <div class="people-card">
                                <div class="people-img">
                                    <img src="{{asset('assets/images/teams/kais.jpg')}}" alt="people">
                                    <span class="arrow-span"><img src="{{asset('assets/images/icons/up-arrow.svg')}}" alt="people"></span>
                                </div>
                                <h4>Kais Baccar</h4>
                                <p>Finance Controller</p>
                            </div>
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