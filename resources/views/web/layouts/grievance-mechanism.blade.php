@extends('web.master')
@section('title', 'Grievance Mechanism')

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
                <h2 class="page-title">Grievance Mechanism</h2>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Grievance Mechanism</li>
                </ol>
            </div>
            <div class="col-12 mb-4">
                <p class="sub-text-2 mb-3">BluePeak Private Capital (“BluePeak”) has implemented a Grievance Mechanism
                which allows any stakeholder to file a complaint concerning projects financed by
                BluePeak.</p>
                <p class="sub-text-2 mb-3">The Grievance Mechanism is part of the wider dialogue with communities and
                stakeholders and is effectively implemented and maintained as part of BluePeak’s
                corporate social responsibility.</p>
                <p class="sub-text-2 mb-3">BluePeak Grievance Mechanism acknowledges all complaints received and keeps
                    the complainants informed all along with the procedure. BluePeak Grievance
                    Mechanism also guarantees strict confidentiality of information concerning the
                    complainants’ identity that can be submitted anonymously</p>
                <p class="sub-text-2 mb-3">Complaints are received when they fall in either of these two main categories</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6">
                <h3 class="title-2 mb-3"> <img src="{{asset('assets/images/icons/social.svg')}}" alt="">Environmental & Social:</h3>
                <p class="sub-text-2 mb-3">Material adverse effects with respect to environmental and social matters: labor and working conditions, resource efficiency, pollution, etc.</p>
            </div>
            <div class="col-12 col-md-6">
                <h3 class="title-2 mb-3"><img src="{{asset('assets/images/icons/governance.svg')}}" alt="">Governance & Business Integrity:</h3>
                <p class="sub-text-2">Non-compliance with legal provisions and deviations from good practices with respect to money laundering, fraud, corruption, bribery, etc.</p>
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
                    Incident or Grievance Details
                    </h1>
                </div>
            </div>
            <div class="col-12">
                <form method="POST" action="{{route('form.grievance')}}" id="grievance-form" enctype="multipart/form-data">
                    @csrf
                    <div class="form-wrapper">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="investmentname" class="label">What is the name of the investment project *</label>
                                    <input type="text" name="investmentname" placeholder="" class="form-control" data-parsley-errors-container=".invalid-feedback.investmentname-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="Investment project name is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback investmentname-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="involvedcompanies" class="label">Involved companies *</label>
                                    <input type="text" name="involvedcompanies" placeholder="" class="form-control" data-parsley-errors-container=".invalid-feedback.involvedcompanies-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="Involved company names is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback involvedcompanies-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="location" class="label">Location *</label>
                                    <input type="text" name="location" placeholder="" class="form-control" data-parsley-errors-container=".invalid-feedback.location-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="Location is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback location-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="affectedpeople" class="label">Who are the affected people? *</label>
                                    <input type="text" name="affectedpeople" placeholder="" class="form-control" data-parsley-errors-container=".invalid-feedback.affectedpeople-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="Affected people is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback affectedpeople-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">

                                <div class="form-group">
                                    <label for="situationdetail" class="label">Please describe the situation in detail *</label>
                                    <textarea name="situationdetail" id="" class="form-control" data-parsley-errors-container=".invalid-feedback.situationdetail-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 500]" data-parsley-length-message="Minimum 1 character and Maximum 500 character is allowed" data-parsley-required-message="Detail is required" minlength="1" maxlength="500" autocomplete="nope" required></textarea>
                                    <div class="invalid-feedback situationdetail-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="actions" class="label">What are the actions already taken? *</label>
                                    <textarea name="actions" id="" class="form-control" data-parsley-errors-container=".invalid-feedback.actions-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 500]" data-parsley-length-message="Minimum 1 character and Maximum 500 character is allowed" data-parsley-required-message="Actions is required" minlength="1" maxlength="500" autocomplete="nope" required></textarea>
                                    <div class="invalid-feedback actions-error"></div>

                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="resolveproblem" class="label">What would you like to see happen to resolve the problem? *</label>
                                    <input type="text" name="resolveproblem" placeholder="" class="form-control" data-parsley-errors-container=".invalid-feedback.resolveproblem-error" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[1, 100]" data-parsley-length-message="Minimum 1 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" minlength="1" maxlength="100" autocomplete="nope" required>
                                    <div class="invalid-feedback resolveproblem-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Please upload any attachments that might be of interest</label>
                                    <label for="fileInput" class="custom-upload">
                                        Upload File <span style="margin-left: 8px;"><img src="{{asset('assets/images/icons/upload-file.svg')}}" alt=""></span>
                                        <input type="file" accept="audio/*,video/*,image/*,application/pdf" id="fileInput" name="attachments[]" multiple />
                                    </label>
                                    <span class="file-name">No file chosen</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
               
            </div>

            <div class="col-12">
                <div class="title-wrapper bg-transparent">
                    <h1 class="mx-auto after-none">
                    Your Details
                    </h1>
                </div>
            </div>

            <div class="col-12">
                <form method="POST" id="your-details">
                    <div class="form-wrapper">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Full Name</label>
                                    <input type="text" name="name" class="form-control" maxlength="100">
                                    <div class="invalid-feedback name-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Email ID</label>
                                    <input type="email" name="email" class="form-control" data-parsley-type="email" data-parsley-trigger="keyup change" data-parsley-length="[5, 100]" data-parsley-length-message="Minimum 5 characters and Maximum 100 characters are allowed" data-parsley-errors-container=".invalid-feedback.email-error" minlength="5" maxlength="100" autocomplete="nope">
                                    <div class="invalid-feedback email-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Phone number</label>
                                    <input class="form-control form-control-ad-phone form-control-number" type="tel" pattern="^[\d\s\-\+\(\)]+$" maxlength="15" name="phone_number" id="phone_number" data-parsley-trigger="keyup" data-parsley-validation-threshold="1" oninput="validateNumber(this)">
                                    <div class="invalid-feedback phone_number-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Your Company or Organization</label>
                                    <input type="text" name="company" class="form-control" maxlength="100">
                                    <div class="invalid-feedback company-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Address</label>
                                    <textarea name="address" style="height:50px;" class="form-control" maxlength="500"></textarea>
                                    <div class="invalid-feedback address-error"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="label">Country</label>
                                    <select class="form-control custom-select" name="country" id="country">
                                        <option value="">Select Country</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <x-captcha />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-12 mt-4">
                <a href="javascript:void(0)" class="btn-custom-animation mx-auto" id="form-submit">
                    Submit message
                    <span class="arrow-box">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.0035 3.40804L1.41153 12L0 10.5885L8.59096 1.99651L1.01922 1.99651V0L12 0V10.9808H10.0035V3.40804Z" fill="white"/>
                        </svg>
                    </span>
                </a>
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
    $('#your-details').parsley();
    $('#grievance-form').parsley();
    
