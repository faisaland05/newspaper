@extends('layouts.app')

@section('content')

    {{-- HEADER --}}
    <div class="row page-header mt-1">
        <h4 class="col-md-3 gerp-page-title">User</h4>
        <div class="col-md-3 text-end"></div>        
        <div class="col-md-6 text-end">
            {{-- <a onclick="displayForm()"><button class="btn btn-gerp btn-sm">add</button></a> --}}
        </div>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Library</li>
            </ol>
        </nav>
    </div>

    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
        @csrf
        @include('user.form')

        <div class="mb-3 text-end">
            <button type="submit" name="insert" class="btn btn-gerp btn-flat">submit</button>
            <button type="reset" class="btn btn-warning btn-flat">clear</button>
            <a href="{{ route('users.index') }}" >
                <button type="button" class="btn btn-danger btn-flat">back</button> 
            </a>
        </div>
    </form>

@endsection
