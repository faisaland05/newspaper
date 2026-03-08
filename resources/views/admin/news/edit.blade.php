@extends('layouts.admin_app')
@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <div class="card mb-4">

        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">NEWS - EDIT</h5>
            <div class="card-tools">
                <a href="{{ route('news.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>
                <a href="{{ route('news.show', $data->id) }}"  class="btn btn-info btn-sm bi bi-eye"></a>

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
                <form method="POST" action="{{ route('news.update', $data->id) }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                    @csrf
                    @method('PUT')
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

    
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <b>টাইটেল ৬০ অক্ষরের মধ্যে</b>
                    <br>
                    'ঢাকায় ডেঙ্গু: আক্রান্ত ৫০০ ছাড়িয়েছে | আমার নিউজ'
                    <br>
                    <b>ডেসক্রিপশন ১৫৫ অক্ষরের মধ্যে</b>
                    <br>
                    রাজধানীতে ডেঙ্গু আক্রান্তের সংখ্যা বেড়ে ৫০০ ছাড়িয়েছে। কোন এলাকায় ঝুঁকি বেশি? কী করবেন? বিস্তারিত জানুন।
                    <br>
                    <b>কীওয়ার্ড ৫-১০টি</b>
                    <br>
                    ঢাকা ডেঙ্গু, ডেঙ্গুর প্রকোপ, এডিস মশা, ডেঙ্গু প্রতিরোধ
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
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

    // function makeSlug(){
    //     var newsSlug = '';        
    //     if($( 'select[name="category"]' ).val() > 0 ){
    //         newsSlug += $( 'select[name="category"]' ).find(":selected").text()+' ';
    //     }
    //     if( $( 'input[name="title"]' ).val() != '' ){
    //         newsSlug += $( 'input[name="title"]' ).val()//.val().replace(' ', '-');
    //     }
    //     newsSlug = newsSlug.toLowerCase();
    //     newsSlug = newsSlug.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');
    //     console.log(newsSlug);
        
    //     $( 'input[name="slug"]' ).val( newsSlug );
    // }
    
    function makeSlug() {
        var newsSlug = '';
        
        // শুধু টাইটেল নিন (ক্যাটাগরি বাদ দিন)
        if ($('input[name="title"]').val() != '') {
            newsSlug = $('input[name="title"]').val().trim();
        } else {
            return; // টাইটেল খালি হলে কিছু করবেন না
        }
        
        // বাংলা থেকে ইংরেজি ট্রান্সলিটারেশন
        newsSlug = bengaliToEnglish(newsSlug);
        
        // URL-ফ্রেন্ডলি করুন
        newsSlug = newsSlug.toLowerCase()
            .replace(/[^\w\s-]/g, '') // শুধু শব্দ, স্পেস, ড্যাশ রাখুন
            .replace(/\s+/g, '-')      // স্পেস -> ড্যাশ
            .replace(/-+/g, '-')       // একাধিক ড্যাশ -> এক ড্যাশ
            .replace(/^-|-$/g, '');    // শুরু/শেষের ড্যাশ রিমুভ
        
        console.log('Generated Slug:', newsSlug);
        $('input[name="slug"]').val(newsSlug);
    }

    // বাংলা থেকে ইংরেজি ট্রান্সলিটারেশন (সিম্পল ভার্সন)
    function bengaliToEnglish(text) {
        var charMap = {
            'া': 'a', 'ি': 'i', 'ী': 'i', 'ু': 'u', 'ূ': 'u',
            'ে': 'e', 'ৈ': 'oi', 'ো': 'o', 'ৌ': 'ou',
            'ক': 'k', 'খ': 'kh', 'গ': 'g', 'ঘ': 'gh', 'ঙ': 'ng',
            'চ': 'ch', 'ছ': 'chh', 'জ': 'j', 'ঝ': 'jh', 'ঞ': 'n',
            'ট': 't', 'ঠ': 'th', 'ড': 'd', 'ঢ': 'dh', 'ণ': 'n',
            'ত': 't', 'থ': 'th', 'দ': 'd', 'ধ': 'dh', 'ন': 'n',
            'প': 'p', 'ফ': 'ph', 'ব': 'b', 'ভ': 'bh', 'ম': 'm',
            'য': 'j', 'র': 'r', 'ল': 'l', 'শ': 'sh', 'ষ': 'sh',
            'স': 's', 'হ': 'h', 'য়': 'y', 'ং': 'ng', 'ঃ': '',
            '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4',
            '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9'
        };
        
        var result = '';
        for (var i = 0; i < text.length; i++) {
            result += charMap[text[i]] || text[i];
        }
        return result;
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
    //Model show
    function showModel(){
        $('#exampleModal').modal('show');
    }
</script>
@endpush

