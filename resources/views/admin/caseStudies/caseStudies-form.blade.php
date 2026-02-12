@extends('admin.master')
@section('title', 'Case Studies | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/select2.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/dropzone.css')}}">
@endsection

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

@section('breadcrumb-title')
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} Case Study</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('caseStudies.index') }}">Case Study</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('caseStudies.update',['caseStudy' => $article->id]) : route('caseStudies.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="case_study_title">Case Study Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="case_study_title" name="case_study_title" type="text" placeholder="Case Study Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 150]" data-parsley-length-message="Minimum 10 character and Maximum 150 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.case_study_title-error" minlength="10" maxlength="150" autocomplete="nope" required>
                                <div class="invalid-feedback case_study_title-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="card_content">Card Content<span class="text-danger">*</span></label>
                                <input name="card_content" value="{{isset($article->id) ? $article->card_content : ''}}" class="description-class form-control" data-parsley-length="[10, 500]" data-parsley-length-message="Minimum 10 character and Maximum 500 character is allowed" data-parsley-required-message="This field is required" minlength="10" maxlength="500" autocomplete="nope" data-parsley-required="true" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.card_content-error" required></input>
                                <div class="invalid-feedback card_content-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone">Card Image<span class="text-danger">*</span></label>
                                <div class="dropzone dropzone-primary" id="media-dropzone" data-parsley-required="true">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response"></div>
                                <div class="invalid-feedback images-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="case-study-logo">Case Study Logo<span class="text-danger">*</span></label>
                                <div class="dropzone dropzone-primary" id="case-study-logo" data-parsley-required="true">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response-logo"></div>
                                <div class="invalid-feedback images-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description">Description for investment intentionality<span class="text-danger">*</span></label>
                                <textarea name="description" class="description-editors description-class" id="description" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->content : ''}}</textarea>
                                <div class="invalid-feedback description-error"></div>
                            </div>
                        </div>
                        {{-- <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description-investment-additionality">Description for investment additionality<span class="text-danger">*</span></label>
                                <textarea name="description-investment-additionality" class="description-editors description-class" id="description" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->content : ''}}</textarea>
                                <div class="invalid-feedback description-error"></div>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="content-image">Content Image<span class="text-danger">*</span></label>
                                <div class="dropzone dropzone-primary" id="content-image" data-parsley-required="true">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png, mp4, webm, ogg</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response-content"></div>
                                <div class="invalid-feedback images-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="website_url">Website Url<span class="text-danger">*</span></label>
                                <input class="form-control" id="website_url" name="website_url" type="text" placeholder="Website URL" value="{{isset($article->id) ? $article->website_link : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 150]" data-parsley-length-message="Minimum 10 character and Maximum 150 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.website_url-error" minlength="10" maxlength="150" autocomplete="nope" required>
                                <div class="invalid-feedback website_url-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="portfolio">Related Portfolio<span class="text-danger">*</span></label>
                                <select class="select2" name="portfolio" data-parsley-required="true" data-parsley-error-message="Please select an option">
                                    <option value="">Please select a portfolio</option>
                                    @forelse ($portfolios as $portfolio)
                                            <option value="{{ $portfolio->id }}" {{ (isset($article) && $article->portfolio_id == $portfolio->id) ? 'selected' : '' }}>
                                            {{$portfolio->id}}. {{$portfolio->title}}</option>
                                    @empty
                                        <option value="" disabled selected>No Data available</option>
                                    @endforelse
                                </select>
                                <div class="invalid-feedback inclusivitySdg-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone" class="d-flex align-items-center">
                                    <label class="switch mb-0 me-2 contentcheck" data-type="inclusivityContent">
                                        
                                        <input type="checkbox" value="
                                            @if(isset($article) && isset($article->is_inclusivity) && $article->is_inclusivity == 1)
                                                1
                                            @else
                                                0
                                            @endif
                                        " name="isInclusivity" data-input="contentcheck" data-name="article" @if(isset($article) && isset($article->is_inclusivity) && $article->is_inclusivity == 1) checked @endif><span class="switch-state 
                                        @if(isset($article) && isset($article->is_inclusivity) && $article->is_inclusivity == 1) 
                                        bg-success
                                        @else
                                        bg-danger
                                        @endif"></span>
                                    </label>
                                    Inclusivity
                                </label>
                                <div id="inclusivityContent-display" style="
                                    @if(isset($article) && isset($article->is_inclusivity) && $article->is_inclusivity == 1)
                                        display: block;
                                    @else
                                        display: none;
                                    @endif
                                ">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="inclusivityContent">Inclusivity Description<span class="text-danger">*</span></label>
                                            <textarea name="inclusivityContent" class="description-editors description-class form-control" id="inclusivityContent" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->inclusivity_content : ''}}</textarea>
                                            <div class="invalid-feedback description-error"></div>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback images-error"></div>
                                    <div class="row" id="inclusivity-block">
                                        <div class="col-md-12 mb-3">
                                            <label for="inclusivitySdg[]">Inclusivity Sdg<span class="text-danger">*</span></label>
                                            @php
                                                $inclusivitySdgData = [];
                                                $resilienceSdgData = [];
                                                $climateSdgData = [];

                                                if(isset($article->id)) {
                                                    $inclusivitySdgData = explode(',', $article->inclusivity_sdg);
                                                    $resilienceSdgData = explode(',', $article->resilience_sdg);
                                                    $climateSdgData = explode(',', $article->climate_sdg);
                                                }
                                            @endphp
                                            <select class="select2" name="inclusivitySdg[]" multiple data-parsley-required="true" data-parsley-error-message="Please select an option">
                                                @forelse ($sdgData as $sdg)
                                                    <option value="{{$sdg->id}}" {{ in_array($sdg->id, $inclusivitySdgData) ? 'selected' : '' }}
                                                        >{{$sdg->id}}. {{$sdg->sdg_name}}</option>
                                                @empty
                                                    <option value="" disabled selected>No Data available</option>
                                                @endforelse
                                            </select>
                                            <div class="invalid-feedback inclusivitySdg-error"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone" class="d-flex align-items-center">
                                    <label class="switch mb-0 me-2 contentcheck" data-type="resilienceContent">
                                        
                                        <input type="checkbox" value="
                                            @if(isset($article) && isset($article->is_resilience) && $article->is_resilience == 1)
                                                1
                                            @else
                                                0
                                            @endif
                                        " name="isResilience" data-input="contentcheck" data-name="article" @if(isset($article) && isset($article->is_resilience) && $article->is_resilience == 1) checked @endif><span class="switch-state 
                                        @if(isset($article) && isset($article->is_resilience) && $article->is_resilience == 1) 
                                        bg-success
                                        @else
                                        bg-danger
                                        @endif"></span>
                                    </label>
                                    Resilience
                                </label>
                                <div id="resilienceContent-display" style="
                                    @if(isset($article) && isset($article->is_resilience) && $article->is_resilience == 1)
                                        display: block;
                                    @else
                                        display: none;
                                    @endif
                                ">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="resilienceContent">Resilience Description<span class="text-danger">*</span></label>
                                            <textarea name="resilienceContent" class="description-editors description-class form-control" id="resilienceContent" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->resilience_content : ''}}</textarea>
                                            <div class="invalid-feedback description-error"></div>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback images-error"></div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="resilienceSdg[]">Resilience Sdg<span class="text-danger">*</span></label>
                                            <select class="select2" name="resilienceSdg[]" multiple data-parsley-required="true" data-parsley-error-message="Please select an option">
                                                @forelse ($sdgData as $sdg)
                                                    <option value="{{$sdg->id}}" {{ in_array($sdg->id, $resilienceSdgData) ? 'selected' : '' }}
                                                        >{{$sdg->id}}. {{$sdg->sdg_name}}</option>
                                                @empty
                                                    <option value="" disabled selected>No Data available</option>
                                                @endforelse
                                            </select>
                                            <div class="invalid-feedback resilienceSdg-error"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone" class="d-flex align-items-center">
                                    <label class="switch mb-0 me-2 contentcheck" data-type="climateContent">
                                        
                                        <input type="checkbox" value="
                                            @if(isset($article) && isset($article->is_climate_change) && $article->is_climate_change == 1)
                                                1
                                            @else
                                                0
                                            @endif
                                        " name="isClimate" data-input="contentcheck" data-name="article" @if(isset($article) && isset($article->is_climate_change) && $article->is_climate_change == 1) checked @endif><span class="switch-state 
                                        @if(isset($article) && isset($article->is_climate_change) && $article->is_climate_change == 1) 
                                        bg-success
                                        @else
                                        bg-danger
                                        @endif"></span>
                                    </label>
                                    Climate Change
                                </label>
                                <div id="climateContent-display" style="
                                    @if(isset($article) && isset($article->is_climate_change) && $article->is_climate_change == 1)
                                        display: block;
                                    @else
                                        display: none;
                                    @endif
                                ">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="climateContent">Climate Change Description<span class="text-danger">*</span></label>
                                            <textarea name="climateContent" class="description-editors description-class form-control" id="climateContent" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->climage_change_content : ''}}</textarea>
                                            <div class="invalid-feedback description-error"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="invalid-feedback images-error"></div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="climateChangeSdg[]">Climate Change Sdg<span class="text-danger">*</span></label>
                                            <select class="select2" name="climateChangeSdg[]" multiple data-parsley-required="true" data-parsley-error-message="Please select an option">
                                                @forelse ($sdgData as $sdg)
                                                    <option value="{{$sdg->id}}" {{ in_array($sdg->id, $climateSdgData) ? 'selected' : '' }}
                                                        >{{$sdg->id}}. {{$sdg->sdg_name}}</option>
                                                @empty
                                                    <option value="" disabled selected>No Data available</option>
                                                @endforelse
                                            </select>
                                            <div class="invalid-feedback climateChangeSdg-error"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-arcon" type="submit">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script src="{{asset('assets/admin/js/parsley/parsley.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/select2/select2.full.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/editor/ckeditor/custom/ckeditor.120722.js')}}"></script>
    <script src="{{asset('assets/admin/js/dropzone/dropzone.js')}}"></script>
