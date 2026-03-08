@extends('layouts.admin_app')

@section('searchbar')
    <div class="row" id="searchbar_holder" style="display:<?=($search->srcText!=''||$search->srcGender_id!=''||$search->srcCategory!=''||$search->srcSubCategory_id!='') ? '' : 'none'?>" >
        <div class="col-md-12">
            <div class="card text-white bg-info mb-3">
                
                <div class="card-body">
                    <form method="GET" action="{{ route('news.index') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <label>Search Title / Sub-Title</label>
                                <input type="text" class="form-control" name="srcText" placeholder=" Search Text" value="{{ old('srcText', isset($search) ? $search->srcText : '') }}">
                            </div>                         
                            <div class="col-md-2">
                                <label>Search Category</label>
                                <select name="srcCategory" class="form-control select2 border-0 gray @error('srcCategory') is-invalid @enderror" onChange="getSubCategory()">
                                    <option value=""> SELECT CATEGORY </option>
                                    @foreach (newsCategory() as $catKey => $category)
                                        <option value="{{ $catKey }}" {{ old('srcCategory', $search->srcCategory ?? '') == $catKey ? 'selected' : '' }}>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>                            
                            <div class="col-md-2">
                                <label>Search Division</label>
                                <select name="srcDivision" class="form-control select2 border-0 gray @error('srcDivision') is-invalid @enderror">
                                    <option value=""> SELECT DIVISION </option>
                                    @foreach (newsDivision() as $divKey => $division)
                                        <option value="{{ $divKey }}" {{ old('srcDivision', $search->srcDivision ?? '') == $divKey ? 'selected' : '' }}>{{ $division }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Date From</label>
                                <input type="date" class="form-control" name="srcDateFrom" placeholder=" Search Date" value="{{ old('srcDateFrom', isset($search) ? $search->srcDateFrom : '') }}">
                            </div> 
                            
                            <div class="col-md-2">
                                <label>Date To</label>
                                <input type="date" class="form-control" name="srcDateTo" placeholder=" Search Date To" value="{{ old('srcDateTo', isset($search) ? $search->srcDateTo : '') }}">
                            </div> 

                            <div class="col-md-1 text-end">
                                <button type="submit" name="insert" class="btn btn-light btn-flat"> <i class="bi bi-search"></i></button>
                                <a href="{{ route('news.index') }}" class="btn btn-secondary btn-flat"><i class="bi bi-x-lg"></i></a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="card mb-4">

        {{-- HEADER --}}
        <div class="card-header">
            <h5 class="card-title">NEWS</h5>
            <div class="card-tools">
                <a href="{{ route('news.create') }}"  class="btn btn-info btn-sm bi bi-plus-lg"></a>
                <a href="{{ route('news.index') }}"  class="btn btn-info btn-sm bi bi-arrow-repeat"></a>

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
                                <th>Category</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>View</th>
                                <th class="remove">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $val)
                                    <tr>
                                        <td class="align-middle" scope="row">{{ $val->iteration }}</td>
                                        <td class="align-middle">
                                            @if ($val->newsImage)
                                                @foreach ($val->newsImage as $imVal)
                                                <img src="{{asset('storage/news/'.$imVal->file_name )}}" class="img-fluid img-thumbnail" alt="" style="height: 40px;">
                                                @endforeach
                                            @endif
                                        </td>
                                        
                                        <td class="align-middle">
                                            {{ ($val->category>0) ? newsCategory($val->category) : '' }}
                                        </td>
                                        <td class="align-middle">
                                            {{ ($val->news_type>0) ? newsType($val->news_type) : '' }}
                                        </td>
                                        <td class="align-middle">
                                            <h6 class="m-0 p-0 text-info">Title : </h6>
                                            {{ $val->title }}
                                            <h6 class="m-0 p-0 text-info">Sub-Title : </h6>
                                            {{ $val->sub_title }}
                                        </td>
                                        <td class="align-middle">{{ $val->news_date }}</td>
                                        <td class="align-middle">{{ $val->view_count }}</td>
                                        <td class="align-middle remove" style="width: 150px;">
                                            <form method="POST" action="{{ route('archive.store') }}" enctype="multipart/form-data" class="d-inline-flex m-0">
                                                @csrf
                                                <input type="hidden" name="news_id" value="{{ $val->id }}">
                                                <button class="btn btn-warning btn-sm bi bi-database-fill-up btnArchive"></button>
                                            </form>

                                            <form method="POST" action="{{ route('news.destroy',$val->id) }}" class="d-inline-flex m-0">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm bi bi-trash btndelete"></button>
                                            </form>

                                            <a href="{{ route('news.edit', $val->id) }}"><button class="btn btn-warning btn-sm bi bi-pencil-square"></button></a>
                                            <a href="{{ route('news.show', $val->id) }}"> <button class="btn btn-info btn-sm bi bi-eye"></button></a>
                                            
                                            @if( $val->is_active)
                                                <a href="{{ route('pro.isactive', ['status' => 0, 'id' => $val->id]) }}"><button class="btn btn-light btn-sm bi bi-check-square"></button></a>
                                            @else
                                                <a href="{{ route('pro.isactive', ['status' => 1, 'id' => $val->id]) }}"><button class="btn btn-primary btn-sm bi bi-x-square"></button></a>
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

@push('scripts')
<script>
    //==CATEGORY !this url is also use in news form page
    $('.btnArchive').click(function(e){
        e.preventDefault();

        var form = $(this).parents('form');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to Archive this !",
            icon: "danger",
            showCancelButton: true,
            confirmButtonColor: "#ffb407",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Archive !"
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit();
            }
        });        
    });
</script>
@endpush
