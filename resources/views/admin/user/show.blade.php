@extends('layouts.admin_app')

@section('content')

    {{-- HEARER --}}
    <div class="card-header">
        <h5 class="card-title">USER - VIEW</h5>
        <div class="card-tools">
            <a href="{{ route('users.index') }}"><button class="btn btn-info btn-sm bi bi-list-ol"></button></a>

            <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
            </button>
            <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>


    {{-- BODY --}}
    <div class="card-body">
        <div class="row">
            <table class="table">
                <tr>
                    <td colspan="2">
                        <img src="{{ asset('uploads/users/'.$data->profile) }}" class="img-fluid img-thumbnail" alt="" style="width: 50px;">
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px">Name</td>
                    <td>: {{ $data->name }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: {{ $data->email }}</td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>: {{ $data->phone }}</td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td>: {{ $data->gender }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="card-footer">
        <div class="row">
            <a href="{{ route('users.index') }}" class="btn btn-warning bi bi-arrow-left-square-fill"> Back</a>
        </div>
    </div>
    




@endsection