</script>

<script>
    // $('#fileInput').on('change', function() {
    //   const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
    //   $('.file-name').text(fileName);
    // });

    // $('#fileInput').on('change', function() {
    //     const files = this.files;
        
    //     if (files.length === 0) {
    //         $('.file-name').text('No file chosen');
    //     } else {
    //         const fileNames = Array.from(files).map(file => file.name).join(', ');

    //         const displayName = fileNames.length > 40 ? fileNames.slice(0, 37) + '...' : fileNames;

    //         $('.file-name').text(displayName).attr('file-names', fileNames);
    //     }
    // });

    let validSelectedFiles = [];

    $('#fileInput').on('change', function () {
        const allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/svg+xml', 'image/webp',
            'audio/mpeg', 'audio/wav', 'audio/ogg',
            'video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/mpeg',
            'application/pdf'
        ];

        const MAX_TOTAL_SIZE = 2 * 1024 * 1024;

        const files = Array.from(this.files);
        const validFiles = [];
        const invalidFiles = [];

        files.forEach(file => {
            if (allowedTypes.includes(file.type)) {
                validFiles.push(file);
            } else {
                invalidFiles.push(file.name);
            }
        });

        const totalSize = validFiles.reduce((sum, file) => sum + file.size, 0);

        if (totalSize > MAX_TOTAL_SIZE) {
            toastr.error("Total file size exceeds 2MB. Please select smaller files.");
            this.value = '';
            $('.file-name').text('No valid files chosen');
            return;
        }

        validSelectedFiles = validFiles;

        if (validFiles.length === 0) {
            $('.file-name').text('No valid files chosen');
        } else {
            const fileNames = validFiles.map(file => file.name).join(', ');
            const displayName = fileNames.length > 40 ? fileNames.slice(0, 37) + '...' : fileNames;

            $('.file-name').text(displayName).attr('file-names', fileNames);
        }

        if (invalidFiles.length > 0) {
            alert("Some file types are not allowed, so they are removed");
        }
    });

    let recaptchaToken = '';

    function onRecaptchaSuccess(token) {
        recaptchaToken = token;
        $('#submit-btn').prop('disabled', false);
    }
  </script>

