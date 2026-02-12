@extends('web.master')
@section('title', 'Internal Grievance')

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
                <h2 class="page-title">Internal Grievance</h2>
            </div>
        </div>
    </div>
</section>

<section class="section py-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="#"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Internal Grievance</li>
                </ol>
            </div>
            <div class="col-12 mb-4">
                <p class="sub-text-2 mb-3">BluePeak Private Capital’s policy is to provide employees with a secure environment
                    free from interference, coercion, discrimination, or reprisal in which they can file a
                    grievance. Grievance mechanisms are also called “dispute,” “complaints,” and
                    “accountability” mechanisms. We refer to them as Grievance Mechanisms for
                    simplicity purposes.</p>
                <p class="sub-text-2 mb-3">This policy aims to ensure that grievances are addressed promptly, fairly, and
                anonymously. For more details, refer to the Internal Grievance Policy (“Policy”).</p>
                <p class="sub-text-2 mb-3">BluePeak has put up an online platform that allows all employees to submit
                    anonymously any form of complaint. The below form needs to be filled out and submitted online. The recipients of the grievance are the Managing Partner and the
                    Finance and Operations Director who are responsible for opening an investigation,
                    due diligence on the matters cited in the form, bringing rights-compatible solutions,
                    and deducing lessons learned. This process should be accomplished in a reasonable
                    period that should not exceed 30 days from the date of receipt of the grievance.</p>
            </div>
        </div>
    </div>
</section>



<section class="bg-gray pb-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="form-wrapper bg-transparent">
                    <div class="row">
                        <form id="internal-grievance-form" action="{{ route('internal-grievance-submit') }}" method="post">
                            @csrf
                            <div class="col-12 col-md-12">
                                <div class="form-group">
                                    <label class="label">Please describe the situation in detail *</label>
                                    <textarea name="situation_detail" class="form-control" data-parsley-errors-container=".invalid-feedback.situation_detail-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 500]" data-parsley-length-message="Minimum 1 character and Maximum 500 character is allowed" data-parsley-required-message="Situation Detail is required" minlength="1" maxlength="500" autocomplete="nope" required></textarea>
                                    <div class="invalid-feedback situation_detail-error"></div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <x-captcha />
                            </div>
                            <div class="col-12 mt-3">
                                <a href="javascript:void(0)" class="btn-custom-animation" id="form-submit">
                                Submit message
                                    <span class="arrow-box">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"/>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection

@section('script')
{{-- <script src="{{asset('assets/admin/js/parsley/parsley.min.js')}}"></script> --}}
@endsection

@section('pagejsinner')
<script>
  

    $(".revenue-card").matchHeight();
    $(".portfolio-card").matchHeight();
    $(".card-about").matchHeight();

    $(document).ready(function(){
        $('#internal-grievance-form').parsley();

        $(document).on('click', '#form-submit', function(event){
            event.preventDefault();
    
            let form = $('#internal-grievance-form');
    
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
    });
    
</script>

<script>
    // $('#fileInput').on('change', function() {
    //   const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
    //   $('.file-name').text(fileName);
    // });
    
</script>

@endsection