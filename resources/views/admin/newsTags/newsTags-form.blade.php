@extends('admin.master')
@section('title', 'News Tags | ')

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
<h3>{{ isset($tag->id) ? 'Edit' : 'Create' }} News Tags</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('newsTags.index') }}">News Tags</a></li>
<li class="breadcrumb-item">{{ isset($tag->id) ? 'Edit' : 'Create' }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form id="article_form" class="needs-validation" method="post" action="{{ isset($tag->id) ? route('newsTags.update',['newsTag' => $tag->id]) : route('newsTags.store') }}" data-parsley-validate novalidate>
                @csrf
                @if(isset($tag->id))
                    @method('PATCH')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="tagName">News Tag Name<span class="text-danger">*</span></label>
                                <input class="form-control" id="tagName" name="tagName" type="text" placeholder="News Tag Name" value="{{isset($tag->id) ? $tag->name : ''}}" data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[2, 100]" data-parsley-length-message="Minimum 2 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.articletitle-error" minlength="10" maxlength="100" autocomplete="nope" onkeyup="functions.to_slug('articletitle')" required>
                                <div class="invalid-feedback tagName-error"></div>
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
@endsection

@section('pagejsready')
    $('#nav-newsTags').addClass('active');
@endsection

@section('pagejsinner')@endsection