@endsection

@section('pagejsready')
    $('#nav-caseStudies').addClass('active');
    $(".select2").select2();
    $(document).on("change","input[data-input='contentcheck']", function() {
        try {
            var checkbox = $(this);
            var checked = (checkbox.prop('checked') == true) ? '1' : '2';
            data = {"checked":checked};
            let input = $(this).closest('.contentcheck').find("input[name='banner_checkbox']");
            input.val(checked);
            let inputType = $(this).closest('.contentcheck').attr("data-type");

            if(checked == true) {
                checkbox.closest('.switch').find('span.switch-state').removeClass('bg-danger').addClass('bg-success');
                $(`#${inputType}-display`).show();
            } else {
                checkbox.closest('.switch').find('span.switch-state').removeClass('bg-success').addClass('bg-danger');
                $(`#${inputType}-display`).hide();
            }
        } catch (error) {
            console.log(error);
        }
    });
@endsection

@section('pagejsinner')
<script>
    var editor_config = {
        toolbar: {
            items: ['heading', '|', 'bold', 'italic', '|', 'bulletedList', 'numberedList', '|', 'link', '|', 'insertTable', '|', 'undo', 'redo', '|', 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'indentBlock']
        },
        table: {
            contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ]
        },
        link: {
            decorators: {
                addTargetToExternalLinks: {
                    mode: 'automatic',
                    callback: url => /^(https?:)?\/\//.test( url )
                }
            }
        },
        language: 'en'
    };
    // var descriptionEditor;
    // ClassicEditor.create(document.querySelector('#description'), editor_config).then( editor => {descriptionEditor = editor;
    // descriptionEditor.model.document.on('change:data', () => {
    //         $('#description').val(descriptionEditor.getData());

    //         if(descriptionEditor.getData().trim() != ""){
    //             $('.invalid-feedback.description-error').text("");
    //         } else {
    //             $('.invalid-feedback.description-error').text("This field is required");
    //         }
    //     });
    // }).catch( error => {console.error( error );});

    let descriptionEditors = {};

    document.querySelectorAll('.description-editors').forEach((element, index) => {
        ClassicEditor.create(element, editor_config)
            .then(editor => {
                const id = element.getAttribute('id') || 'editor-' + index;
                descriptionEditors[id] = editor;

                editor.model.document.on('change:data', () => {
                    const data = editor.getData();
                    $(element).val(data);

                    const errorContainer = $(element).siblings('.invalid-feedback.description-error');
                    if (data.trim() !== "") {
                        errorContainer.text("");
                    } else {
                        errorContainer.text("This field is required");
                    }
                });
            })
            .catch(error => {
                console.error(error);
            });
    });

    
    try {
        var uploadedDocumentMap = {}
        Dropzone.autoDiscover = false;
        window.mediadropzone = new Dropzone('#media-dropzone', {
            url: '{{ route('media.store') }}',
            params: {'mt':'caseStudiesCard', 'nm':'Case Studies Card Image', 'tp':'image'},
            maxFilesize: 1, // MB
            uploadMultiple: false,
            maxFiles: 1,
            addRemoveLinks: true,
            clickable: true,
            acceptedFiles: ".jpeg,.jpg,.png",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                if(typeof response.media_id != 'undefined') {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response').append('<input type="hidden" name="images[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">')
                    uploadedDocumentMap[file.name] = response.original_name;
                    mediadropzone.removeEventListeners();
                }
            },
            error: function(file, message) {
                var error_message = 'Invalid File';
                if(typeof message.errors != 'undefined') {
                    error_message = message.errors.file[0];
                } else {
                    error_message = message;
                }
                // mediadropzone.removeAllFiles(true);
                mediadropzone.removeFile(file);
                functions.notification('failed',error_message);
            },
            removedfile: function (file) {
                file.previewElement.remove()
                var name = ''
                if (typeof file.name !== 'undefined') {
                    name = file.name
                } else {
                    name = uploadedDocumentMap[file.name]
                }
                $('.dropzone-response').find('input[name="images[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled",false);
                mediadropzone.setupEventListeners();
            },
            init: function () {
                @if(isset($article->card_image))
                    $('.dropzone-response').append('<input type="hidden" name="images[]" data-media-name="{{$article->card_image}}" value="{{$article->card_image}}">')
                    var file = { name: "{{$article->card_image}}", size: {{$article->card_image_size}} };
                    this.options.addedfile.call(this, file)
                    this.options.thumbnail.call(this, file, "{{asset('storage/assets/caseStudies/card/'.$article->card_image)}}");
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled",true);
                @endif

                this.on("addedfile", function () {
                    $('.invalid-feedback.images-error').text('');
                });
            }
        })

        const caseStudyLogoDropzone = new Dropzone('#case-study-logo', {
            url: '{{ route('media.store') }}',
            params: {'mt':'caseStudiesImage', 'nm':'Case Study Banner Image', 'tp':'image'},
            maxFilesize: 1, // MB
            uploadMultiple: false,
            maxFiles: 1,
            addRemoveLinks: true,
            clickable: true,
            acceptedFiles: ".jpeg,.jpg,.png",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                if (response.media_id) {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response-logo').append('<input type="hidden" name="logo_images[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">');
                    uploadedDocumentMap[file.name] = response.original_name;
                    caseStudyLogoDropzone.removeEventListeners();
                    $("input[data-input='bannercheck']").prop('disabled', true);
                }
            },
            error: function (file, message) {
                var error_message = 'Invalid File';
                if (message.errors) {
                    error_message = message.errors.file[0];
                }
                caseStudyLogoDropzone.removeFile(file);
                functions.notification('failed', error_message);
            },
            removedfile: function (file) {
                $("input[data-input='bannercheck']").prop('disabled', false);
                file.previewElement.remove();
                var name = file.name || uploadedDocumentMap[file.name];
                $('.dropzone-response-logo').find('input[name="logo_images[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled", false);
                caseStudyLogoDropzone.setupEventListeners();
            },
            init: function () {
                @if(isset($article->image))
                    $('.dropzone-response-logo').append('<input type="hidden" name="logo_images[]" data-media-name="{{$article->image}}" value="{{$article->image}}">');
                    var file = { name: "{{$article->image}}", size: {{$article->image_size}} };
                    this.options.addedfile.call(this, file);
                    // this.options.thumbnail.call(this, file, "{{asset('storage/assets/images/news/banner/'.$article->banner_image)}}");
                    this.options.thumbnail.call(this, file, "{{ asset('storage/assets/caseStudies/caseStudyImage/'.$article->image) }}", function(img) {
                        console.log(img);
                        img.onerror = function() {
                            img.src = "{{ asset('storage/assets/images/news/'.$article->banner_image) }}"; // fallback image
                        };
                    });
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled", true);
                @endif
            }
        });

        const contentImageDropzone = new Dropzone('#content-image', {
            url: '{{ route('media.store') }}',
            params: {'mt':'caseStudiesDetail', 'nm':'Case Studies Detail', 'tp':'video'},
            maxFilesize: 100, // MB
            uploadMultiple: false,
            maxFiles: 1,
            addRemoveLinks: true,
            clickable: true,
            acceptedFiles: ".jpeg,.jpg,.png,.mp4,.webm,.ogg",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                if (response.media_id) {
                    $(file.previewElement).addClass('dz-success dz-complete');
                    $('.dropzone-response-content').append('<input type="hidden" name="content_images[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">');
                    uploadedDocumentMap[file.name] = response.original_name;
                    contentImageDropzone.removeEventListeners();
                    $("input[data-input='bannercheck']").prop('disabled', true);
                }
            },
            error: function (file, message) {
                var error_message = 'Invalid File';
                if (message.errors) {
                    error_message = message.errors.file[0];
                }
                contentImageDropzone.removeFile(file);
                functions.notification('failed', error_message);
            },
            removedfile: function (file) {
                $("input[data-input='bannercheck']").prop('disabled', false);
                file.previewElement.remove();
                var name = file.name || uploadedDocumentMap[file.name];
                $('.dropzone-response-content').find('input[name="content_images[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled", false);
                contentImageDropzone.setupEventListeners();
            },
            init: function () {
                @if(isset($article->case_study_image))
                    $('.dropzone-response-content').append('<input type="hidden" name="content_images[]" data-media-name="{{$article->case_study_image}}" value="{{$article->case_study_image}}">');
                    var file = { name: "{{$article->case_study_image}}", size: {{$article->case_study_image_size}} };
                    this.options.addedfile.call(this, file);
                    // this.options.thumbnail.call(this, file, "{{asset('storage/assets/images/news/banner/'.$article->banner_image)}}");
                    this.options.thumbnail.call(this, file, "{{ asset('storage/assets/caseStudies/detailImage/'.$article->case_study_image) }}", function(img) {
                        console.log(img);
                        img.onerror = function() {
                            img.src = "{{ asset('storage/assets/images/news/'.$article->banner_image) }}"; // fallback image
                        };
                    });
                    file.previewElement.classList.add('dz-success');
                    file.previewElement.classList.add('dz-complete');
                    file.previewElement.width = '120px';
                    $(".dz-hidden-input").prop("disabled", true);
                @endif
            }
        });
    } catch (error) {
		console.log(error);
	}
</script>
@endsection