@extends('admin.main')

@section('main')
<div class="container-fluid py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Teste Sliders</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Teste de Sliders</h5>
                    <p class="card-text">Esta é uma página de teste para verificar se o sistema está funcionando.</p>
                    <p>Quantidade de sliders: {{ $sliders->count() }}</p>
                    @if($sliders->count() > 0)
                        <ul>
                        @foreach($sliders as $slider)
                            <li>{{ $slider->big_text }} - {{ $slider->small_text }}</li>
                        @endforeach
                        </ul>
                    @else
                        <p>Nenhum slider encontrado.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
