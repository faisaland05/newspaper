@extends('layouts.admin_app')

@section('content')

    {{-- HEADER --}}
    <div class="card-header">
        <h5 class="card-title">USER'S</h5>
        <div class="card-tools">
            <a href="{{ route('users.create') }}"  class="btn btn-info btn-sm bi bi-plus-lg"></a>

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
            @if(isset($records))
                <div class="table-responsive">
                    <table class="table table-hover m-0">
                        <thead>
                        <tr>
                            <th>SL.</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th class="remove">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $val)
                                <tr>
                                    <td class="align-middle" scope="row">1</td>
                                    <td class="align-middle"><img src="{{ asset('uploads/users/'.$val->profile) }}" class="img-fluid img-thumbnail" alt="" style="width: 50px;"></td>
                                    <td class="align-middle">{{ $val->name }}</td>
                                    <td class="align-middle">{{ $val->email }}</td>
                                    <td class="align-middle">{{ $val->phone }}</td>
                                    <td class="align-middle">{{ $val->gender }}</td>
                                    <td class="align-middle"></td>
                                    <td class="align-middle remove">
                                        <form method="POST" action="{{ route('users.destroy',$val->id) }}" class="d-inline-flex m-0">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger btn-sm bi bi-trash"></button>
                                        </form>
                                        <a href="{{ route('users.show', $val->id) }}"> <button class="btn btn-info btn-sm bi bi-eye"></button></a>
                                        <a href="{{ route('users.edit', $val->id) }}"><button class="btn btn-warning btn-sm bi bi-pencil-square"></button></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="card-footer">
        <div class="row">
            <nav aria-label="Page navigation example"><ul class="pagination justify-content-end">{{ $records->links() }}</ul></nav>
        </div>
    </div>

@endsection
