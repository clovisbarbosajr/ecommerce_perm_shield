<?php
if (!function_exists('formatMoney')) {
    function formatMoney($value, bool $withDollarSign = false): string
    {
        if (empty($value)) {
            return '0,00';
        }

        $value = number_format($value, 2, ',', '.');

        if ($withDollarSign) {
            return "R$$value";
        }

        return $value;
    }
}

function MaskDate($value = null, $format = 'd/m/Y')
{
    if (null == $value) {
        return "";
    }
    // Utiliza a classe de Carbon para converter ao formato de data ou hora desejado
    return Carbon\Carbon::parse($value)->format($format);
}

if (!function_exists('mask_tel')) {
    function mask_tel($value = '')
    {
        if (empty($value)) {
            return $value;
        }

        switch (strlen($value)) {
            case 8:
                $mascara = "####-####";
                break;
            case 9:
                $mascara = "#####-####";
                break;
            case 10:
                $mascara = "(##) ####-####";
                break;
            case 11:
                $mascara = "(##) #####-####";
                break;
            case 12:
                $mascara = "(##) #####-#####";
                break;
            default :
                return $value;
                break;
        }
        return mask_string($mascara, $value);
    }
}

if (!function_exists('mask_cpfcnpj')) {
    function mask_cpfcnpj($value = '')
    {
        if (empty($value)) {
            return $value;
        }

        if (strlen($value) <= 11) {
            $mascara = "###.###.###-##";
        } else if (strlen($value) <= 14) {
            $mascara = "##.###.###/####-##";
        } else {
            return $value;
        }

        return mask_string($mascara, $value);
    }
}
if (!function_exists('mask_cep')) {
    function mask_cep($value = '')
    {
        if (empty($value)) {
            return $value;
        }

        if (strlen($value) <= 8) {
            $mascara = "#####-###";
        } else {
            return $value;
        }

        return mask_string($mascara, $value);
    }
}

if (!function_exists('mask_string')) {
    function mask_string($mascara, $string)
    {
        if (empty($string)) {
            return $string;
        }

        $string = str_replace(" ", "", $string);
        for ($i = 0; $i < strlen($string); $i++) {
            $mascara[strpos($mascara, "#")] = $string[$i];
        }
        return str_replace("#", "", $mascara);
    }
}


if (!function_exists('mes_abreviado_lista')) {
    function mes_abreviado_lista($select = null)
    {
        $lista = [
            1 => 'Jan',
            2 => 'Fev',
            3 => 'Mar',
            4 => 'Abr',
            5 => 'Mai',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Ago',
            9 => 'Set',
            10 => 'Out',
            11 => 'Nov',
            12 => 'Dez',
        ];

        return $select == null ? $lista : $lista[$select * 1];
    }
}

if (!function_exists('mes_lista')) {
    function mes_lista($select = null)
    {
        $lista = array(
            1 => "Janeiro",
            2 => "Fevereiro",
            3 => "Março",
            4 => "Abril",
            5 => "Maio",
            6 => "Junho",
            7 => "Julho",
            8 => "Agosto",
            9 => "Setembro",
            10 => "Outubro",
            11 => "Novembro",
            12 => "Dezembro");

        return $select == null ? $lista : $lista[$select * 1];
    }
}

function PrimeiroNome($str)
{
    $str = explode(" ", $str);

    return $str[0];
}

function PrimeiraLetra($str)
{

    return $str[0];
}

function removerAcentos($string)
{

    // matriz de entrada
    $what = array('ä', 'ã', 'à', 'á', 'â',
        'ê', 'ë', 'è', 'é',
        'ï', 'ì', 'í', 'î',
        'ö', 'õ', 'ò', 'ó', 'ô',
        'ü', 'ù', 'ú', 'û',
        'Ä', 'Ã', 'À', 'Á', 'Â',
        'Ê', 'Ë', 'È', 'É',
        'Ï', 'Ì', 'Í', 'Î',
        'Ö', 'Õ', 'Ó', 'Ò', 'Ô',
        'Ü', 'Ù', 'Ú', 'Û',
        'ñ', 'Ñ',
        'ç', 'Ç');

    // matriz de saída
    $by = array('a', 'a', 'a', 'a', 'a',
        'e', 'e', 'e', 'e',
        'i', 'i', 'i', 'i',
        'o', 'o', 'o', 'o', 'o',
        'u', 'u', 'u', 'u',
        'A', 'A', 'A', 'A', 'A',
        'E', 'E', 'E', 'E',
        'I', 'I', 'I', 'I',
        'O', 'O', 'O', 'O', 'O',
        'U', 'U', 'U', 'U',
        'n', 'N',
        'c', 'C');

    // devolver a string
    return str_replace($what, $by, $string);
}

if (!function_exists('ColorListForChart')) {
    function ColorListForChart()
    {

        $listaCorGraficao = [];
        for ($i = 0; $i < 500; $i++) {
            $r = rand(0, 255);
            $g = rand(0, 255);
            $b = rand(0, 255);
            $listaCorGraficao[] = "rgb({$r},{$g},{$b})";
        }

        return $listaCorGraficao;
    }
}

if (!function_exists('moneyToSave')) {
    function moneyToSave($value)
    {
        $value = str_replace('.', '', $value);
        $value = str_replace(',', '.', $value);

        return $value;
    }
}

if (!function_exists('getPercentageStock')) {
    function getPercentageStock($stock, $min_stock)
    {
        if ($stock > 0) {
            return round(($stock/$min_stock) * 100);
        } else {
            return 0;
        }
    }
}

if (!function_exists('getDiscountType')) {
    function getDiscountType($discount_type, $discount_value)
    {

        switch ($discount_type) {
            case 0:
                // Sem descontos
                return 'Sem descontos';
                break;
            case 1:
                // Desconto de porcentagem
                return formatMoney($discount_value).' % de desconto';
                break;
            case 2:
                // Desconto Fixo
                return formatMoney($discount_value, true).' de desconto';
                break;

        }
    }
}

if (!function_exists('convertVariationsInString')) {
    function convertVariationsInString ($variations, $separator = ','){
        if (empty($variations)) {
            return '';
        }

        $result = [];
        foreach ($variations as $variation) {
            $result[] = $variation->name . ': ' . $variation->value;
        }

        return implode($separator, $result);
    }
}

if (!function_exists('asset_url')) {
    /**
     * Gera uma URL absoluta para assets que funciona corretamente em filas
     *
     * @param string $path
     * @return string
     */
    function asset_url($path)
    {
        // Remove barra inicial se existir
        $path = ltrim($path, '/');

        // Obtém a URL base da aplicação
        $baseUrl = config('app.url');

        // Garante que a URL base não termine com barra
        $baseUrl = rtrim($baseUrl, '/');

        return $baseUrl . '/' . $path;
    }
}

