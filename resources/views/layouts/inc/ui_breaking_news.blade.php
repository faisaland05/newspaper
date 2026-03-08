
@if( count($breakingNews)>0 )
    <div class="row center_home1 mt-4 bg-dark mx-0">
        <div class="col-md-2 p-0">
            <div class="center_home1_left">
                <span class="bg_orange text-white p-2 ps-3  d-inline-block text-upercase font_13 design">Breaking News</span>
            </div>
        </div>
        <div class="col-md-9 p-0">
            <!-- <div class="center_home1_center mt-1 pe-3">
                @if ($breakingNews)
                    @foreach ($breakingNews as $bVal)
                        <span class="family_1 text-white font_14">{{$bVal->title}}</span>
                    @endforeach
                @endif
            </div> -->

            <div class="breaking-news-wrapper mt-1 pe-3">
                <div class="breaking-news">
                    @foreach ($breakingNews as $val)
                        <a href="{{ route('news', $val->id) }}" class="family_1 text-white font_14 me-4">
                            {{ $val->title }}
                        </a>
                    @endforeach
                </div>
            </div>
            
        </div>
    </div>
@endif