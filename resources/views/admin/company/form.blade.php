<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Logo</label>
        <input type="file" class="form-control" name="company_logo" value="">
        @error('company_logo')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Company Name</label>
        <input type="text" class="form-control @error('company_name') is-invalid @enderror" name="company_name" value="{{ old('company_name', isset($data) ? $data->company_name : '') }}" required />
        @error('company_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Company Slogan</label>
        <input type="company_slogan" class="form-control @error('company_slogan') is-invalid @enderror" name="company_slogan" value="{{ old('company_slogan', isset($data) ? $data->company_slogan : '') }}" required />
        @error('company_slogan')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Short Name</label>
        <input type="company_short_name" class="form-control @error('company_short_name') is-invalid @enderror" name="company_short_name" value="{{ old('company_short_name', isset($data) ? $data->company_short_name : '') }}" required />
        @error('company_short_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control placeholder-glow @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', isset($data) ? $data->phone : '') }}" placeholder="Phone" />
        @error('phone')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($data) ? $data->email : '') }}" />
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">web_url</label>
        <input type="web_url" class="form-control @error('web_url') is-invalid @enderror" name="web_url" value="{{ old('web_url', isset($data) ? $data->web_url : '') }}" />
        @error('web_url')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    
    
    <div class="col-md-2 mb-3">
        <label class="form-label">COUNTRY</label>
        <input type="country" class="form-control @error('country') is-invalid @enderror" name="country" value="{{ old('country', isset($data) ? $data->country : '') }}" />
        @error('country')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">CITY</label>
        <input type="city" class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city', isset($data) ? $data->city : '') }}" />
        @error('city')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">address</label>
        <input type="address" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', isset($data) ? $data->address : '') }}" />
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>


    


</div>


    