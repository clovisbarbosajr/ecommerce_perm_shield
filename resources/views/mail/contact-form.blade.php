<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        *{
            font-family: sans-serif;
        }
    </style>
</head>
<body style="padding: 20px; display: flex; align-items: center; justify-content: center; background-color: #1b1f49;">
    <div style="width: 50%;background-color: #fff; border-radius: 15px; padding: 15px;">
        <div style="margin: 15px; display: flex; align-items: center; justify-content: center;">
            <img src="{{ asset('template/images/logos/logo-permsite.png') }}" style="width: 250px;"/>
        </div>

        <div style="margin: 15px; display: flex; align-items: center; justify-content: center;">
            <h1 style="color:#1b1f49;">Contact Form</h1>
        </div>

        <div style="background-color: rgba(0,0,0,.05); padding: 25px; margin-bottom: 15px; border-radius: 15px;">
            <b>Name</b>: {{$name}} <br><br>
            <b>E-mail</b>: {{$email}} <br><br>
            <b>Phone</b>: {{$phone}} <br><br>
            <b>Subject</b>: {{$subject}} <br><br>
            <b>Message</b>: {{$msg}} <br><br>
        </div>

    </div>
</body>
</html>
