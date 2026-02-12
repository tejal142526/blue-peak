@extends('web.master')
@section('title', 'Contact Us')

@section('style')
<style>
    .invalid-feedback {
        display: block;
        color: #f34770 !important;
    }
    .parsley-errors-list {
        font-size: 80%;
        color: #f34770;
        list-style-type: none;
        padding-inline-start: 0px;
    }

    .invalid-feedback .parsley-errors-list {
        font-size: inherit;
    }
</style>
@endsection

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">Contact Us</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0">
    <div class="container">
        <div class="row">
            <div class="col-12 pb-md-4">
                <ol class="breadcrumb mb-0 pb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </div>
        </div>
    </div>
</section>


<section class="bg-gray pb-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="title-wrapper bg-transparent">
                    <h1 class="mx-auto after-none">
                    Let’s get in touch
                    </h1>
                </div>
            </div>
            <div class="col-12">
                <form action="{{ route('form.contactUs') }}" method="post" id="contact-us-form">
                    @csrf
                    <div class="form-wrapper contact-form">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" data-parsley-errors-container=".invalid-feedback.name-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="Name is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback name-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Email ID" data-parsley-type="email" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 characters and Maximum 100 characters are allowed" data-parsley-errors-container=".invalid-feedback.email-error" minlength="1" maxlength="100" autocomplete="nope" data-parsley-required="true" data-parsley-required-message="Email is required" required>
                                    <div class="invalid-feedback email-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                    <input class="form-control form-control-ad-phone form-control-number" placeholder="Phone number" type="tel" pattern="^[\d\s\-\+\(\)]+$" maxlength="15" name="phone_number" id="phone_number" data-parsley-trigger="keyup" data-parsley-validation-threshold="1" oninput="validateNumber(this)" data-parsley-errors-container=".invalid-feedback.phone_number-error" data-parsley-required="true" data-parsley-required-message="Phone Number is required" required>
                                    <div class="invalid-feedback phone_number-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                    <select class="form-control custom-select" name="query_request">
                                        <option value="">General query</option>
                                        <option value="Careers">Careers</option>
                                        <option value="Investment Opportunity,">Investment Opportunity</option>
                                        <option value="Media Enquiry">Media Enquiry</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 mb-2">
                                <div class="form-group">
                                    <textarea name="message" id="" class="form-control" placeholder="Enter your message" data-parsley-errors-container=".invalid-feedback.message-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 500]" data-parsley-length-message="Minimum 1 character and Maximum 500 character is allowed" data-parsley-required-message="Message is required" minlength="1" maxlength="500" autocomplete="nope" required></textarea>
                                    <div class="invalid-feedback message-error"></div>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 mb-2">
                                <x-captcha />
                            </div>
                            <div class="col-12 mt-1 mb-5">
                                <a href="javascript:void(0)" class="btn-custom-animation mx-auto" id="form-submit">
                            <div class="col-12 mt-1 mb-md-5">
                                <a href="javascript:void(0)" class="btn-custom-animation mx-auto" id="form-submit">
                                Send message
                                    <span class="arrow-box">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"/>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white py-0 contact-section">
    <div class="contact-address-section">
        <ul class="address-list contact-item">
            <li>
                <img src="{{asset('assets/images/icons/luxembourg.svg')}}" alt="home">
                <div class="address-content">
                    <h4>Luxembourg</h4>
                    <p>1A, Heienhaff, L-1736 Senningerberg,
                    Grand Duchy of Luxembourg</p>
                </div>
            </li>

            <li>
                <img src="{{asset('assets/images/icons/united-kingdom.svg')}}" alt="home">
                <div class="address-content">
                    <h4>London</h4>
                    <p>48 Warwick Street London, W1B 5AW
                    United Kingdom</p>
                </div>
            </li>

            <li>
                <img src="{{asset('assets/images/icons/kenya.svg')}}" alt="home">
                <div class="address-content">
                    <h4>Nairobi</h4>
                    <p>Merchant Square, 4th Floor, D BlockRiverside Drive, Nairobi Kenya</p>
                </div>
            </li>

            <li>
                <img src="{{asset('assets/images/icons/tunisia.svg')}}" alt="home">
                <div class="address-content">
                    <h4>Tunis</h4>
                    <p>Immeuble La Percée Verte, Avenue Neptune, Jardins de Carthage 1090, Tunis, Tunisia</p>
                </div>
            </li>
        </ul>

        <div class="map contact-item mt-0">
            {{-- <img src="{{asset('assets/images/map-contact.png')}}" alt="home"> --}}
            <img src="{{asset('assets/images/map-2.png')}}" alt="">
        </div>
    </div>
</section>

@endsection

@section('script')
{{-- <script src="{{asset('assets/admin/js/parsley/parsley.min.js')}}"></script> --}}
@endsection

@section('pagejsinner')

<script>
    $(document).ready(function(){
        $(".contact-item").matchHeight();
        $('#contact-us-form').parsley();
    
        $(document).on('click', '#form-submit', function(event){
            event.preventDefault();

            let form = $('#contact-us-form');

            form.parsley().validate();

            if(form.parsley().isValid()) {
                
                if (!isRecaptchaVerified()) {
                    return;
                }

                let formData = new FormData(form[0]);

                $.ajax({
                    url : form.attr('action'),
                    type : "POST",
                    data : formData,
                    dataType : 'json',
                    encode : true,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // $(this).addClass('disabled');
                        $('.preloader').fadeIn();
                    },
                    complete: function() {
                        // $(this).removeClass('disabled');
                        $('.preloader').fadeOut();
                    },
                    success: function(value, textStatus, xhr) {
                        console.log(xhr.status);
                        if(xhr.status == 200) {
                            if(value.status == 'success') {
                                form[0].reset();
                                grecaptcha.reset();
                                $(this).removeClass('disabled');
                                toastr.success("Form Submitted Successfully");
                            } else {
                                $(this).removeClass('disabled');
                                grecaptcha.reset();
                                var i = 1;
                                // f.find('button[type=submit]').prop('disabled',false).html('Submit');
                                $.each(value.errors, function(key, value) {
                                    $('.invalid-feedback.'+key+'-error').html(value).css('display','block');
                                    $('#' + key).addClass('is-invalid');
                                    if(i == 1) {
                                        $('#' + key).focus();
                                    }
                                    i++;
                                });
                            }
                        } else {
                            event.preventDefault();
                            $(this).removeClass('disabled');
                            grecaptcha.reset();
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        console.error(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
                        $(this).removeClass('disabled');
                        grecaptcha.reset();
                    }
                });
            } else {
                event.preventDefault();
                $(this).removeClass('disabled');
                grecaptcha.reset();
            }
        });
    })
</script>

@endsection