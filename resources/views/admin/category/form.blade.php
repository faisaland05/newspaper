
<div class="col-12" style="height: 100px;">
    <img src="{{ asset('storage/category/'.old('category_image', isset($data) ? $data->category_image : '')) }}" id="category_image" class="img-fluid img-thumbnail" alt="" style="height:100%;">
</div> 

<div class="row">
    <div class="mb-3 col-md-3">
        <label class="form-label">Category Image</label>
        <input type="file" class="form-control @error('category_image') is-invalid @enderror" name="category_image" value="" onchange="document.getElementById('category_image').src = window.URL.createObjectURL(this.files[0])">
        @error('category_image')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    
    <div class="mb-3 col-3">
        <label class="form-label ">Gender</label>
        <select name="gender_id" class="form-control border-0 gray @error('gender_id') is-invalid @enderror">
            <option value="">SELECT</option>
            @foreach(gerp_gender() as $gid => $gName)
                <option value="{{ $gid }}" {{ old('gender_id') == $gid || (isset($data) && $gid == $data->gender_id) ? "selected" : "" }} >{{ $gName }}</option>
            @endforeach
        </select>
        @error('gender_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>


<div class="row">
    <div class="mb-3 col-3">
        <label class="form-label ">Cetegory</label>
        <select name="category_id" class="form-control border-0 gray @error('category_id') is-invalid @enderror">
            <option value="">SELECT</option>
            @foreach($categoryRecord as $cVal)
                <option value="{{ $cVal->id }}" {{ old('category_id') == $cVal->id || (isset($data) && $cVal->id == $data->category_id) ? "selected" : "" }} >{{ $cVal->category_name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-3 col-3">
        <label class="form-label">Category Name</label>
        <input type="text" class="form-control @error('category_name') is-invalid @enderror" name="category_name" value="{{ old('category_name', isset($data) ? $data->category_name : '') }}" />
        @error('category_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-3 col-3">
        <label class="form-label">Slug</label>
        <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" value="{{ old('slug', isset($data) ? $data->slug : '') }}" />
        @error('slug')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    
    <div class="mb-3 col-3">
        <label class="form-label">Sort Order</label>
        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" name="sort_order" value="{{ old('sort_order', isset($data) ? $data->sort_order : '') }}" />
        @error('sort_order')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>