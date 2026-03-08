@php
    $image1 = $data->productFile[0]['file_name'] ?? null;
    $image2 = $data->productFile[1]['file_name'] ?? null;
    $image3 = $data->productFile[2]['file_name'] ?? null;
@endphp
<div class="row">

    <div class="col-md-9">
        <div class="row">
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Date</h6>
                <input type="date" name="news_date" class="form-control" value="{{ old('news_date', $data->news_date ?? date('Y-m-d')) }}" require />
                @error('news_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Type</h6>
                <select name="news_type" class="form-control" require>
                    <option value="">Select Category</option>
                    @foreach (newsType() as $typeKey => $type)
                        <option value="{{ $typeKey }}" {{ old('news_type', $data->news_type ?? '') == $typeKey ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('news_type')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>            
            <div class="col-md-3 mb-3">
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
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Division</h6>
                <select name="division" class="form-control">
                    <option value="">Select Division</option>
                    @foreach (newsDivision() as $catKey => $category)
                        <option value="{{ $catKey }}" {{ old('division', $data->division ?? '') == $catKey ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
                @error('division')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>


            <div class="col-md-12 mb-3">            
                <h6 class="mb-3">Title</h6>
                <input name="title" class="form-control" value="{{ old('title', $data->title ?? '') }}" require />
                @error('title')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-10 mb-3">            
                    <h6 class="mb-3">Sub-Title</h6>
                    <input name="sub_title" class="form-control" value="{{ old('sub_title', $data->sub_title ?? '') }}" />
                    @error('sub_title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-md-2 mb-3">            
                    <h6 class="mb-3">Is Featured</h6>
                    <label class="d-block pt-3"> 
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $data->is_featured ?? '') == 1 ? 'checked' : '' }} /> Featured</label>
                </div>
            </div>
            <div class="col-md-12">            
                <h6 class="mb-3">description</h6>
                <textarea name="description" class="ckeditor form-control" rows="10" style="width: 100%;" require>{{ old('description', $data->newsData['description'] ?? '') }}</textarea>
            </div>
        </div>
    </div>
    

    <!--  -->
    <div class="col-md-3">
        <div class="border p-3 mb-3">
            <div class="mb-3">                    
                <div class="col-12" style="height:60px;">                        
                    <img src="{{ asset('storage/news/'.(isset($data) ? $image1 : '')) }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image1">
                </div>                    
                <label class="form-label ">Image 01</label>
                <input type="file" class="form-control border-0 gray @error('image1') is-invalid @enderror" name="image1" onchange="document.getElementById('image1').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image1" value="{{ $image1 }}" />
                @error('image1')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <div class="col-12" style="height:60px;">
                    <img src="{{ asset('storage/news/'.(isset($data) ? $image2 : '')) }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image2">
                </div>
                <label class="form-label ">Image 02</label>
                <input type="file" class="form-control border-0 gray @error('image2') is-invalid @enderror" name="image2" onchange="document.getElementById('image2').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image2" value="{{ $image2 }}" />
                @error('image2')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <div class="col-12" style="height:60px;">
                    <img src="{{ asset('storage/news/'.(isset($data) ? $image3 : '')) }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image3">
                </div>
                <label class="form-label ">Image 03</label>
                <input type="file" class="form-control border-0 gray @error('image3') is-invalid @enderror" name="image3" onchange="document.getElementById('image3').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image3" value="{{ $image3 }}" />
                @error('image3')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>

</div>

