@extends('layouts.admin_app')

@section('content')
    {{-- ERROR MESSAGE --}}
    @if(session()->has('failures'))
        <div class="col-12 p-3 bg-secondary mb-2">
            <table class="table table-bordered m-0">
                <thead>
                    <tr>
                        <th class="p-1 fs-8 bg-danger text-white">Row</th>
                        <th class="p-1 fs-8 bg-danger text-white">Attribute</th>
                        <th class="p-1 fs-8 bg-danger text-white">Errors</th>
                        <th class="p-1 fs-8 bg-danger text-white">Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session()->get('failures') as $failure)
                        <tr>
                            <td class="p-1 fs-8 text-danger">{{ $failure->row() }}</td>
                            <td class="p-1 fs-8 text-danger">{{ $failure->attribute() }}</td>
                            <td class="p-1 fs-8 text-danger">
                                <ul class="mb-0">
                                    @foreach($failure->errors() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="p-1 fs-8 text-danger">{{ $failure->values()[$failure->attribute()] ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    {{-- ERROR MESSAge end --}}

    <div class="card mb-4">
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
                                <th>Status</th>
                                <th class="remove">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $val)
                                    <tr>
                                        <td class="align-middle" scope="row">1</td>
                                        <td class="align-middle"><img src="{{ asset('storage/users/'.$val->profile) }}" class="img-fluid img-thumbnail" alt="" style="width: 50px;"></td>
                                        <td class="align-middle">{{ $val->name }}</td>
                                        <td class="align-middle">{{ $val->email }}</td>
                                        <td class="align-middle">{{ $val->phone }}</td>
                                        <td class="align-middle"></td>
                                        <td class="align-middle remove">
                                            <form method="POST" action="{{ route('users.destroy',$val->id) }}" class="d-inline-flex m-0">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm bi bi-trash btndelete"></button>
                                            </form>
                                            <a href="{{ route('users.edit', $val->id) }}"><button class="btn btn-warning btn-sm bi bi-pencil-square"></button></a>
                                            <a href="{{ route('users.show', $val->id) }}"> <button class="btn btn-info btn-sm bi bi-eye"></button></a>
                                            @if( $val->is_active)
                                                <a href="{{ route('usr.isactive', ['status' => 0, 'id' => $val->id]) }}"><button class="btn btn-light btn-sm bi bi-check-square"></button></a>
                                            @else
                                                <a href="{{ route('usr.isactive', ['status' => 1, 'id' => $val->id]) }}"><button class="btn btn-primary btn-sm bi bi-x-square"></button></a>
                                            @endif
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
    </div>
    

    {{-- EXCEL MODAL CREATE --}}
    <div class="modal fade myModal" id="excelModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">EXCEL File upload.</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data" class="p-3">
                @csrf
                <label class="form-label ">User EXL File</label>
                <input type="file" class="form-control border-0 gray @error('users_excel') is-invalid @enderror" name="users_excel" />
                @error('users_excel')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <div class="mt-3 mb-3 text-center">
                    <button type="submit" class="btn btn-info btn-block"><i class="fa fa-save"></i> Update Varient</button>
                </div>          
            </form>
            </div>
        </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
