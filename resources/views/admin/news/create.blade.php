@extends('layouts.admin_app')

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <div class="card mb-4">
        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">NEW - news</h5>
            <div class="card-tools">
                <a href="{{ route('news.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>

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

                <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                    @csrf
                    @include('admin.news.form')
                    <div class="mb-3 text-end">
                        <button type="submit" name="insert" class="btn btn-success btn-flat">submit</button>
                        <button type="reset" class="btn btn-warning btn-flat">clear</button>
                        <a href="{{ route('news.index') }}" >
                            <button type="button" class="btn btn-danger btn-flat">back</button> 
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/ckeditor.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        
        // Toggle scheduled date field
        $('#is_scheduled').change(function() {
            if($(this).is(':checked')) {
                $('#scheduled_date_container').slideDown();
            } else {
                $('#scheduled_date_container').slideUp();
            }
        });
    });
    
    // Initialize CKEditor
    ClassicEditor
    .create(document.querySelector('.ckeditor'))
    .then(editor => {
        // console.log('Editor was initialized', editor);
    })
    .catch(error => {
        // console.error('Error during initialization of the editor', error);
    });
    
    // Slug generation function
    function makeSlug() {
        let title = $('#title').val();
        if(title) {
            let slug = title.toLowerCase()
                .replace(/[^\w\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
                .trim(); // Trim hyphens from ends
            
            $('#slug').val(slug);
        }
    }
    
    // Manual slug editing - if user manually changes slug, stop auto-generation
    $('#slug').on('input', function() {
        // You could add a flag here to stop auto-generation if needed
    });
    
    // Get Sub Categories
    function getSubCategory() {
        var category_id = $('select[name="category_id"]').val();
        $('#ajax_cat_message').html('<i class="fa fa-circle-o-notch fa-spin"></i> Loading...');

        if(category_id > 0) {
            $.ajax({
                url: "{{ url('admin/ajaxSubCategory') }}",
                type: "GET",
                data: {'category_id': category_id},
                dataType: "JSON",
                success: function(response) {
                    $('select[name="sub_category_id"]').html(response.options);
                    $('#ajax_cat_message').html('');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                    $('#ajax_cat_message').html('Error loading subcategories');
                }
            });
        }
    }

    // Get Districts based on Division
    function getDistricts() {
        var division_id = $('select[name="division_id"]').val();

        if(division_id > 0) {
            $.ajax({
                url: "{{ url('admin/ajaxDistricts') }}",
                type: "GET",
                data: {'division_id': division_id},
                dataType: "JSON",
                success: function(response) {
                    $('select[name="district_id"]').html(response.options);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        }
    }
    
    // Toggle SEO fields
    function toggleSeoFields() {
        $('#seo_fields').slideToggle();
        $('#seo_arrow').toggleClass('fa-chevron-down fa-chevron-up');
    }
    
    // Ensure only one primary image is selected
    $('input[name="is_primary_1"], input[name="is_primary_2"], input[name="is_primary_3"]').change(function() {
        if($(this).is(':checked')) {
            let name = $(this).attr('name');
            $('input[name="is_primary_1"], input[name="is_primary_2"], input[name="is_primary_3"]').not(this).prop('checked', false);
        }
    });
    
    // ========== Existing functions from your original script ==========
    
    //===SIZE (keep if needed)
    function getSizes(){
        var sizegrouop = $('select[name="size_id"]').val();
        $('#groupSizesHolder').html('<i class="fa fa-circle-o-notch fa-spin"></i> loading....');
        if(sizegrouop>0){
            $.ajax({
                url: "{{ url('admin/ajaxSizes') }}",
                type: "GET",
                data: {'size_grouop_id':sizegrouop},
                dataType: "JSON",
                success: function (response) {
                    $('#groupSizesHolder').html(response.siz);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        }
    }

    //==TAG (keep if needed)
    function chkUnchkTag(){
        $( 'input[name="tag"]' ).each(function() {
            if ($(this).is(':checked')) {
                $(this).closest("label").removeClass('btn-light');
                $(this).closest("label").addClass('btn-info');
            }else{
                $(this).closest("label").removeClass('btn-info');
                $(this).closest("label").addClass('btn-light');
            }
        });       
    }

    function removeThis(ths){
        $(ths).closest("div").remove();
        makeVarient();
    }
    
    //=== (keep other existing functions as needed)
    
    $(function() {
        $( 'input[name="news_name"]' ).keyup(makeSlug);
        $( 'input[name="design"]' ).keyup(makeSlug);
        $( 'select[name="brand_id"]' ).change(makeSlug);
        $( 'select[name="season_id"]' ).change(makeSlug);
        $( 'input[name="gender_id"]' ).change(makeSlug);
        $( 'select[name="sub_category_id"]' ).change(makeSlug);
    });

    function makeSlug(){
        var newsSlug = '';        
        if($( 'select[name="brand_id"]' ).val() > 0 ){
            newsSlug += $( 'select[name="brand_id"]' ).find(":selected").text()+' ';
        }
        if($( 'select[name="season_id"]' ).val() > 0 ){
            newsSlug += $( 'select[name="season_id"]' ).find(":selected").text()+' ';
        }
        if($( 'select[name="gender_id"]' ).val() > 0 ){
            newsSlug += $( 'select[name="gender_id"]' ).find(":selected").text()+' ';
        }        
        if($( 'select[name="sub_category_id"]' ).val() > 0 ){
            newsSlug += $( 'select[name="sub_category_id"]' ).find(":selected").text()+' ';
        }
        if( $( 'input[name="news_name"]' ).val() != '' ){
            newsSlug += $( 'input[name="news_name"]' ).val()//.val().replace(' ', '-');
        }
        newsSlug = newsSlug.toLowerCase();
        newsSlug = newsSlug.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');
        $( 'input[name="slug"]' ).val( newsSlug );
    }

    //===VARIANT (keep if needed for other functionality)
    function makeVariantSizeColor() {
        // Your existing variant function
        // ... (keep as is)
    }
    
    function chkUnchkMe(){
        $( 'input[name^="order_sizes"]' ).each(function() {
            if ($(this).is(':checked')) {
                $(this).closest("label").removeClass('btn-light');
                $(this).closest("label").addClass('btn-info');
            }else{
                $(this).closest("label").removeClass('btn-info');
                $(this).closest("label").addClass('btn-light');
            }
        });       
    }
    
    // Helper function to calculate Cartesian product
    function cartesiannews(arrays) {
        return arrays.reduce((acc, curr) => {
            return acc.flatMap(x => curr.map(y => [...x, y]));
        }, [[]]).filter(arr => arr.length > 0);
    }
    
    //===VARIANT END

    $(function setVariantValu() {
        $('input[name="quantity"], input[name="price"]').on('keyup', function(){
            let name = $(this).attr('name');
            let valu = $(this).val();
            
            if(name == 'quantity'){
                $('.quantity').val(valu);
            }else if(name == 'price'){
                $('.price').val(valu);
            }
        });
    });

    //checkSizeAll order_sizes
    function checkSizeAll(chkbox){
        let isChecked = $(chkbox).is(':checked');
        $('input[name="order_sizes[]"]').each(function(){
            $(this).prop('checked', isChecked);
        });
        makeVariantSizeColor();
        chkUnchkMe();
    }
</script>
@endpush

