@extends('layouts.app')

@section('content')

    {{-- HEADER --}}
    <div class="row page-header mt-1">
        <h4 class="col-md-3 gerp-page-title">User show</h4>
        <div class="col-md-3 text-end"></div>        
        <div class="col-md-6 text-end">
            {{-- <a onclick="displayForm()"><button class="btn btn-gerp btn-sm">add</button></a> --}}
        </div>

        <ul class="pathflow">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a>Company</a></li>
            <li><a>User</a></li>
        </ul>
    </div>



    <div class="col-md-12 p-3">
        <table class="table">
            <tr>
                <td colspan="2">
                    <img src="{{ asset('uploads/users/'.$data->profile) }}" class="img-fluid img-thumbnail" alt="" style="width: 50px;">
                </td>
            </tr>
            <tr>
                <td>Name</td>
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
        </table>
        

        <div class="text-end">
            <a href="{{ route('users.index') }}" class="btn btn-gerp">Back</a>
        </div>        
    </div>

@endsection
