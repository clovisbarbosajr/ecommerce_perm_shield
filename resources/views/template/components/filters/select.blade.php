{{-- <li><span class="margin-right-20">{{ $variation->title }}</span></li> --}}
<div class="collapse" id="collapse-attr-{{Str::slug($variation->title)}}">
    @foreach ($options as $option)
        {{-- <option value="{{ $option->id_variation }}">{{ $option->variation_option_title }}</option> --}}
        <div class="form-check">
            <input name="{{ $variation->title }}" data-value="{{ $option->title }}" onchange="handleFilter('{{$variation->title}}', '{{ $option->title }}');return false;" class="form-check-input" type="checkbox" value="" {{ (request($variation->title) == $option->title)? 'checked':'' }} id="flexCheckChecked">
            <label class="form-check-label" for="flexCheckChecked">
                &nbsp; {{ $option->title }}
            </label>
        </div>
    @endforeach
</div>
