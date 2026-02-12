@extends('web.master')
@section('title', 'Reporting & Publications')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Reporting & Publications</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Sustainability</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reporting & Publications</li>
        </ol>
    </div>
</section>

<section class="section case_studies_sect pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="case_studies_cont">
                    <h2>Transparency is at the heart of how we operate. Our annual <br/>sustainability reports and third-party audits ensure that <br/>stakeholders have a clear picture of the progress we’re making.</h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section reporting_sect">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="reporting_cont">
                    <h3>Reporting</h3>
                    <ul>
                        <li>
                            <div>
                                <h4>SFDR Annex IV</h4>
                                <p>Release Date: July 2024</p>
                            </div>
                            <a href="{{asset('assets/pdfs/BluePeak-Private-Capital-Fund-ANNEX-IV-June-2024.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>BluePeak Sustainability Report - 2023</h4>
                                <p>Release Date: July 2024</p>
                            </div>
                            <a href="{{asset('assets/pdfs/BluePeak-Sustainability-Report-2023.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>Verification Letter 2023</h4>
                                <p>Release Date: June 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/BluePeak-2023-Verification-Letter.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>BluePeak SFDR Product Disclosure</h4>
                                <p>Release Date: June 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/Blue-Peak-SFDR-Product-Disclosures.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>   
            <div class="col-12 col-lg-6">
                <div class="reporting_cont">
                    <h3>Publications</h3>
                    <ul>
                        <li>
                            <div>
                                <h4>Corporate & Social Responsability policy</h4>
                                <p>Release Date: February 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/CSR-Policy.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>Buy-Now-Pay-Later: A Catalyst for Financial <br/>Inclusion</h4>
                                <p>Release Date: 6 March 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/Buy-Now-Pay-Later-A-catalyst-for-financial-inclusion-Snapshot.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>Achieving the SDGs through African Private Equity <br/>and Venture Capital</h4>
                                <p>Release Date: June 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/Africure-Case-Study-SDG-3.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <div>
                                <h4>BluePeak SFDR Entity Disclosure</h4>
                                <p>Release Date: June 2023</p>
                            </div>
                            <a href="{{asset('assets/pdfs/BluePeak-SFDR-Entity-Level-Disclosures.pdf')}}" target="_blank">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.001 14.149L11.001 1.99817L12.9972 1.99817L12.9979 14.1483L18.3519 8.7943L19.7637 10.206L11.9991 17.9706L4.23451 10.206L5.64625 8.7943L11.001 14.149Z" fill="#1A3660"/>
                                    <rect x="4" y="20" width="16" height="2" fill="#1A3660"/>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>         
        </div>
    </div>
</section>

@endsection



@section('pagejsinner')
    

@endsection