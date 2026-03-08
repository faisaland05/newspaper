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
                <h4>{{newsType()[$data->news_type] ?? ''}}</h4>            
                <img src="{{asset('storage/archive/'.($data->archive_newsImage[0]->file_name??'') )}}" class="img-fluid img-thumbnail" alt="" style="max-height:300px;">
                <h6 class="mb-3">{{date('d M Y', strtotime($data->news_date))}} {{newsCategory()[$data->category] ?? ''}} {{newsDivision()[$data->division] ?? ''}}</h6>
                    
                <h2 class="mt-3 fw-bold">{{$data->title}}</h2>
                <h4 class="my-3">{{$data->sub_title ?? ''}}</h4>
                <p>{!! $data->archive_newsData->description ?? '' !!}</p>
                @if ($data->archive_newsImage)
                    @foreach ($data->archive_newsImage as $imVal)
                    <img src="{{asset('storage/archive/'.$imVal->file_name )}}" class="img-fluid img-thumbnail" alt="" style="height:150px;">
                    <form method="POST" action="{{ route('news.destroy_image',$imVal->id) }}" class="d-inline-flex m-0">
                        @csrf
                        @method('delete')
                        <button class="btn btn-danger btn-sm bi bi-trash btndelete"></button>
                    </form>
                    
                    @endforeach
                @endif
                
        </div>

        <div class="card-footer">
            <div class="col text-end">
                <a href="{{ route('news.index') }}"> <button class="btn btn-warning bi bi-arrow-left-square-fill"></button> </a>
                <a class="text-light"> <button class="btn btn-info bi bi-file-earmark-pdf-fill"></button> </a>
            </div>
        </div>

    </div> 

@endsection

@push('scripts')
    <script>      
    </script>
@endpush