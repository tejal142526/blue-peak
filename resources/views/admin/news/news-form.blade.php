@extends('admin.master')
@section('title', 'News | ')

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
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} News</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('news.index') }}">News</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('news.update',['news' => $article->id]) : route('news.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">News Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="articletitle" name="articletitle" type="text" placeholder="News Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="10" maxlength="100" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                <div class="invalid-feedback articletitle-error"></div>
                            </div>
                            <!-- <div class="col-md-6 mb-3">
                                <label for="author">Author<span class="text-danger">*</span></label>
                                <input class="form-control" id="author" name="author" type="text" placeholder="Author" value="{{isset($article->id) ? Str::of($article->author)->title() : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[3, 100]" data-parsley-length-message="Minimum 3 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.author-error" minlength="3" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback author-error"></div>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitleslug">News Slug<span class="text-danger">*</span></label>
                                <input class="form-control" id="articletitleslug" name="articletitleslug" type="text" placeholder="News Slug" value="{{isset($article->id) ? $article->slug : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitleslug-error" minlength="10" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback articletitleslug-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metatitle">Meta Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="metatitle" name="metatitle" type="text" placeholder="Meta Title" value="{{isset($article->id) ? $article->meta_title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 200]" data-parsley-length-message="Minimum 10 character and Maximum 200 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metatitle-error" minlength="10" maxlength="200" autocomplete="nope" required>
                                <div class="invalid-feedback metatitle-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="metatags">Meta Tags<span class="text-danger">*</span></label>
                                <input class="form-control man_flt" id="metatags" name="metatags" type="text" placeholder="Meta Tags" value="{{isset($article->id) ? $article->meta_tags : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 100]" data-parsley-length-message="Minimum 5 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metatags-error" minlength="5" maxlength="100" autocomplete="nope" required>
                                <div class="invalid-feedback metatags-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="metadescription">Meta Description<span class="text-danger">*</span></label>
                                <input class="form-control" id="metadescription" name="metadescription" type="text" placeholder="Meta Description" value="{{isset($article->id) ? $article->meta_description : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 200]" data-parsley-length-message="Minimum 5 character and Maximum 200 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.metadescription-error" minlength="5" maxlength="200" autocomplete="nope" required>
                                <div class="invalid-feedback metadescription-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="newsTags[]">News Tags<span class="text-danger">*</span></label>
                                <select class="select2" name="newsTags[]" multiple data-parsley-required="true" data-parsley-error-message="Please select a tag">
                                    @forelse ($tags as $tag)
                                        <option value="{{$tag->id}}"
                                            @if (isset($article))
                                                @if ($article->news_tags->pluck('id')->contains($tag->id))
                                                    selected
                                                @endif
                                            @endif
                                            >{{$tag->name}}</option>
                                    @empty
                                        <option value="" disabled selected>No tags available</option>
                                    @endforelse
                                </select>
                                <div class="invalid-feedback newsTags-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description">Description<span class="text-danger">*</span></label>
                                <textarea name="description" id="description" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? (count($article->news_contents) > 0) ? $article->news_contents->first()->description : '' : ''}}</textarea>
                                <div class="invalid-feedback description-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone">News Image<span class="text-danger">*</span></label>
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
                                <label for="media-dropzone" class="d-flex align-items-center">
                                    <label class="switch mb-0 me-2">
                                        
                                        <input type="checkbox" value="
                                            @if(isset($article) && isset($article->banner_image))
                                                1
                                            @else
                                                2
                                            @endif
                                        " name="banner_checkbox" data-input="bannercheck" data-name="article" @if(isset($article) && isset($article->banner_image)) checked @endif><span class="switch-state 
                                        @if(isset($article) && isset($article->banner_image)) 
                                        bg-success
                                        @else
                                        bg-danger
                                        @endif"></span>
                                        <input type="hidden" value="
                                            @if(isset($article) && isset($article->banner_image))
                                                1
                                            @else
                                                2
                                            @endif
                                        " name="banner_checkbox">
                                    </label>
                                    News Banner
                                </label>
                                <div id="banner-image-display" style="
                                    @if(isset($article) && isset($article->banner_image))
                                        display: block;
                                    @else
                                        display: none;
                                    @endif
                                ">
                                    <div class="dropzone dropzone-primary" id="banner-dropzone">
                                        <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                            <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                        </div>
                                    </div>
                                    <div class="dropzone-response-banner"></div>
                                    <div class="invalid-feedback images-error"></div>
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
    $('#nav-news').addClass('active');
    $("select[name='newsTags[]']").on('change', function() {
        $(this).parsley().validate();  // Revalidate the select box when change event occurs
    });
    $(".select2").select2();
    $("select#tags").select2( {
        dropdownParent: $('#tagsbox'),
        dropdownAutoWidth: !0,
        width:"90%",
        tags:true,
        createTag: function (tag) {
            // Check if the option is already there
            var found = false;
            $("#tags option").each(function() {
                if ($.trim(tag.term).toLowerCase() === $.trim($(this).text()).toLowerCase()) {
                    found = true;
                }
            });

            // Show the suggestion only if a match was not found
            if (!found) {
                return {
                    id: tag.term,
                    text: tag.term,
                    isNew: true
                };
            }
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
    var descriptionEditor;
    ClassicEditor.create(document.querySelector('#description'), editor_config).then( editor => {descriptionEditor = editor;
    descriptionEditor.model.document.on('change:data', () => {
            $('#description').val(descriptionEditor.getData());

            if(descriptionEditor.getData().trim() != ""){
                $('.invalid-feedback.description-error').text("");
            } else {
                $('.invalid-feedback.description-error').text("This field is required");
            }
        });
    }).catch( error => {console.error( error );});
    
    try {
        var uploadedDocumentMap = {}
        Dropzone.autoDiscover = false;
        window.mediadropzone = new Dropzone('#media-dropzone', {
            url: '{{ route('media.store') }}',
            params: {'mt':'news', 'nm':'News', 'tp':'image'},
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
                @if(isset($article->id))
                    $('.dropzone-response').append('<input type="hidden" name="images[]" data-media-name="{{$article->image}}" value="{{$article->image}}">')
                    var file = { name: "{{$article->image}}", size: {{$article->image_size}} };
                    this.options.addedfile.call(this, file)
                    this.options.thumbnail.call(this, file, "{{asset('storage/assets/images/news/'.$article->image)}}");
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

        const bannerDropzone = new Dropzone('#banner-dropzone', {
            url: '{{ route('media.store') }}',
            params: {'mt':'banner', 'nm':'Banner', 'tp':'image'},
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
                    $('.dropzone-response-banner').append('<input type="hidden" name="banner_images[]" data-media-name="' + response.original_name + '" value="' + response.media_id + '">');
                    uploadedDocumentMap[file.name] = response.original_name;
                    bannerDropzone.removeEventListeners();
                    $("input[data-input='bannercheck']").prop('disabled', true);
                }
            },
            error: function (file, message) {
                var error_message = 'Invalid File';
                if (message.errors) {
                    error_message = message.errors.file[0];
                }
                bannerDropzone.removeFile(file);
                functions.notification('failed', error_message);
            },
            removedfile: function (file) {
                $("input[data-input='bannercheck']").prop('disabled', false);
                file.previewElement.remove();
                var name = file.name || uploadedDocumentMap[file.name];
                $('.dropzone-response-banner').find('input[name="banner_images[]"][data-media-name="' + name + '"]').remove();
                $(".dz-hidden-input").prop("disabled", false);
                bannerDropzone.setupEventListeners();
            },
            init: function () {
                @if(isset($article->banner_image))
                    $('.dropzone-response-banner').append('<input type="hidden" name="banner_images[]" data-media-name="{{$article->banner_image}}" value="{{$article->banner_image}}">');
                    var file = { name: "{{$article->banner_image}}", size: {{$article->banner_image_size}} };
                    this.options.addedfile.call(this, file);
                    // this.options.thumbnail.call(this, file, "{{asset('storage/assets/images/news/banner/'.$article->banner_image)}}");
                    this.options.thumbnail.call(this, file, "{{ asset('storage/assets/images/news/banner/'.$article->banner_image) }}", function(img) {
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

$('form').parsley({   
}).on('form:validate', function (e) {
    var form = e.target;
    var isValid = true;
    if ($('.dropzone-response input[name="images[]"]').length === 0) {
        isValid = false;
        $('.images-error').text('Please upload a news image').show();
    } else {
        $('.images-error').hide();
    }
    return isValid;
});

</script>
@endsection