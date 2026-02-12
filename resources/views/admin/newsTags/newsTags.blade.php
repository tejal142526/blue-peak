@extends('admin.master')
@section('title', 'News Tags | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/sweetalert2.css')}}">
@endsection
@section('style')@endsection

@section('breadcrumb-title')
<h3>News Tags</h3>
@endsection

@section('breadcrumb-items')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li>
<li class="breadcrumb-item">News Tags</li>
@endsection

@section('content')
<div class="container-fluid product-wrapper">
    <div class="product-grid">
        <div class="feature-products">
            <div class="row">
                <div class="col-md-6 products-total">
                    <span class="d-none-productlist filter-toggle">Filters<span class="ml-2"><i class="toggle-data" data-feather="chevron-down"></i></span></span>
                </div>
            </div>
            <form method="get" action="{{ route('newsTags.index') }}">
                <div class="row">
                    <div class="col-md-9 col-sm-12">
                        <div class="form-group m-0">
                            <input class="form-control" type="search" placeholder="Search News Tags" name="search_article" value="@if(isset(request()->search_article)){{request()->search_article}}@endif" data-original-title="" title=""><i class="fa fa-search"></i>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 text-end">
                        <a class="btn btn-pill btn-primary btn-air-primary btn-lg btn-arcon" href="{{ route('newsTags.create') }}" role="button">Create News Tags</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="product-wrapper-grid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="best-seller-table responsive-tbl">
                                <div class="item">
                                    <div class="table-responsive product-list">
                                        <table class="table table-bordernone">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Name</th>
                                                   <!--  <th scope="col">Author</th>
                                                    <th scope="col">Resources</th>
                                                    <th scope="col">Tags Mapped</th> -->
                                                    {{-- <th scope="col">Status</th> --}}
                                                    <th class="text-start" scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(isset($tags) && count($tags) > 0)
                                                    @foreach($tags as $tag)
                                                        <tr>
                                                            <td>
                                                                {{@$tag->name ?? "-"}}
                                                            </td>
                                                            <td>
                                                                <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                                                    <a class="btn btn-primary btn-arcon" href="{{route('newsTags.edit',['newsTag' => $tag->id])}}" role="button">Edit</a>
                                                                    <button class="btn btn-outline-danger delete-article" data-article-type="News Tag" data-action="{{URL::signedRoute('newsTags.destroy', ['newsTag' => $tag->id])}}" type="button">Delete</button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="1"><h3 class="h3 txt-danger text-center">No Tags Found</h3></td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{asset('assets/admin/js/sweet-alert/sweetalert.min.js')}}"></script>
@endsection

@section('pagejsready')
    $('#nav-newsTags').addClass('active');
@endsection

@section('pagejsinner')
@endsection