<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado de Garantia</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: transparent;
            font-weight: bold;
        }
        
        .certificate-container {
            width: 297mm;
            height: 210mm;
            position: relative;
            overflow: hidden;
        }
        
        .certificate-content {
            position: relative;
            width: 100%;
            height: 100%;
            z-index: 2;
        }
        
        .store-name {
            position: absolute;
            top: 138.5mm;
            left: 99mm;
            font-size: 13pt;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .date {
            position: absolute;
            top: 146mm;
            left: 121mm;
            font-size: 13pt;
            color: #000;
        }
        
        .customer-name {
            position: absolute;
            top: 154mm;
            left: 133mm;
            font-size: 13pt;
            color: #000;
            font-weight: bold;
        }
        
        .address-line-1 {
            position: absolute;
            top: 162.5mm;
            left: 145mm;
            font-size: 13pt;
            color: #000;
        }
        
        .address-line-2 {
            position: absolute;
            top: 167.5mm;
            left: 145mm;
            font-size: 13pt;
            color: #000;
        }
        
        .zipcode {
            position: absolute;
            top: 172.5mm;
            left: 145mm;
            font-size: 13pt;
            color: #000;
        }
        
        /* Garantir que o texto seja visível */
        .certificate-content > * {
            background: rgba(255, 255, 255, 0.1);
            padding: 1px 2px;
            border-radius: 1px;
            margin-top: -45px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <!-- Imagem de fundo usando base64 para máxima compatibilidade -->
        @php
            $imagePath = public_path('resources/warranty/warranty-model.png');
            $imageData = file_exists($imagePath) ? base64_encode(file_get_contents($imagePath)) : '';
        @endphp
        
        @if($imageData)
            <img src="data:image/png;base64,{{ $imageData }}" 
                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;" 
                 alt="Background">
        @endif
        
        <div class="certificate-content">
            <div class="store-name">{{ $warranty->store_name ?? '' }}</div>
            <div class="date">{{ $warranty->date ?? '' }}</div>
            <div class="customer-name">{{ ($warranty->first_name ?? '') . ' ' . ($warranty->last_name ?? '') }}</div>
            <div class="address-line-1">{{ $warranty->address_line_1 ?? '' }},</div>
            <div class="address-line-2">{{ $warranty->city ?? '' }}, {{ $warranty->state ?? '' }},</div>
            <div class="zipcode">{{ $warranty->zipcode ?? '' }}</div>
        </div>
    </div>
</body>
</html>
