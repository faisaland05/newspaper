@php
    //dd($data->newsImage);
    $image1 = $data->newsImage[0]['file_name'] ?? null;
    $image2 = $data->newsImage[1]['file_name'] ?? null;
    $image3 = $data->newsImage[2]['file_name'] ?? null;
    
    // Get primary image if exists
    $primaryImage = isset($data->newsImage) ? $data->newsImage->where('is_primary', true)->first() : null;
    $primaryImageName = $primaryImage ? $primaryImage->file_name : $image1;
@endphp

<div class="row">
    <div class="col-md-9">
        <div class="row">
            
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Date</h6>
                <input type="date" name="news_date" class="form-control" value="{{ old('news_date', $data->news_date ?? date('Y-m-d')) }}" required />
                @error('news_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Type</h6>
                <select name="news_type" class="form-control" required>
                    <option value="">Select Type</option>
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
                <select name="category" class="form-control" required onchange="getSubCategory()">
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
            
            <!-- 
            <div class="col-md-3 mb-3">
                <h6 class="mb-3">Sub Category</h6>
                <select name="sub_category" class="form-control">
                    <option value="">Select Sub Category</option>
                    @if(isset($data->sub_category))
                        @foreach (newsSubCategory($data->category ?? 0) as $subCatKey => $subCategory)
                            <option value="{{ $subCatKey }}" {{ old('sub_category', $data->sub_category ?? '') == $subCatKey ? 'selected' : '' }}>{{ $subCategory }}</option>
                        @endforeach
                    @endif
                </select>
                <span id="ajax_cat_message"></span>
                @error('sub_category')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div> -->
            
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Division</h6>
                <select name="division" class="form-control" onchange="getDistricts()">
                    <option value="">Select Division</option>
                    @foreach (newsDivision() as $divKey => $division)
                        <option value="{{ $divKey }}" {{ old('division', $data->division ?? '') == $divKey ? 'selected' : '' }}>{{ $division }}</option>
                    @endforeach
                </select>
                @error('division')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            
            <!-- 
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">District</h6>
                <select name="district_id" class="form-control">
                    <option value="">Select District</option>
                    @if(isset($data->district_id))
                        @foreach (newsDistrict($data->division ?? 0) as $distKey => $district)
                            <option value="{{ $distKey }}" {{ old('district_id', $data->district_id ?? '') == $distKey ? 'selected' : '' }}>{{ $district }}</option>
                        @endforeach
                    @endif
                </select>
                @error('district_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div> -->
            
            <!-- 
            <div class="col-md-3 mb-3">            
                <h6 class="mb-3">Reporter/Byline</h6>
                <select name="reporter_id" class="form-control select2">
                    <option value="">Select Reporter</option>
                    
                </select>
                @error('reporter_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div> -->

            <div class="col-md-12 mb-3">            
                <h6 class="mb-3">Title</h6>
                <input name="title" id="title" class="form-control" value="{{ old('title', $data->title ?? '') }}" required onkeyup="makeSlug()" />
                @error('title')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="col-md-12 mb-3">            
                <h6 class="mb-3">Sub-Title</h6>
                <input name="sub_title" class="form-control" value="{{ old('sub_title', $data->sub_title ?? '') }}" />
                @error('sub_title')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div> 
            
            <div class="row">
                <div class="col-md-10 mb-3">            
                    <h6 class="mb-3">Slug (URL)</h6>
                    <input name="slug" id="slug" class="form-control" value="{{ old('slug', $data->slug ?? '') }}" required />
                    <small class="text-info">Auto-generated from title, but you can edit manually</small>
                    @error('slug')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="col-md-2 mb-3">            
                    <h6 class="mb-3 text-danger">Set main banar</h6>
                    <select name="banar" class="form-control" onchange="getDistricts()">
                        <option value="">Select Banar</option>
                        <option value="1" {{ old('banar', $data->banar ?? '') == 1 ? 'selected' : '' }}>Large Banner</option>
                        <option value="2" {{ old('banar', $data->banar ?? '') == 2 ? 'selected' : '' }}>Small Banner</option>
                    </select>
                    @error('banar')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>          

            <!-- ======================== -->
            <!-- SEO Fields (Collapsible) -->
            <div class="col-md-12 mb-3 bg-warning py-1 bg--opacity-10">
                <div class="card">                    

                    <div class="card-header" style="cursor: pointer;" onclick="toggleSeoFields()">
                        <h6 class="mb-0 d-inline-block">SEO Settings <i class="fa fa-chevron-down" id="seo_arrow"></i></h6>
                        <i class="bi bi-window-fullscreen btn" onclick="showModel()"></i>                        
                    </div>
                    <div class="card-body" id="seo_fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <h6>Meta Title</h6>
                                <input name="meta_title" class="form-control" value="{{ old('meta_title', $data->meta_title ?? '') }}" />
                                <small class="text-muted">Leave empty to use news title (recommended: 50-60 characters)</small>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <h6>Meta Description</h6>
                                <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $data->meta_description ?? '') }}</textarea>
                                <small class="text-muted">Brief summary for search engines (recommended: 150-160 characters)</small>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <h6>Meta Keywords</h6>
                                <input name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $data->meta_keywords ?? '') }}" />
                                <small class="text-muted">Comma-separated keywords</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ======================== -->
            
            <div class="col-md-12">            
                <h6 class="mb-3">Description</h6>
                <textarea name="description" class="ckeditor form-control" rows="10" style="width: 100%;" required>{{ old('description', $data->newsData['description'] ?? '') }}</textarea>
            </div>
        </div>
    </div>
    
    <!-- Image Upload Section -->
    <div class="col-md-3">
        <div class="border p-3 mb-3">

            <div class="mb-3">
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_primary_1" value="1" class="form-check-input" id="primary_1" {{ $primaryImageName == $image1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="primary_1">Set as Primary Image</label>
                </div>
                <div class="col-12" style="height:60px;">                        
                    <img src="{{ $image1 ? asset('storage/news/'.$image1) : asset('assets/img/no-image.png') }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image1">
                </div>                    
                <label class="form-label mt-2">Image 01</label>
                <input type="file" class="form-control border-0 gray @error('image1') is-invalid @enderror" name="image1" onchange="document.getElementById('image1').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image1" value="{{ $image1 }}" />
                <input type="text" name="caption_1" class="form-control mt-2" placeholder="Image caption" value="{{ $data->newsImages[0]['caption'] ?? '' }}" />
                <input type="text" name="alt_text_1" class="form-control mt-2" placeholder="Alt text (SEO)" value="{{ $data->newsImages[0]['alt_text'] ?? '' }}" />
                @error('image1')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_primary_2" value="1" class="form-check-input" id="primary_2" {{ $primaryImageName == $image2 ? 'checked' : '' }}>
                    <label class="form-check-label" for="primary_2">Set as Primary Image</label>
                </div>
                <div class="col-12" style="height:60px;">
                    <img src="{{ $image2 ? asset('storage/news/'.$image2) : asset('assets/img/no-image.png') }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image2">
                </div>
                <label class="form-label mt-2">Image 02</label>
                <input type="file" class="form-control border-0 gray @error('image2') is-invalid @enderror" name="image2" onchange="document.getElementById('image2').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image2" value="{{ $image2 }}" />
                <input type="text" name="caption_2" class="form-control mt-2" placeholder="Image caption" value="{{ $data->newsImages[1]['caption'] ?? '' }}" />
                <input type="text" name="alt_text_2" class="form-control mt-2" placeholder="Alt text (SEO)" value="{{ $data->newsImages[1]['alt_text'] ?? '' }}" />
                @error('image2')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_primary_3" value="1" class="form-check-input" id="primary_3" {{ $primaryImageName == $image3 ? 'checked' : '' }}>
                    <label class="form-check-label" for="primary_3">Set as Primary Image</label>
                </div>
                <div class="col-12" style="height:60px;">
                    <img src="{{ $image3 ? asset('storage/news/'.$image3) : asset('assets/img/no-image.png') }}" class="img-fluid img-thumbnail" alt="" style="height:100%;" id="image3">
                </div>
                <label class="form-label mt-2">Image 03</label>
                <input type="file" class="form-control border-0 gray @error('image3') is-invalid @enderror" name="image3" onchange="document.getElementById('image3').src = window.URL.createObjectURL(this.files[0])" />
                <input type="hidden" name="old_image3" value="{{ $image3 }}" />
                <input type="text" name="caption_3" class="form-control mt-2" placeholder="Image caption" value="{{ $data->newsImages[2]['caption'] ?? '' }}" />
                <input type="text" name="alt_text_3" class="form-control mt-2" placeholder="Alt text (SEO)" value="{{ $data->newsImages[2]['alt_text'] ?? '' }}" />
                @error('image3')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            
            <!-- Source Information -->
            <div class="mt-4">
                <h6>Source Information</h6>
                <input type="text" name="source_name" class="form-control mb-2" placeholder="Source name (e.g., Reuters)" value="{{ old('source_name', $data->newsData['source_name'] ?? '') }}" />
                <input type="url" name="source_url" class="form-control mb-2" placeholder="Source URL" value="{{ old('source_url', $data->newsData['source_url'] ?? '') }}" />
            </div>

            <div class="mt-4">
                <h6 class="mb-3">Status</h6>
                <div class="d-flex flex-column">
                    <label class="d-block mt-2">
                        <input type="checkbox" name="is_scheduled" value="1" id="is_scheduled" {{ old('is_scheduled', $data->is_scheduled ?? false) == 1 ? 'checked' : '' }} /> Scheduled
                    </label>
                </div>
            </div>

            <!-- Scheduled Date (hidden by default) -->
            <div class="mt-4" id="scheduled_date_container" style="<?= old('is_scheduled', $data->is_scheduled ?? false) ? 'display:block;' : 'display:none;' ?>">
                <h6 class="mb-3">Schedule Publish Date & Time</h6>
                <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at', isset($data->scheduled_at) ? date('Y-m-d\TH:i', strtotime($data->scheduled_at)) : '') }}" />
                @error('scheduled_at')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

        </div>
    </div>
</div>