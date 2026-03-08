@extends('layouts.admin_app')
@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <div class="card mb-4">

        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">ADVERTISEMENT - EDIT</h5>
            <div class="card-tools">
                <a href="{{ route('advertisement.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>
                <a href="{{ route('advertisement.show', $data->id) }}"  class="btn btn-info btn-sm bi bi-eye"></a>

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
                <form method="POST" action="{{ route('advertisement.update', $data->id) }}" enctype="multipart/form-data" class="p-3" id="dataForm">
                    @csrf
                    @method('PUT')
                    @include('admin.advertisement.form')
                    <div class="mb-3 text-end">
                        <button type="submit" name="insert" class="btn btn-success btn-flat">submit</button>
                        <button type="reset" class="btn btn-warning btn-flat">clear</button>
                        <a href="{{ route('advertisement.index') }}" >
                            <button type="button" class="btn btn-danger btn-flat">back</button> 
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/resumablejs/resumable.js"></script>
<script>
    function previewFile(input)
    {
        let file = input.files[0];
        let holder = document.getElementById('preview_holder');

        if (!file) return;

        let url = URL.createObjectURL(file);

        if (file.type.startsWith('video')) {

            holder.innerHTML =
                `<video src="${url}" 
                        class="img-fluid img-thumbnail"
                        style="height:100%;" controls></video>`;

        } else {

            holder.innerHTML =
                `<img src="${url}" 
                    class="img-fluid img-thumbnail"
                    style="height:100%;">`;
        }
    }
</script>
<script>
    let resumable = new Resumable({
        target: "{{ route('ads.chunk.upload') }}",
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        chunkSize: 1 * 1024 * 1024, // 1MB (reduced from 2MB to stay under PHP upload_max_filesize)
        simultaneousUploads:3,
        testChunks:false
    });

    resumable.assignBrowse(
        document.getElementById('file_name')
    );

    let uploadComplete = false;
    let uploadTimeout = null;
    const submitBtn = document.querySelector('button[type="submit"]');

    resumable.on('fileAdded', function(file){
        previewFile({
            files:[file.file]
        });
        uploadComplete = false;
        uploadAttempted = true;
        document.getElementById('uploaded_file_name').value = '';
        document.getElementById('uploaded_file_type').value = '';
        if (submitBtn) submitBtn.disabled = true;
        
        // clear old timeout if any
        if (uploadTimeout) clearTimeout(uploadTimeout);
        
        // set a 5-minute timeout to prevent infinite waiting
        uploadTimeout = setTimeout(function(){
            console.warn('Upload timeout: chunk upload took too long');
            uploadComplete = true; // force completion
            if (submitBtn) submitBtn.disabled = false;
        }, 5 * 60 * 1000);
        
        resumable.upload();
    });

    resumable.on('fileProgress', function(file){
        const progress = Math.floor(file.progress() * 100);
        document.getElementById('upload_progress_bar').style.width = progress + '%';
        document.getElementById('upload_progress_bar').setAttribute('aria-valuenow', progress);
        document.getElementById('upload_progress_text').innerText = progress + '%';
        document.getElementById('upload_status_text').innerText = 'Uploading... ' + progress + '%';
        console.log(progress + '%');
        // don't mark uploadComplete here; wait for metadata (hidden field) instead
        // uploadComplete = true;
    
    });

    resumable.on('chunkSuccess', function(chunk){
        const text = chunk.xhr.responseText;
        try {
            const obj = JSON.parse(text);
            if (obj && obj.error) {
                document.getElementById('upload_progress_container').style.display = 'none';
                alert('Upload error: ' + obj.error);
                uploadComplete = true;
                if (uploadTimeout) clearTimeout(uploadTimeout);
                if (submitBtn) submitBtn.disabled = false;
                return;
            }
            if (obj && obj.filename) {
                document.getElementById('uploaded_file_name').value = obj.filename;
                document.getElementById('uploaded_file_type').value = obj.file_type;
                document.getElementById('upload_progress_bar').style.width = '100%';
                document.getElementById('upload_progress_text').innerText = '100%';
                document.getElementById('upload_status_text').innerText = 'Upload complete!';
                uploadComplete = true;
                if (uploadTimeout) clearTimeout(uploadTimeout);
                if (submitBtn) submitBtn.disabled = false;
            }
        } catch (e) {
            console.warn('Failed to parse chunk response', e);
            uploadComplete = true;
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    resumable.on('fileSuccess', function(file, message){

            try{
                let obj = JSON.parse(message);

                if(obj.filename){

                    document.getElementById('uploaded_file_name').value =
                        obj.filename;

                    document.getElementById('uploaded_file_type').value =
                        obj.file_type;
                }

            }catch(e){}

        });

    resumable.on('fileError', function(file, err){
        document.getElementById('upload_progress_container').style.display = 'none';
        uploadComplete = true;
        if (submitBtn) submitBtn.disabled = false;
        console.error('Resumable fileError', err);
        alert('Upload error: ' + err);
    });

    resumable.on('complete', function(){
        uploadComplete = true;
        console.log('Resumable complete event fired');
        if (submitBtn) submitBtn.disabled = false;
    });

    document.getElementById('dataForm').addEventListener('submit', function(e){
        const hasFile = resumable.files.length > 0;
        const fileUploaded = document.getElementById('uploaded_file_name').value !== '';
        
        if (hasFile && !fileUploaded && !uploadComplete) {
            e.preventDefault();
            alert('Upload still in progress. Please wait or try a smaller file.');
            return;
        }
        document.getElementById('upload_progress_container').style.display = 'none';
    });

</script>
@endpush

