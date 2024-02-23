<div class="row g-1">
    @foreach ($specs as $spec)

        <div class="col-md-4">
            <div class="text-center" style="padding: 5px; background-color: #1b1f49; color: #fff;">
                <b>{{ $spec->key }}</b>
            </div>
            <div class="text-center" style="padding: 10px; background-color: rgba(0,0,0,.05)">
                {{$spec->value}}
            </div>
        </div>
    @endforeach
</div>
