@extends('layouts.admin_app')

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <div class="card mb-4">
        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">VIDEO NEW CREATE</h5>
            <div class="card-tools">
                <a href="{{ route('videonews.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>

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

                <form method="POST" action="{{ route('videonews.store') }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                    @csrf
                    @include('admin.video.form')
                    <div class="mb-3 text-end">
                        <button type="submit" name="insert" class="btn btn-success btn-flat">submit</button>
                        <button type="reset" class="btn btn-warning btn-flat">clear</button>
                        <a href="{{ route('videonews.index') }}" >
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
    });
    
    ClassicEditor
    .create(document.querySelector('.ckeditor'))
    .then(editor => {
        // console.log('Editor was initialized', editor);
    })
    .catch(error => {
        // console.error('Error during initialization of the editor', error);
    });
    
    //===SIZE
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

    //==TAG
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
    
    //==CATEGORY
    function getSubCategory(){
        var category_id = $('select[name="category_id"]').val();
        $('#ajax_cat_message').html('<i class="fa fa-circle-o-notch fa-spin"></i>');

        if(category_id>0){
            $.ajax({
                url: "{{ url('admin/ajaxSubCategory') }}",
                type: "GET",
                data: {'category_id':category_id},
                dataType: "JSON",
                success: function (response) {
                    $('select[name="sub_category_id"]').html(response.options);
                    $('#ajax_cat_message').html('');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        }
    }

    //===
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

    //===VARIANT
    function makeVariantSizeColor() {

        let sizes = [];
        let colors = [];

        // news info
        let news_name = getAbbreviation($('input[name="news_name"]').val());
        let news_design = getAbbreviation($('input[name="design"]').val());
        let timer = '<?= time() ?>';

        $('input[name="order_sizes[]"]:checked').each(function () {
            sizes.push({
                id: $(this).val(),
                name: $(this).val()
            });
            chkUnchkMe();
        });

        // collect colors (select)
        $('select[name="color_id[]"] option:selected').each(function () {
            colors.push({
                id: $(this).val(),
                name: $(this).text()
            });
        });
        
        // validation
        if (sizes.length === 0 ) {
            sizes.push({
                id: 0,
                name: 'NA'
            });
            // $('#varientHolder').html('');
            // return;
        }
        if (colors.length === 0) {
           colors.push({
                id: 0,
                name: 'NA'
            });
        }

        let html = '<div class="variants-container">';
        let index = 0;

        // size × color combination
        sizes.forEach(size => {
            colors.forEach(color => {

                let variantName = `${size.name}-${color.name}`.toUpperCase();
                let sku = `${news_name}-${news_design}-${size.name}-${color.name}`.toLowerCase() + timer;

                html += `
                <div class="variant-row mb-2" data-index="${index}">
                    <div class="row mt-2">
                        <div class="col-md-3">
                            <span class="badge bg-primary me-1">${size.name}</span>
                            <span class="badge bg-success">${color.name}</span>
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="variants[${index}][name]" class="form-control" value="${variantName}">
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="variants[${index}][sku]" class="form-control" value="${sku}">
                        </div>

                        <div class="col-md-2">
                            <input type="text" name="variants[${index}][barcode]" class="form-control">
                        </div>

                        <div class="col-md-1 p-0">
                            <input type="number" name="variants[${index}][quantity]" class="form-control">
                        </div>

                        <div class="col-md-1 p-0">
                            <input type="number" name="variants[${index}][price]" class="form-control">
                        </div>
                    </div>

                    <!-- hidden fields -->
                    <input type="hidden" name="variants[${index}][size]" value="${size.id}">
                    <input type="hidden" name="variants[${index}][color_id]" value="${color.id}">
                </div>
                `;

                index++;
            });
        });

        html += '</div>';
        $('#varientHolder').html(html);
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
    
    // Helper function to calculate Cartesian news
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

