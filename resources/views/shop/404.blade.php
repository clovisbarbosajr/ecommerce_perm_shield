<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dopamine Fit | Página não encontrada</title>
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        body{
            background-color: #000;
            color: #fff;
            font-family: Montserrat;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .header{
            margin-top: 100px;
        }
        .header img{
            width: 450px;
        }
        .cont{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .cont a{
            background-color: #6a16b9;
            padding: 15px;
            margin-top: 25px;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="{{ route('home') }}">
            <img class="logo" src="{{ asset('shop/images/header/logo-branca.png') }}" alt="">
        </a>
    </div>
    <div class="cont">
        <h1>Ops...</h1>
        
        <h3>Página não encontrada.</h3>
        <a href="{{route('home') }}">Voltar para loja</a>
    </div>
</body>
</html>
