<?php

namespace App\Services;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ImageOptimizationService
{
    /**
     * Otimiza e armazena uma nova imagem
     */
    public function optimizeAndStore(UploadedFile $file, string $path, array $sizes = [])
    {
        $defaultSizes = [
            'thumb' => [150, 150],
            'medium' => [400, 400],
            'large' => [800, 800],
            'original' => null
        ];

        $sizes = array_merge($defaultSizes, $sizes);
        $optimizedImages = [];

        foreach ($sizes as $sizeName => $dimensions) {
            $image = Image::make($file);

            if ($dimensions) {
                $image->resize($dimensions[0], $dimensions[1], function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            // Otimização de qualidade
            $image->encode('jpg', 85);

            $filename = $this->generateFilename($file, $sizeName);
            $fullPath = $path . '/' . $filename;

            Storage::disk('public')->put($fullPath, $image);
            $optimizedImages[$sizeName] = $fullPath;
        }

        return $optimizedImages;
    }

    /**
     * Otimiza uma imagem existente no storage
     */
    public function optimizeExistingImage(string $imagePath, bool $force = false)
    {
        try {
            if (!Storage::disk('public')->exists($imagePath)) {
                return false;
            }

            $fullPath = Storage::disk('public')->path($imagePath);
            $image = Image::make($fullPath);

            // Verificar se já existe versão otimizada
            $optimizedPath = $this->getOptimizedPath($imagePath);
            if (!$force && Storage::disk('public')->exists($optimizedPath)) {
                return $optimizedPath;
            }

            // Redimensionar para tamanho otimizado (máximo 800x800)
            $image->resize(800, 800, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Comprimir com qualidade 85%
            $image->encode('jpg', 85);

            // Salvar versão otimizada
            Storage::disk('public')->put($optimizedPath, $image);

            // Gerar thumbnail (150x150)
            $this->generateThumbnail($imagePath, $image);

            // Converter para WebP se possível
            $this->convertToWebP($imagePath, $image);

            return $optimizedPath;

        } catch (\Exception $e) {
            Log::error("Erro ao otimizar imagem: {$imagePath}", [
                'error' => $e->getMessage(),
                'path' => $imagePath
            ]);
            return false;
        }
    }

    /**
     * Gera thumbnail de uma imagem
     */
    private function generateThumbnail(string $imagePath, $image)
    {
        try {
            $thumbnailPath = $this->getThumbnailPath($imagePath);

            $thumbnail = clone $image;
            $thumbnail->resize(150, 150, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $thumbnail->encode('jpg', 80);
            Storage::disk('public')->put($thumbnailPath, $thumbnail);

        } catch (\Exception $e) {
            Log::error("Erro ao gerar thumbnail: {$imagePath}", [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Converte imagem para WebP
     */
    private function convertToWebP(string $imagePath, $image)
    {
        try {
            $webpPath = $this->getWebPPath($imagePath);

            $webpImage = clone $image;
            $webpImage->encode('webp', 85);

            Storage::disk('public')->put($webpPath, $webpImage);

        } catch (\Exception $e) {
            Log::error("Erro ao converter para WebP: {$imagePath}", [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Gera nome do arquivo otimizado
     */
    private function generateFilename(UploadedFile $file, string $size): string
    {
        $extension = $file->getClientOriginalExtension();
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        return "{$name}_{$size}.{$extension}";
    }

    /**
     * Obtém caminho para versão otimizada
     */
    private function getOptimizedPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_optimized.' . $pathInfo['extension'];
    }

    /**
     * Obtém caminho para thumbnail
     */
    private function getThumbnailPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
    }

    /**
     * Obtém caminho para versão WebP
     */
    private function getWebPPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    }

    /**
     * Calcula estatísticas de otimização
     */
    public function getOptimizationStats(string $originalPath, string $optimizedPath): array
    {
        if (!Storage::disk('public')->exists($originalPath) || !Storage::disk('public')->exists($optimizedPath)) {
            return ['saved_bytes' => 0, 'saved_percentage' => 0];
        }

        $originalSize = Storage::disk('public')->size($originalPath);
        $optimizedSize = Storage::disk('public')->size($optimizedPath);

        $savedBytes = $originalSize - $optimizedSize;
        $savedPercentage = $originalSize > 0 ? round(($savedBytes / $originalSize) * 100, 2) : 0;

        return [
            'original_size' => $originalSize,
            'optimized_size' => $optimizedSize,
            'saved_bytes' => $savedBytes,
            'saved_percentage' => $savedPercentage
        ];
    }
}
