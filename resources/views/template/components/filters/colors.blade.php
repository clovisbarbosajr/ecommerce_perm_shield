<div class="collapse" id="collapse-attr-{{Str::slug($variation->title)}}">
    <ul class="colors-shop">
        @foreach ($options as $option)
            @if ($option->background[0] === '#' )
                <li><a onclick="handleFilter('color', '{{ $option->title }}');return false;" data-toggle="tooltip" data-placement="top" title="{{ $option->title }}" href="{{$option->link}}" style="background:{{$option->background}}; width: 35px; height: 35px; border-radius: 0px; {{ (request('color') == $option->title) ? 'border: 1.5px solid black; box-shadow: 2px 5px 4px #ccc;' : '' }}"></a></li>
            @else
                @php
                    $linkParts = explode('/', $option->background);
                    if ($linkParts[0] === 'https:') {
                        $link = $option->background;
                    } else {
                        $link = asset('thumbs-colors/'.$option->background);
                    }
                @endphp
                <li><a onclick="handleFilter('color', '{{ $option->title }}');return false;" data-toggle="tooltip" data-placement="top" title="{{ $option->title }}" href="" style="background:url({{$link}}); background-size: cover; width: 35px; height: 35px; border-radius: 0px; {{ (request('color') == $option->title) ? 'border: 1.5px solid black; box-shadow: 2px 5px 4px #ccc;' : '' }}"></a></li>
            @endif
        @endforeach
    </ul>
</div>
