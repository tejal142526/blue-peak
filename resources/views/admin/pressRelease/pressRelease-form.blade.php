@extends('admin.master')
@section('title', 'Press Release | ')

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
<h3>{{ isset($article->id) ? 'Edit' : 'Create' }} Press Release</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('pressRelease.index') }}">Press Release</a></li>
<li class="breadcrumb-item">{{ isset($article->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($article->id) ? route('pressRelease.update',['pressRelease' => $article->id]) : route('pressRelease.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($article->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">Press Release Link<span class="text-danger">*</span></label>
                                <input class="form-control" id="link" name="link" type="text" placeholder="Press Release Link" value="{{isset($article->id) ? $article->url : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 150]" data-parsley-length-message="Minimum 10 character and Maximum 150 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="10" maxlength="150" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                <div class="invalid-feedback articletitle-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">Press Release Title<span class="text-danger">*</span></label>
                                <input class="form-control" id="articletitle" name="articletitle" type="text" placeholder="Press Release Title" value="{{isset($article->id) ? $article->title : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[10, 100]" data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="10" maxlength="100" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                <div class="invalid-feedback articletitle-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="description">Description<span class="text-danger">*</span></label>
                                <textarea name="description" id="description" data-parsley-required="false" data-parsley-trigger="keyup change" autocomplete="nope" data-parsley-errors-container=".invalid-feedback.description-error">{{isset($article->id) ? $article->content : ''}}</textarea>
                                <div class="invalid-feedback description-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="media-dropzone">Press Release Image<span class="text-danger">*</span></label>
                                <div class="dropzone dropzone-primary" id="media-dropzone" data-parsley-required="true">
                                    <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                        <h6>Drop images here or click to upload.</h6><span class="note needsclick">(Only <strong>jpg, jpeg, png</strong> with max size of <strong>1MB</strong> is allowed)</span>
                                    </div>
                                </div>
                                <div class="dropzone-response"></div>
                                <div class="invalid-feedback images-error"></div>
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
    $('#nav-pressRelease').addClass('active');
    {{-- $("select[name='newsTags[]']").on('change', function() {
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
    }); --}}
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
            params: {'mt':'pressRelease', 'nm':'Press Release', 'tp':'image'},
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
                    this.options.thumbnail.call(this, file, "{{asset('storage/assets/images/pressRelease/'.$article->image)}}");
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
    } catch (error) {
		console.log(error);
	}
</script>
@endsection