<script>
    $(document).ready(function(){
        let assetUrl = "{{ asset('assets/js/countries.json') }}";
        $.getJSON(assetUrl, function(countries) {
            $.each(countries, function(code, country) {
                $('#country').append($('<option>', {
                    value: country.name,
                    text: country.name
                }));
            });
        }).fail(function(jqxhr, textStatus, error) {
            console.error("Failed to load countries.json:", textStatus, error);
        });

        $(document).on('click', '#form-submit', function(event){
            event.preventDefault();

            var form1 = $('#grievance-form');
            var form2 = $('#your-details');

            form1.parsley().validate();
            form2.parsley().validate();

            if(form1.parsley().isValid() && form2.parsley().isValid()) {
                if (!isRecaptchaVerified()) {
                    return;
                }

                let formData = new FormData(form1[0]);

                $.each(form2.serializeArray(), function(index, field) {
                    formData.append(field.name, field.value);
                });

                formData.delete('attachments[]');
                validSelectedFiles.forEach(file => {
                    formData.append('attachments[]', file);
                });

                $.ajax({
                    url : form1.attr('action'),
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
                                $('#grievance-form')[0].reset();
                                $('#your-details')[0].reset();
                                $('.file-name').text("No file chosen");
                                grecaptcha.reset();
                                $(this).removeClass('disabled');
                                toastr.success("Form Submitted Successfully");
                                $('.invalid-feedback').text('');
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
                        $(this).removeClass('disabled');
                        grecaptcha.reset();
                        event.preventDefault();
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

            // form2.parsley().validate();

            // if(form2.parsley().isValid()) {
            //     var filledFields = form2.serializeArray().filter(function(field) {
            //         return field.name !== '_token' &&
            //             field.name !== 'g-recaptcha-response' &&
            //             field.value.trim();
            //     });

            //     if(filledFields.length === 0) {
            //         // not calling the api if no data is filled
            //         return;
            //     }

            //     $.ajax({
            //         url : form2.attr('action'),
            //         type : "POST",
            //         data : form2.serializeArray(),
            //         dataType : 'json',
            //         encode : true,
            //         complete: function() {
            //             $(this).removeClass('disabled');
            //         },
            //         success: function(value, textStatus, xhr) {
            //             if(xhr.status == 200) {
            //                 if(value.status == 'success') {
            //                     $('#your-details')[0].reset();
            //                     $(this).removeClass('disabled');
            //                 } else {
            //                     $(this).removeClass('disabled');
            //                     var i = 1;
            //                     // f.find('button[type=submit]').prop('disabled',false).html('Submit');
            //                     $.each(value.errors, function(key, value) {
            //                         $('.invalid-feedback.'+key+'-error').html(value).css('display','block');
            //                         $('#' + key).addClass('is-invalid');
            //                         if(i == 1) {
            //                             $('#' + key).focus();
            //                         }
            //                         i++;
            //                     });
            //                 }
            //             }
            //             $(this).removeClass('disabled');
            //         },
            //         error: function(xhr, ajaxOptions, thrownError) {
            //             console.error(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
            //             $(this).removeClass('disabled');
            //         }
            //     });
            // } else {
            //     event.preventDefault();
            //     $(this).removeClass('disabled');
            // }
            // $('#grievance-form').submit();
            // $('#your-details').submit();
        });
    });

</script>

@endsection