@extends('layouts.admin_app')

@section('content')
    
    <div class="card mb-4">
        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">NEWS - VIEW</h5>
            <div class="card-tools">
                <a href="{{ route('news.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>
                <a href="{{ route('news.create') }}"  class="btn btn-info btn-sm bi bi-plus-lg"></a>
                <a href="{{ route('news.edit', $data->id) }}"  class="btn btn-info btn-sm bi bi-pencil-square"></a>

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
            <div class="col-md-12 mb-3">
                {{-- show advertisement file --}}
                @if($data->file_type === \App\Models\admin\Advertisement::TYPE_VIDEO)
                    <video class="img-fluid img-thumbnail" controls style="max-height:300px; width:100%;">
                        <source src="{{ asset('storage/advertisement/'.$data->add_file) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @else
                    <img src="{{ asset('storage/advertisement/'.$data->add_file) }}" class="img-fluid img-thumbnail" alt="" style="max-height:300px; width:100%;">
                @endif

                <h6 class="mb-3">Date: {{ $data->add_date }} | Start: {{ $data->add_start }} | End: {{ $data->add_end }}</h6>

                <h2 class="mt-3 fw-bold">{{ $data->title }}</h2>
                <h4 class="my-3">{{ $data->sub_title ?? '' }}</h4>
                <p>Link: <a href="{{ $data->add_link }}" target="_blank">{{ $data->add_link }}</a></p>
                
        </div>

        <div class="card-footer">
            <div class="col text-end">
                <a href="{{ route('advertisement.index') }}"> <button class="btn btn-warning bi bi-arrow-left-square-fill"></button> </a>

@endsection

@push('scripts')
    <script>      
    </script>
@endpush