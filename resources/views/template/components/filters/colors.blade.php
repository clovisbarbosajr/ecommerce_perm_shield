<ul class="colors-shop">

    @foreach ($options as $option)
        @if (Str::length($option->background) === 7 )
            <li><a onclick="handleFilter('color', '{{ $option->title }}');return false;" data-toggle="tooltip" data-placement="top" title="{{ $option->title }}" href="{{$option->link}}" style="background:{{$option->background}}; width: 20px; height: 20px; border-radius: 0px; border: 1px solid black;"></a></li>
        @else
            @php
                $linkParts = explode('/', $option->background);
                if ($linkParts[0] === 'https:') {
                    $link = $option->background;
                } else {
                    $link = asset('thumbs-colors/'.$option->background);
                }
            @endphp
            <li><a onclick="handleFilter('color', '{{ $option->title }}');return false;" data-toggle="tooltip" data-placement="top" title="{{ $option->title }}" href="" style="background:url({{$link}}); background-size: cover; width: 20px; height: 20px; border-radius: 0px; border: 1.5px solid black;"></a></li>
        @endif
    @endforeach
</ul>
