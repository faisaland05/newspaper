@extends('layouts.admin_app')

@section('content')
    <div class="card mb-4">
        
        {{-- HEADER --}}
        <div class="card-header">
            <h5 class="card-title">DASHBORD</h5>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
        
        {{-- LIST TABLE --}}
        <div class="card-body">
            <div class="row">
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="card-footer">
            <div class="row">
                
            </div>
        </div>

    </div>
@endsection
