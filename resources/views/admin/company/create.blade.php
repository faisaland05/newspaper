@extends('layouts.admin_app')

@section('content')
    <div class="card mb-4">
        <div class="card mb-4">
            {{-- HEARER --}}
            <div class="card-header">
                <h5 class="card-title">COMPANY</h5>
                <div class="card-tools">
                    {{-- <a href="{{ route('company.show') }}"><button class="btn btn-info btn-sm bi bi-eye-fill"></button></a> --}}
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">

                    <form method="POST" action="{{ route('company.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                        @csrf
                        @include('admin.company.form')
                        <div class="mb-3 text-end">
                            <button type="submit" name="insert" class="btn btn-success btn-flat">submit</button>
                            <button type="reset" class="btn btn-warning btn-flat">clear</button>
                            <a href="{{ route('company.index') }}" >
                                <button type="button" class="btn btn-danger btn-flat">back</button> 
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
