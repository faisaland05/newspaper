@extends('layouts.admin_app')

@section('content')
    <div class="card mb-4">
        @php
            // dd($record);
        @endphp
        {{-- HEARER --}}
        <div class="card-header">
            <h5 class="card-title">ARTICAL - VIEW</h5>
            <div class="card-tools">
                <a href="{{ route('artical.index') }}"  class="btn btn-info btn-sm bi bi-list-ol"></a>
                <a href="{{ route('artical.edit', $data->id) }}"  class="btn btn-info btn-sm bi bi-pencil-square"></a>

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

                {{-- LEFT COLUMN --}}
                <div class="col-md-6">
            
                    <div class="p-3 mb-3 rounded-3" style="background-color:#f6f6f6">
                        <h6 class="mb-3">General information</h6>
                        <div class="row">
            
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Styleno</label>
                                <div class="col-12">{{$data->styleno}}</div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Design</label>
                                <div class="col-12">{{$data->design}}</div>
                            </div>
            
                        </div>
                    </div>
            
                    <div class="p-3 mb-3 rounded-3" style="background-color:#f6f6f6">
                        <div class="row">
            
                            <h6 class="mb-3">Base Images</h6>
                            
                            <div class="mb-3 col-md-6">
                                <div class="col-12" style="height:80px;">                        
                                    <img src="{{ asset('storage/articals/'.(isset($data) ? $data->front_image : '')) }}" class="img-fluid img-thumbnail" alt="" style="height:100%;">
                                </div>
                            </div>            
                            <div class="mb-3 col-md-6">
                                <div class="col-12" style="height:80px;">
                                    <img src="{{ asset('storage/articals/'.(isset($data) ? $data->back_image : '')) }}" class="img-fluid img-thumbnail" alt="" style="height:100%;">
                                </div>
                            </div>
            
                        </div>
                    </div>
            
                    <div class="p-3 mb-3 rounded-3" style="background-color:#f6f6f6">
                        <h6 class="mb-3">Product Description</h6>
                        <div class="row">
            
                            <div class="mb-3 col-12">
                                <label class="form-label fw-bold">File</label>
                                <input type="file" class="form-control border-0 gray @error('order_file') is-invalid @enderror" name="order_file" />
                                @error('order_file')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
            
                {{-- RIGHT --}}
                <div class="col-md-6">
                    <div class="p-3 mb-3 rounded-3" style="background-color:#f6f6f6">
                        <h6 class="mb-3 fw-bold">Specification</h6>
                        <div class="row">
            
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Category </label>
                                <div class="col-12">{{ $data->category_name }}</div>
                            </div>
            
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Sub Category <span id="ajax_cat_message"></span></label>                                
                                <div class="col-12">{{ $data->sub_category_name }}</div>
                            </div>   
            
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Season </label>
                                <div class="col-12">{{ $data->season_name }}</div>
                            </div>
            
                            <div class="mb-3 col-md-6">
                                <label class="form-label fw-bold">Brand </label>
                                <div class="col-12">{{ $data->brand_name }}</div>
                            </div>
            
                            <div class="mb-3 col-12">
                                <label class="form-label fw-bold">Gender</label>                                
                                <div class="col-12">{{ gerp_gender($data->gender_id) }}</div>
                            </div>
            
                            {{-- SIZE --}}
                            <div class="mb-3 col-12">
                                <label class="form-label fw-bold">Sizes </label>
                                <div class="col" id="groupSizesHolder" style="height: 24px">
                                    
                                    @if(isset($data->ordersizes))
                                        @php
                                            $groupSizes = json_decode($data->ordersizes,true);
                                        @endphp
                                        
                                        @foreach($groupSizes as $size)
                                            <label class="btn btn-info btn-sm m-1">{{$size}}</label>
                                        @endforeach
                                    @else
                                        <div class="text-primary text-center fw-light">Please select group to get sizes.</div>
                                    @endif
                                    
                                </div>
                            </div>
                            {{-- SIZE END --}}
            
                            {{-- COMBO --}}
                            <div class="row comboholder">
                                <label class="form-label fw-bold">Order Colors / Combo</label>
                                <div class="col-12">
                                    <ul>
                                        @if (!empty($colorsData))
                                            @foreach ($colorsData as $cData) 
                                                <li>{{ $cData->color_name }}</li>
                                            @endforeach
                                    @endif
                                    </ul>
                                </div>
                            </div>
                            {{-- COMBO END --}}
            
                        </div>
                    </div>
                </div>
            
                {{-- Artical varient --}}
                <div class="col-md-12">
                    <div class="p-3 mb-3 rounded-3" style="background-color:#f6f6f6">
                        <h6 class="mb-3">Artical Varient</h6>
                        <div class="row" id="varientHolder">
                            {{-- vrntQty', 'vrntPrice', 'vrntStock --}}
                            @if(!empty($vrntQty) && !empty($colorsData))
                                
                                <table class="table table-hover table-bordered">

                                    @foreach ($colorsData as $cData)                                    
                                        <tr class="table-info fw-bold text-info">
                                            <td>{{ $cData->color_name }}</td>
                                            @foreach($groupSizes as $size)
                                                <td>{{ $size }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Qty</td>
                                            @foreach($groupSizes as $size)
                                                <td>
                                                    {{ (isset($vrntQty[$cData->id][$size])) ? $vrntQty[$cData->id][$size] : '' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Price</td>
                                            @foreach($groupSizes as $size)
                                                <td>
                                                    {{ (isset($vrntPrice[$cData->id][$size])) ? $vrntPrice[$cData->id][$size] : '' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                        <tr class="table-secondary">
                                            <td class="fw-bold">Stock</td>
                                            @foreach($groupSizes as $size)
                                                <td>
                                                    {{ (isset($vrntStock[$cData->id][$size])) ? $vrntStock[$cData->id][$size] : '' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                        
                                </table>
                            @endif
            
                        </div>
                    </div>
                </div>
                {{-- Artical varient END --}}
            
                {{-- DESCRIPTION --}}
                <div class="col-md-12">
                    <div class="p-3 rounded-3" style="background-color:#f6f6f6">
                        <h6 class="mb-3">Artical description</h6>
                        <div><?=nl2br($data->description)?></div>
                    </div>
                </div>
                {{-- BOTTOM BAR END --}}
                
            </div>
        </div>

        <div class="card-footer">
            <div class="col text-end">
                <a href="{{ route('artical.index') }}"> <button class="btn btn-warning bi bi-arrow-left-square-fill"></button> </a>
                <a class="text-light"> <button class="btn btn-info bi bi-printer-fill"></button> </a>
                <a class="text-light"> <button class="btn btn-info bi bi-file-earmark-pdf-fill"></button> </a>
                <a class="text-light"> <button class="btn btn-info bi bi-file-earmark-excel-fill"></button> </a>
                <a class="text-light"> <button class="btn btn-info bi bi-file-earmark-word-fill"></button> </a>                
            </div>
        </div>

    </div>

@endsection
