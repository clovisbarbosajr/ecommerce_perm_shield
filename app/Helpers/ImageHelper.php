<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;

class ImageHelper
{
    /**
     * Gera URL para imagem otimizada
     */
    public static function optimized($path, $size = 'medium', $format = null)
    {
        if (empty($path)) {
            return asset('template/images/sem-imagem.png');
        }

        // Se não for um caminho do storage, retorna como está
        if (!str_contains($path, '/')) {
            return asset($path);
        }

        $config = Config::get('image-optimization.sizes.' . $size, []);
        $suffix = $config['suffix'] ?? '';

        // Tentar encontrar versão otimizada
        $optimizedPath = self::getOptimizedPath($path, $suffix);

        if (Storage::disk('public')->exists($optimizedPath)) {
            return Storage::disk('public')->url($optimizedPath);
        }

        // Se não existir versão otimizada, retorna original
        return Storage::disk('public')->url($path);
    }

    /**
     * Gera URL para thumbnail
     */
    public static function thumbnail($path)
    {
        return self::optimized($path, 'thumb');
    }

    /**
     * Gera URL para imagem pequena
     */
    public static function small($path)
    {
        return self::optimized($path, 'small');
    }

    /**
     * Gera URL para imagem média
     */
    public static function medium($path)
    {
        return self::optimized($path, 'medium');
    }

    /**
     * Gera URL para imagem grande
     */
    public static function large($path)
    {
        return self::optimized($path, 'large');
    }

    /**
     * Gera URL para versão WebP se existir
     */
    public static function webp($path)
    {
        if (empty($path)) {
            return null;
        }

        $webpPath = self::getWebPPath($path);

        if (Storage::disk('public')->exists($webpPath)) {
            return Storage::disk('public')->url($webpPath);
        }

        return null;
    }

    /**
     * Gera tag picture com fallback para WebP
     */
    public static function picture($path, $alt = '', $class = '', $size = 'medium')
    {
        $webpUrl = self::webp($path);
        $fallbackUrl = self::optimized($path, $size);

        if (!$webpUrl) {
            return '<img src="' . $fallbackUrl . '" alt="' . $alt . '" class="' . $class . '" loading="lazy">';
        }

        return '<picture>
            <source srcset="' . $webpUrl . '" type="image/webp">
            <img src="' . $fallbackUrl . '" alt="' . $alt . '" class="' . $class . '" loading="lazy">
        </picture>';
    }

    /**
     * Verifica se imagem existe
     */
    public static function exists($path)
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk('public')->exists($path);
    }

    /**
     * Obtém tamanho do arquivo em bytes
     */
    public static function size($path)
    {
        if (!self::exists($path)) {
            return 0;
        }

        return Storage::disk('public')->size($path);
    }

    /**
     * Obtém tamanho formatado do arquivo
     */
    public static function sizeFormatted($path)
    {
        $bytes = self::size($path);
        return self::formatBytes($bytes);
    }

    /**
     * Gera caminho para versão otimizada
     */
    private static function getOptimizedPath($path, $suffix)
    {
        $pathInfo = pathinfo($path);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . $suffix . '.' . $pathInfo['extension'];
    }

    /**
     * Gera caminho para versão WebP
     */
    private static function getWebPPath($path)
    {
        $pathInfo = pathinfo($path);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    }

    /**
     * Formata bytes para formato legível
     */
    private static function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
