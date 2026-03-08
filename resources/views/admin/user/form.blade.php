
<div class="col-12" style="height: 170px;">
    <img src="{{ asset('storage/users/'.old('profile', isset($data) ? $data->profile : '')) }}" id="profile" class="img-fluid img-thumbnail" alt="" style="height:100%;">
</div>
<div class="mb-3">
    <label class="form-label">Profile image</label>
    <input type="file" class="form-control" name="profile" value="" onchange="document.getElementById('profile').src = window.URL.createObjectURL(this.files[0])">
    @error('profile')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', isset($data) ? $data->name : '') }}" required />
    @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="row">

    <div class="mb-3 col-md-6">
        <label class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($data) ? $data->email : '') }}" required />
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-3 col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', isset($data) ? $data->phone : '') }}" />
        @error('phone')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>


    <div class="mb-3 col-md-6">
        <label class="form-label">User Type</label>
        <select name="user_type" class="form-control select2 border-0 gray @error('user_type') is-invalid @enderror" onChange="getSubCategory()">
            <option value=""> --SELECT--</option>
            @foreach(userType() as $typeKe => $typeVal)
                <option value="{{ $typeKe }}" {{ old('user_type') == $typeKe || (isset($data) && $typeKe == $data->user_type) ? "selected" : "" }}>{{ $typeVal }}</option>
            @endforeach
        </select>
        @error('user_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    
    <div class="mb-3 col-md-6">
        <label class="form-label">Admin Role</label>
        <select name="admin_role" class="form-control select2 border-0 gray @error('admin_role') is-invalid @enderror" onChange="getSubCategory()">
            <option value=""> --SELECT--</option>
            @foreach(adminRole() as $typeKe => $typeVal)
                <option value="{{ $typeKe }}" {{ old('admin_role') == $typeKe || (isset($data) && $typeKe == $data->admin_role) ? "selected" : "" }}>{{ $typeVal }}</option>
            @endforeach
        </select>
        @error('admin_role')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>



<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" @if(!isset($data)) required @endif   />
    @error('password')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>


    