@extends('layouts.admin_app')

@section('content')
<div class="card mb-4">

    {{-- HEADER --}}
    <div class="card-header">
        <h5 class="card-title">COMPANY - VIEW</h5>
        <div class="card-tools">
            {{-- <a href="{{ route('size.create') }}"  class="btn btn-info btn-sm bi bi-plus-lg"></a> --}}
            <a href="{{ route('company.edit', $data->id) }}"><button class="btn btn-warning btn-sm bi bi-pencil-square"></button></a>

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
            @if(isset($data))
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <td colspan="2">
                                <img src="{{ asset('storage/company/'.$data->company_logo) }}" class="img-thumbnail" style="height:150px;">
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 100px">Name</td>
                            <td>: {{ $data->company_name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 100px">Slogan</td>
                            <td>: {{ $data->company_slogan }}</td>
                        </tr>
                        <tr>
                            <td style="width: 100px">Short Name</td>
                            <td>: {{ $data->company_short_name }}</td>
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
                            <td>Address</td>
                            <td>: {{ $data->address }}</td>
                        </tr>
                        <tr>
                            <td>Country</td>
                            <td>: {{ $data->country }}</td>
                        </tr>
                        <tr>
                            <td>City</td>
                            <td>: {{ $data->city }}</td>
                        </tr>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="card-footer">
        <div class="row">
            
        </div>
    </div>

</div>
@endsection
