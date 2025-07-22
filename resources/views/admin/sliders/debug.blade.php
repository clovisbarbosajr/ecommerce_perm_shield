<!DOCTYPE html>
<html>
<head>
    <title>Debug Sliders</title>
</head>
<body>
    <h1>Debug Sliders</h1>
    <p>Esta é uma página de debug para testar se o controller está funcionando.</p>
    <p>Quantidade de sliders: {{ $sliders->count() }}</p>

    @if($sliders->count() > 0)
        <ul>
        @foreach($sliders as $slider)
            <li>{{ $slider->id }} - {{ $slider->big_text }}</li>
        @endforeach
        </ul>
    @else
        <p>Nenhum slider encontrado.</p>
    @endif

    <p>Usuário autenticado: {{ auth()->check() ? 'SIM' : 'NÃO' }}</p>
    @if(auth()->check())
        <p>Usuário: {{ auth()->user()->name }}</p>
    @endif
</body>
</html>
