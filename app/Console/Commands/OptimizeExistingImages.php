<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ProductImage;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Storage;

class OptimizeExistingImages extends Command
{
    protected $signature = 'images:optimize {--force : Forçar reotimização}';
    protected $description = 'Otimizar todas as imagens existentes no storage';

    public function handle()
    {
        $this->info('Iniciando otimização de imagens...');
        
        $images = ProductImage::all();
        $bar = $this->output->createProgressBar($images->count());
        
        foreach ($images as $image) {
            $this->optimizeImage($image);
            $bar->advance();
        }
        
        $bar->finish();
        $this->info("\nOtimização concluída!");
    }
    
    private function optimizeImage($image)
    {
        $path = $image->file;
        
        if (!Storage::disk('public')->exists($path)) {
            return;
        }
        
        // Implementar lógica de otimização para imagens existentes
        // Gerar thumbnails, conversão para WebP, etc.
    }
}
