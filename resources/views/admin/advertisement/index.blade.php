@extends('layouts.admin_app')

@section('searchbar')
    <div class="row" id="searchbar_holder" style="display:<?=($search->srcText!=''||$search->srcGender_id!=''||$search->srcCategory!=''||$search->srcSubCategory_id!='') ? '' : 'none'?>" >
        <div class="col-md-12">
            <div class="card text-white bg-info mb-3">
                
                <div class="card-body">
                    <form method="GET" action="{{ route('advertisement.index') }}" enctype="multipart/form-data">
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
                                <label>Date From</label>
                                <input type="date" class="form-control" name="srcDateFrom" placeholder=" Search Date" value="{{ old('srcDateFrom', isset($search) ? $search->srcDateFrom : '') }}">
                            </div> 
                            
                            <div class="col-md-2">
                                <label>Date To</label>
                                <input type="date" class="form-control" name="srcDateTo" placeholder=" Search Date To" value="{{ old('srcDateTo', isset($search) ? $search->srcDateTo : '') }}">
                            </div> 

                            <div class="col-md-1 text-end">
                                <button type="submit" name="insert" class="btn btn-light btn-flat"> <i class="bi bi-search"></i></button>
                                <a href="{{ route('advertisement.index') }}" class="btn btn-secondary btn-flat"><i class="bi bi-x-lg"></i></a>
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
            <h5 class="card-title">ADVERTISEMENT</h5>
            <div class="card-tools">
                <a class="btn btn-info btn-sm bi bi-bug-fill" onclick="pop_infoModel()"></a>
                <a href="{{ route('advertisement.create') }}" class="btn btn-info btn-sm bi bi-plus-lg"></a>
                <a href="{{ route('advertisement.index') }}" class="btn btn-info btn-sm bi bi-arrow-repeat"></a>

                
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
                                    <th>File</th>
                                    <th>Title</th>
                                    <th>Section</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Order</th>
                                    <th class="remove">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $val)
                                    <tr>
                                        <td class="align-middle" scope="row">{{ $val->iteration }}</td>
                                        <td class="align-middle">
                                            @if($val->file_type == 2)
                                                <video class="img-fluid img-thumbnail" controls muted  style="max-height: 100px; max-width: 200px;">
                                                    <source src="{{ asset('storage/advertisement/'.$val->file_name ) }}" type="video/mp4">
                                                </video>
                                            @else
                                                <img src="{{ asset('storage/advertisement/'.$val->file_name ) }}" class="img-fluid img-thumbnail" alt="" style="max-height: 100px; max-width: 200px;">
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <h6 class="m-0 p-0 text-info">Title : </h6>
                                            {{ $val->title }}
                                            <h6 class="m-0 p-0 text-info">Sub-Title : </h6>
                                            {{ $val->sub_title }}
                                        </td>
                                        <td class="align-middle">
                                            {{ ($val->ad_section>0) ? adSection($val->ad_section) : '' }}
                                        </td>                                        
                                        <td class="align-middle">
                                            {{ ($val->category>0) ? newsCategory($val->category) : 'N/A' }}
                                        </td>
                                        <td class="align-middle">
                                            <div>Start : {{ $val->ad_start }}</div>
                                            <div>End : {{ $val->ad_end }}</div>
                                        </td>
                                        
                                        <td class="align-middle">{{ $val->order }}</td>
                                        <td class="align-middle remove">  

                                            <form method="POST" action="{{ route('advertisement.destroy',$val->id) }}" class="d-inline-flex m-0">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm bi bi-trash btndelete"></button>
                                            </form>

                                            <a href="{{ route('advertisement.edit', $val->id) }}"><button class="btn btn-danger btn-sm bi bi-pencil-square"></button></a>
                                            <a href="{{ route('advertisement.show', $val->id) }}"> <button class="btn btn-info btn-sm bi bi-eye"></button></a>
                                            
                                            @if( $val->is_active)
                                                <a href="{{ route('adv.isactive', ['status' => 0, 'id' => $val->id]) }}"><button class="btn btn-light btn-sm bi bi-check-square"></button></a>
                                            @else
                                                <a href="{{ route('adv.isactive', ['status' => 1, 'id' => $val->id]) }}"><button class="btn btn-primary btn-sm bi bi-x-square"></button></a>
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

    {{-- INFO MODAL --}}
    <div class="modal fade myModal" id="ifoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content" style="width:700px;">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Advertisement section</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="p-3 text-danger">
                    video or image both can be uploaded | max file size 10mb | recommended format mp4 for video and jpg/png for image 
                </div>

                <table class="table table-border">
                    <tr>
                        <td colspan="2" class="bg-danger text-light p-2">
                            Home | Advertisement | News | Gallery | Video | Poll
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="py-2">
                            <b>Top section of the page. Full width.</b>
                            <h4 class="text-center border bg-info">SECTION 01</h4>
                            <div class="text-danger">8.8 : 1 ration size <br>(eg: 880x100, 1760x200, 3520x400 etc)</div>
                        </td>
                    </tr>                    
                    <tr>
                        <td class="py-2" style="width:70%">
                            <b>Body Wider column.<br> Left or Right</b>
                            <h4 class="text-center border bg-info">SECTION 02</h4>
                            <div class="text-danger">6.8:1 <br>(eg: 680x100, 1360x200 etc)</div>
                        </td>
                        <td class="py-2">
                            <b>Body Narrower column. <br> Left or Right</b>
                            <h4 class="text-center border bg-info">SECTION 03</h4>
                            <div class="text-danger">1.75 : 1  <br>(eg: 350x200, 700x400 etc)</div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="py-2">
                            <b>Footer section of the page. Full width.</b>
                            <h4 class="text-center border bg-info">SECTION 04</h4>
                            <div class="text-danger">8.8 : 1 ration size (eg: 880x100, 1760x200, 3520x400 etc)</div>
                        </td>
                    </tr> 
                </table>


            </div>
        </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    //==CATEGORY !this url is also use in advertisement form page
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

    //ADD FILE / IMG
    function pop_infoModel(orderid){
        $('#ifoModal').modal('show');
    }
</script>
@endpush
