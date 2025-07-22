@extends('admin.main')

@section('main')
<!-- DEBUG: View carregada com sucesso -->
<div class="container-fluid py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Gerenciar Sliders</h1>
        <button class="btn btn-primary" id="btnNovoSlider">
            <i class="fas fa-plus"></i> Novo Slider
        </button>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Lista de Sliders</h5>
                    <p>Quantidade de sliders: {{ $sliders->count() }}</p>

                    @if($sliders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Imagem</th>
                                        <th>Título</th>
                                        <th>Texto</th>
                                        <th>Posição</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sliders as $slider)
                                    <tr>
                                        <td>{{ $slider->id }}</td>
                                        <td>
                                            @if($slider->image)
                                                <img src="{{ asset('storage/'.$slider->image) }}" alt="Slider" style="max-width: 100px; max-height: 60px;">
                                            @else
                                                <span class="text-muted">Sem imagem</span>
                                            @endif
                                        </td>
                                        <td>{{ $slider->big_text }}</td>
                                        <td>{{ $slider->small_text }}</td>
                                        <td>{{ $slider->position }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-warning">Editar</button>
                                            <button class="btn btn-sm btn-danger">Excluir</button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Nenhum slider encontrado. Clique em "Novo Slider" para criar o primeiro.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
