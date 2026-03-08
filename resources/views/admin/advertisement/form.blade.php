@php
    $file_name = $data->file_name ?? null;
@endphp
<div class="row">

        <div class="col-md-3 mb-2">                    
            <div id="preview_holder" style="height:120px">
                @if(isset($data))
                    @if($data->file_type === \App\Models\admin\Advertisement::TYPE_VIDEO)
                        <video class="img-fluid img-thumbnail" controls autoplay muted loop style="height:100%">
                            <source src="{{ asset('storage/advertisement/'.$data->file_name) }}">
                        </video>
                    @else
                        <img src="{{ asset('storage/advertisement/'.$data->file_name) }}" class="img-fluid img-thumbnail" style="height:100%">
                    @endif
                @endif
            </div>                 

            <label class="form-label">Select File</label>

            <input type="file" class="form-control border-0 gray @error('file_name') is-invalid @enderror"
                id="file_name" name="file_name" accept="image/*,video/*" onchange="previewFile(this)" />

            {{-- progress bar for chunk upload --}}
            <div id="upload_progress_container" style="display:none; margin-top:10px;">
                <label class="form-label">Upload Progress</label>
                <div class="progress" style="height:25px;">
                    <div id="upload_progress_bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                         role="progressbar" style="width:0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        <span id="upload_progress_text" style="color:black; font-weight:bold;">0%</span>
                    </div>
                </div>
                <small id="upload_status_text" class="form-text text-muted">Uploading...</small>
            </div>

            {{-- hidden inputs to receive filename and type from chunk upload --}}
            <input type="hidden" name="uploaded_file_name" id="uploaded_file_name" value="{{ old('uploaded_file_name') }}">
            <input type="hidden" name="uploaded_file_type" id="uploaded_file_type" value="{{ old('uploaded_file_type') }}">

            @error('file_name')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>



        <div class="col-md-9">
            <div class="row">
                
                <div class="col-md-3 mb-2">
                    <h6 class="mb-3">AD Section</h6>
                    <select name="ad_section" class="form-control" require>
                        <option value="">Select Section</option>
                        @foreach (adSection() as $sKey => $ad_section)
                            <option value="{{ $sKey }}" {{ old('ad_section', $data->ad_section ?? '') == $sKey ? 'selected' : '' }}>{{ $ad_section }}</option>
                        @endforeach
                    </select>
                    @error('ad_section')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="col-md-3 mb-2">            
                    <h6 class="mb-3">Start Date</h6>
                    <input type="date" name="ad_start" class="form-control" value="{{ old('ad_start', $data->ad_start ?? date('Y-m-d')) }}" require />
                    @error('ad_start')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="col-md-3 mb-2">            
                    <h6 class="mb-3">End Date</h6>
                    <input type="date" name="ad_end" class="form-control" value="{{ old('ad_end', $data->ad_end ?? date('Y-m-d')) }}" require />
                    @error('ad_end')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-md-3 mb-2">            
                    <h6 class="mb-3">Order</h6>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $data->order ?? 0) }}" require />
                    @error('order')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div> 

                <div class="col-md-3 mb-2">
                    <h6 class="mb-3">Category</h6>
                    <select name="category" class="form-control" require>
                        <option value="">Select Category</option>
                        @foreach (newsCategory() as $catKey => $category)
                            <option value="{{ $catKey }}" {{ old('category', $data->category ?? '') == $catKey ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-md-9 mb-2">            
                    <h6 class="mb-3">Link</h6>
                    <input name="ad_link" class="form-control" value="{{ old('ad_link', $data->ad_link ?? '') }}" require />
                    @error('ad_link')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-md-12 mb-2">            
                    <h6 class="mb-3">Title</h6>
                    <input name="title" class="form-control" value="{{ old('title', $data->title ?? '') }}" require />
                    @error('title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

            </div>
        </div>

        
        <div class="col-md-12 mb-2">            
            <h6 class="mb-3">Sub-Title</h6>
            <input name="sub_title" class="form-control" value="{{ old('sub_title', $data->sub_title ?? '') }}" />
            @error('sub_title')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        
</div>

