<div class="row g-1">
    @foreach ($resources as $resource)
        <div class="col-md-4">
            <div class="text-center" style="padding: 5px; background-color: #1b1f49; color: #fff;">
                <b>{{ $resource->title }}</b>
            </div>
            <div class="text-center" style="padding: 10px; background-color: rgba(0,0,0,.05)">
                <a href="{{ asset('resources/'.$resource->file) }}" class="btn" style="line-height: 15px !important; padding: 10px;">
                    Download
                </a>
            </div>
        </div>
    @endforeach
</div>
