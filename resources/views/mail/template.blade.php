<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? '' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f3f3;font-family:sans-serif;">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div style="min-height:150%; background-color: rgb(243, 243, 243); font-family: sans-serif; overflow:scroll;">

    {{-- <img style="margin-top: 45px;" width="195" height="95" src="https://permshield.com/wp-content/uploads/2019/08/logo-permsite.png" alt="Permshield" border="0" style="outline:none;text-decoration:none" class="CToWUd"> --}}

    <div style="margin-top: 20px; width: 600px; border-radius: 40px; background-color: #fff; ">

        <div style="border-radius: 40px 0px; background-color: #1b1f49; padding: 15px;">
            <div style="text-align: center;">

            </div>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <img width="250px" src="https://permshield.com/template/images/logos/logo-permsite.png" alt="">
        </div>

        <div style="padding: 40px;">
            @yield('content')
        </div>

    </div>
</div>
</body>
</html>




