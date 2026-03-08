@extends('layouts.admin_app')

@section('content')
    <div class="card mb-4">
        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">CATEGORY</h5>
            <div class="card-tools">
                <a href="{{ route('category.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>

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

                <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                    @csrf
                    @include('admin.category.form')
                    <div class="mb-3 text-end">
                        <button type="submit" name="insert" class="btn btn-success btn-flat">submit</button>
                        <button type="reset" class="btn btn-warning btn-flat">clear</button>
                        <a href="{{ route('category.index') }}" >
                            <button type="button" class="btn btn-danger btn-flat">back</button> 
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $( 'select[name="genders_id"]' ).change(makeSlug);
            $( 'select[name="categories_id"]' ).change(makeSlug);
            $( 'input[name="category_name"]' ).keyup(makeSlug);
        });

        // $('input[name="category_name"]').on( "keyup", function() {
        //     var brandname = $(this).val().toLowerCase();
        //     var brandname = brandname.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');
        //     $('input[name="slug"]').val( brandname );
        // } ); 

        
        function makeSlug(){
            var categoryslug = '';

            if($( 'select[name="genders_id"]' ).val() > 0 ){
                categoryslug += $( 'select[name="genders_id"]' ).find(":selected").text()+' ';
            }

            if($( 'select[name="categories_id"]' ).val() > 0 ){
                categoryslug += $( 'select[name="categories_id"]' ).find(":selected").text()+' ';
            }

            if( $( 'input[name="category_name"]' ).val() != '' ){
                categoryslug += $( 'input[name="category_name"]' ).val()//.val().replace(' ', '-');
            }
            
            categoryslug = categoryslug.toLowerCase();
            categoryslug = categoryslug.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');

            $( 'input[name="slug"]' ).val( categoryslug );
        }
    </script>
@endpush
