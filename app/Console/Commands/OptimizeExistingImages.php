<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ProductImage;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class OptimizeExistingImages extends Command
{
    protected $signature = 'images:optimize {--force : Forçar reotimização} {--path= : Caminho específico para otimizar} {--dry-run : Apenas simular sem fazer alterações}';
    protected $description = 'Otimizar todas as imagens existentes no storage';

    protected $imageOptimizer;
    protected $stats = [
        'total' => 0,
        'processed' => 0,
        'skipped' => 0,
        'errors' => 0,
        'total_saved_bytes' => 0,
        'total_saved_percentage' => 0
    ];

    public function __construct()
    {
        parent::__construct();
        $this->imageOptimizer = new ImageOptimizationService();
    }

    public function handle()
    {
        $this->info('🚀 Iniciando otimização de imagens...');

        if ($this->option('dry-run')) {
            $this->warn('⚠️  MODO SIMULAÇÃO - Nenhuma alteração será feita');
        }

        $images = $this->getImagesToProcess();
        $this->stats['total'] = $images->count();

        if ($this->stats['total'] === 0) {
            $this->info('✅ Nenhuma imagem encontrada para processar');
            return;
        }

        $this->info("📊 Total de imagens encontradas: {$this->stats['total']}");

        $bar = $this->output->createProgressBar($this->stats['total']);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s%/%estimated:-6s% %memory:6s%');

        foreach ($images as $image) {
            $this->processImage($image);
            $bar->advance();
        }

        $bar->finish();
        $this->displayResults();
    }

    private function getImagesToProcess()
    {
        $query = ProductImage::query();

        if ($path = $this->option('path')) {
            $query->where('file', 'like', "%{$path}%");
        }

        return $query->get();
    }

    private function processImage($image)
    {
        try {
            $path = $image->file;

            if (!Storage::disk('public')->exists($path)) {
                $this->stats['skipped']++;
                Log::warning("Imagem não encontrada no storage: {$path}");
                return;
            }

            if ($this->option('dry-run')) {
                $this->simulateOptimization($path);
                $this->stats['processed']++;
                return;
            }

            $result = $this->imageOptimizer->optimizeExistingImage($path, $this->option('force'));

            if ($result) {
                $this->stats['processed']++;
                $this->updateOptimizationStats($path, $result);
            } else {
                $this->stats['skipped']++;
            }

        } catch (\Exception $e) {
            $this->stats['errors']++;
            Log::error("Erro ao processar imagem: {$image->file}", [
                'error' => $e->getMessage(),
                'image_id' => $image->id
            ]);
        }
    }

    private function simulateOptimization($path)
    {
        $originalSize = Storage::disk('public')->size($path);
        $estimatedSize = round($originalSize * 0.7); // Estimativa de 30% de redução

        $this->stats['total_saved_bytes'] += ($originalSize - $estimatedSize);
        $this->stats['total_saved_percentage'] += 30;
    }

    private function updateOptimizationStats($originalPath, $optimizedPath)
    {
        $stats = $this->imageOptimizer->getOptimizationStats($originalPath, $optimizedPath);

        if ($stats['saved_bytes'] > 0) {
            $this->stats['total_saved_bytes'] += $stats['saved_bytes'];
            $this->stats['total_saved_percentage'] += $stats['saved_percentage'];
        }
    }

    private function displayResults()
    {
        $this->newLine(2);
        $this->info('📈 RESULTADOS DA OTIMIZAÇÃO');
        $this->info('========================');

        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Total de imagens', $this->stats['total']],
                ['Processadas', $this->stats['processed']],
                ['Puladas', $this->stats['skipped']],
                ['Erros', $this->stats['errors']],
                ['Bytes economizados', $this->formatBytes($this->stats['total_saved_bytes'])],
                ['Redução média', round($this->stats['total_saved_percentage'] / max($this->stats['processed'], 1), 2) . '%']
            ]
        );

        if ($this->stats['errors'] > 0) {
            $this->warn("⚠️  {$this->stats['errors']} imagens tiveram erros. Verifique os logs para mais detalhes.");
        }

        if ($this->stats['total_saved_bytes'] > 0) {
            $this->info("💾 Total economizado: " . $this->formatBytes($this->stats['total_saved_bytes']));
        }

        $this->info('✅ Otimização concluída!');
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
