@extends('layouts.admin_app')

@section('content')
    <div class="card mb-4">

        {{-- HEADER --}}
        <div class="card-header">
            <h5 class="card-title">CATEGORIES</h5>
            <div class="card-tools">
                <a href="{{ route('category.create') }}"  class="btn btn-info btn-sm bi bi-plus-lg"></a>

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
                        <table class="table table-hover mg-b-0">
                            <thead>
                            <tr>
                                <th>SL.</th>
                                <th>Image</th>
                                <th>Gender</th>
                                <th>Parent</th>
                                <th>Category Name</th>
                                <th>Category Slug</th>
                                <th>Sort</th>
                                <th>Status</th>
                                <th class="remove">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @php
                                    $x = 1;
                                @endphp
                                @foreach ($records as $val)
                                    <tr>
                                        <td class="align-middle" scope="row">{{ $x++ }}</td>
                                        <td class="align-middle">
                                            @if ( $val->category_image )
                                                <img src="{{ asset('storage/category/'.$val->category_image) }}" class="img-thumbnail" style="height:50px;">
                                            @endif                                            
                                        </td>
                                        <td class="align-middle">{{ ($val->gender_id>0) ? gerp_gender($val->gender_id) : 'N/A' }}</td>
                                        <td class="align-middle">{{ (isset($val->parent->category_name)) ? $val->parent->category_name : 'N/A' }}</td>
                                        <td class="align-middle">{{ $val->category_name }}</td>
                                        <td class="align-middle">{{ $val->category_slug }}</td>
                                        <td class="align-middle">{{ $val->sort_order }}</td>
                                        <td class="align-middle">{{ $val->status }}</td>
                                        <td class="align-middle text-end remove">
                                            @php
                                                if($val->category_id > 0){
                                                    @endphp
                                                    <form method="POST" action="{{ route('category.destroy',$val->id) }}" class="d-inline-flex">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm bi bi-trash"></button>
                                                    </form>                                                
                                                    @php
                                                }else{
                                                    echo '<button class="btn btn-secondary btn-sm bi bi-trash"></button>';
                                                }
                                            @endphp                                            
                                            <a href="{{ route('category.edit', $val->id) }}"><button class="btn btn-warning btn-sm bi bi-pencil-square"></button></a>
                                            @if( $val->is_active)
                                                <a href="{{ route('cat.isactive', ['status' => 0, 'id' => $val->id]) }}"><button class="btn btn-light btn-sm bi bi-check-square"></button></a>
                                            @else
                                                <a href="{{ route('cat.isactive', ['status' => 1, 'id' => $val->id]) }}"><button class="btn btn-primary btn-sm bi bi-x-square"></button></a>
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
@endsection
