<div class="mb-3">
    <label class="form-label">Profile image</label>
    <input type="file" class="form-control" name="profile" value="">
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

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($data) ? $data->email : '') }}" required />
    @error('email')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', isset($data) ? $data->phone : '') }}" />
    @error('phone')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" id="" class="form-control @error('gender') is-invalid @enderror">
        <option value="0">Gender</option>
        <option value="Men" {{ (old("title") == 'Men' ? "selected":"") }} >Men</option>
        <option value="Women" {{ (old("title") == 'Women' ? "selected":"") }} >Women</option>
        <option value="Boys" {{ (old("title") == 'Boys' ? "selected":"") }} >Boys</option>
        <option value="Girls" {{ (old("title") == 'Girls' ? "selected":"") }} >Girls</option>
    </select>
    @error('gender')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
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


    