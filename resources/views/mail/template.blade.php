<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $subject ?? 'PermShield Email' }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .email-container {
            width: 100%;
            max-width: 600px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            overflow: hidden;
            position: relative;
        }

        .header {
            background: #667eea;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .logo-container {
            position: relative;
            z-index: 2;
        }

        .logo {
            width: 200px;
            height: auto;
        }

        .title {
            color: white;
            font-size: 28px;
            font-weight: 300;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        .subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            margin-top: 10px;
            position: relative;
            z-index: 2;
        }

        .content {
            padding: 40px 30px;
            background: white;
        }

        .info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .card-title {
            color: #495057;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .card-title i {
            margin-right: 10px;
            color: #667eea;
        }

        .field {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            border: 1px solid #f1f3f4;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }

        .field:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-color: #667eea;
        }

        .field-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .field-icon i {
            color: white;
            font-size: 16px;
        }

        .field-content {
            flex: 1;
        }

        .field-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .field-value {
            color: #212529;
            font-size: 16px;
            line-height: 1.4;
            word-break: break-word;
        }

        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .footer-text {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.5;
        }

        .timestamp {
            color: #adb5bd;
            font-size: 12px;
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            color: white;
            text-decoration: none;
        }

        .text-center {
            text-align: center;
        }

        .text-justify {
            text-align: justify;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .mt-15 {
            margin-top: 15px;
        }

        .mt-35 {
            margin-top: 35px;
        }

        .mb-35 {
            margin-bottom: 35px;
        }

        .hr {
            border: none;
            height: 1px;
            background-color: #e9ecef;
            margin: 20px 0;
        }

        @media (max-width: 768px) {
            .email-container {
                margin: 10px;
                border-radius: 15px;
            }

            .header {
                padding: 30px 20px;
            }

            .content {
                padding: 30px 20px;
            }

            .field {
                flex-direction: column;
                text-align: center;
            }

            .field-icon {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo-container">
                <img src="{{ config('app.url') }}/template/images/logos/logo-branca.png" class="logo" alt="PermShield Logo"/>
            </div>
            <h1 class="title">@yield('title', 'PermShield')</h1>
            <p class="subtitle">@yield('subtitle', '')</p>
        </div>

        <div class="content">
            @yield('content')
        </div>

        <div class="footer">
            <p class="footer-text">
                @yield('footer-text', 'This message was sent by PermShield.')
            </p>
            <p class="timestamp">
                @yield('timestamp', 'Sent on: ' . now()->format('m/d/Y H:i:s'))
            </p>
        </div>
    </div>
</body>
</html>




