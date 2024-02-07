<title>Dopamine.fit | Obrigado pela preferência!</title>
<style>
    *{
        margin: 0;
        padding: 0;
    }
    .body{
        width: 100%;
        height: 100%;
        background: rgb(154,66,237);
        background: -moz-linear-gradient(38deg, rgba(154,66,237,1) 0%, rgba(59,10,105,1) 30%, rgba(59,10,105,1) 70%, rgba(154,66,237,1) 100%);
        background: -webkit-linear-gradient(38deg, rgba(154,66,237,1) 0%, rgba(59,10,105,1) 30%, rgba(59,10,105,1) 70%, rgba(154,66,237,1) 100%);
        background: linear-gradient(38deg, rgba(154,66,237,1) 0%, rgba(59,10,105,1) 30%, rgba(59,10,105,1) 70%, rgba(154,66,237,1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr="#9a42ed",endColorstr="#9a42ed",GradientType=1);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        font-family: sans-serif;
    }
    h1{
        margin-bottom: 10px;
    }
    p{
        margin-bottom: 10px;
        font-size: 17px;
    }
    .buttons{
        margin-top: 50px;
    }
    .back{
        background-color: #f37431;
        padding: 20px;
        border-radius: 15px;
        color: #fff;
        text-decoration: none;
    }
    .whats{
        background-color: #a4c639;
        padding: 20px;
        border-radius: 15px;
        color: #fff;
        text-decoration: none;
    }
</style>
<div class="body">
    <img class="logo" width="400px" src="{{ asset('shop/images/header/logo-branca.png') }}" alt="">
    <h1>Obrigado pela preferência!</h1>
    <p>Recebemos o seu pedido! Assim que o seu pagamento for aprovado, enviaremos para você!</p>
    <p>Não se preocupe, informaremos você por e-mail a cada atualização do seu pedido! Mas você pode entrar em contato conosco através do WhatsApp.</p>
    <div class="buttons">
        <a class="back" href="{{ route('home') }}">Voltar para a loja</a>
        <a class="whats" href="https://contate.me/dopaminefit" target="_blank">WhatsApp</a>
    </div>
</div>
