<!-- COLORS -->
<li><span class="margin-right-20">Colors</span></li>
<li class="col-xs-8">
    <ul class="colors-shop">
        @foreach ($options as $option)
            @if (Str::length($option->color) === 7 )
                <li><a data-toggle="tooltip" data-placement="top" title="{{ $option->variation_option_title }}" href="{{$option->link}}" style="background:{{$option->color}};"></a></li>
            @else
                @php
                    $linkParts = explode('/', $option->color);
                    if ($linkParts[0] === 'https:') {
                        $link = $option->color;
                    } else {
                        $link = asset('thumbs-colors/'.$option->color);
                    }
                @endphp
                <li><a data-toggle="tooltip" data-placement="top" title="{{ $option->variation_option_title }}" href="{{$option->link}}" style="background:url({{$link}}); background-size: cover;"></a></li>
            @endif
        @endforeach
    </ul>
</li>
