<li><span class="margin-right-20">{{ $variation->variation_title }}</span></li>
<li class="col-xs-8">
    <select name="" id="" class="form-control">
        @foreach ($options as $option)
            <option value="{{ $option->id_variation }}">{{ $option->variation_option_title }}</option>
        @endforeach
    </select>
</li>
