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
<h3>Internal Grievance Password Change</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
{{-- <li class="breadcrumb-item"><a href="{{ route('caseStudies.index') }}">Case Study</a></li> --}}
<li class="breadcrumb-item">{{ "Password Change" }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <form action="{{route('passwordSubmit')}}" class="needs-validation" method="post" id="password_form">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">Password<span class="text-danger">*</span></label>
                                <input class="form-control" id="password" name="password" value="{{ old('password') }}" placeholder="Internal Grievance Password" data-parsley-required="true"  type="password" data-parsley-trigger="keyup change" data-parsley-length="[8, 100]" data-parsley-length-message="Minimum 8 character and Maximum 100 character is allowed" data-parsley-required-message="This field is required" data-parsley-errors-container=".invalid-feedback.password-error" minlength="8" maxlength="100" autocomplete="nope" data-parsley-pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$" data-parsley-pattern-message="Password must include uppercase, lowercase, number, and special character." required>
                                <div class="invalid-feedback password-error"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="articletitle">Confirm Password<span class="text-danger">*</span></label>
                                <input class="form-control" value="{{ old('password_confirmation') }}" data-parsley-trigger="keyup change" id="password_confirmation" name="password_confirmation" placeholder="Password Confirmation" data-parsley-required="true" type="password" data-parsley-trigger="keyup change" data-parsley-equalto="#password" data-parsley-errors-container=".invalid-feedback.password-mismatch-error"
                                data-parsley-equalto-message="Passwords do not match." data-parsley-required-message="This field is required" required>
                                <div class="invalid-feedback password-mismatch-error"></div>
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
    $('#nav-passwordChange').addClass('active');
    $('#password_form').parsley();
@endsection

@section('pagejsinner')
<script>
@if ($errors->any())
    @foreach ($errors->all() as $error)
        toastr.options.timeOut = 3000;
        toastr.error("{{$error}}")
    @endforeach
@endif

@if (session('success'))
    toastr.success({!! json_encode(session('success')) !!});
@endif
</script>
@endsection