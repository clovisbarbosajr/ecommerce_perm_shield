<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CleanupOptimizedImages extends Command
{
    protected $signature = 'images:cleanup {--older-than=30 : Dias para considerar imagem como antiga} {--dry-run : Apenas simular sem fazer alterações} {--force : Forçar limpeza sem confirmação}';
    protected $description = 'Limpar imagens antigas e otimizadas para liberar espaço em disco';

    protected $stats = [
        'files_found' => 0,
        'files_deleted' => 0,
        'space_freed' => 0,
        'errors' => 0
    ];

    public function handle()
    {
        $this->info('🧹 Iniciando limpeza de imagens...');

        if ($this->option('dry-run')) {
            $this->warn('⚠️  MODO SIMULAÇÃO - Nenhuma alteração será feita');
        }

        $days = (int) $this->option('older-than');
        $this->info("📅 Procurando imagens mais antigas que {$days} dias");

        $filesToDelete = $this->findOldFiles($days);

        if ($filesToDelete->isEmpty()) {
            $this->info('✅ Nenhuma imagem antiga encontrada para limpeza');
            return;
        }

        $this->stats['files_found'] = $filesToDelete->count();
        $this->displayFilesToDelete($filesToDelete);

        if (!$this->shouldProceed()) {
            $this->info('❌ Operação cancelada pelo usuário');
            return;
        }

        $this->deleteFiles($filesToDelete);
        $this->displayResults();
    }

    private function findOldFiles($days)
    {
        $cutoffDate = now()->subDays($days);
        $files = collect();

        $directories = ['products', 'sliders', 'WarrantyCertificates'];

        foreach ($directories as $directory) {
            if (Storage::disk('public')->exists($directory)) {
                $files = $files->merge($this->scanDirectory($directory, $cutoffDate));
            }
        }

        return $files;
    }

    private function scanDirectory($directory, $cutoffDate)
    {
        $files = collect();
        $contents = Storage::disk('public')->listContents($directory, true);

        foreach ($contents as $item) {
            if ($item['type'] === 'file') {
                $path = $item['path'];
                $lastModified = Storage::disk('public')->lastModified($path);

                if ($lastModified < $cutoffDate->timestamp) {
                    $size = Storage::disk('public')->size($path);
                    $files->push([
                        'path' => $path,
                        'size' => $size,
                        'last_modified' => $lastModified,
                        'days_old' => now()->diffInDays($lastModified)
                    ]);
                }
            }
        }

        return $files;
    }

    private function displayFilesToDelete($files)
    {
        $this->newLine();
        $this->info("📋 Arquivos encontrados para limpeza: {$files->count()}");

        $totalSize = $files->sum('size');
        $this->info("💾 Espaço total: " . $this->formatBytes($totalSize));

        if ($this->option('dry-run')) {
            $this->warn('⚠️  MODO SIMULAÇÃO - Estes arquivos seriam removidos:');
        } else {
            $this->warn('🗑️  Estes arquivos serão removidos:');
        }

        $tableData = [];
        foreach ($files->take(20) as $file) { // Mostrar apenas os primeiros 20
            $tableData[] = [
                $file['path'],
                $this->formatBytes($file['size']),
                $file['days_old'] . ' dias'
            ];
        }

        if ($files->count() > 20) {
            $tableData[] = ['...', '...', '...'];
        }

        $this->table(
            ['Arquivo', 'Tamanho', 'Idade'],
            $tableData
        );
    }

    private function shouldProceed()
    {
        if ($this->option('force')) {
            return true;
        }

        if ($this->option('dry-run')) {
            return true;
        }

        return $this->confirm('Deseja continuar com a remoção destes arquivos?');
    }

    private function deleteFiles($files)
    {
        $bar = $this->output->createProgressBar($files->count());
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s%/%estimated:-6s%');

        foreach ($files as $file) {
            try {
                if (!$this->option('dry-run')) {
                    Storage::disk('public')->delete($file['path']);
                    $this->stats['files_deleted']++;
                    $this->stats['space_freed'] += $file['size'];
                }
            } catch (\Exception $e) {
                $this->stats['errors']++;
                Log::error("Erro ao deletar arquivo: {$file['path']}", [
                    'error' => $e->getMessage()
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
    }

    private function displayResults()
    {
        $this->newLine(2);
        $this->info('📊 RESULTADOS DA LIMPEZA');
        $this->info('=======================');

        $this->table(
            ['Métrica', 'Valor'],
            [
                ['Arquivos encontrados', $this->stats['files_found']],
                ['Arquivos removidos', $this->stats['files_deleted']],
                ['Espaço liberado', $this->formatBytes($this->stats['space_freed'])],
                ['Erros', $this->stats['errors']]
            ]
        );

        if ($this->stats['errors'] > 0) {
            $this->warn("⚠️  {$this->stats['errors']} arquivos tiveram erros. Verifique os logs para mais detalhes.");
        }

        if ($this->stats['space_freed'] > 0) {
            $this->info("💾 Espaço total liberado: " . $this->formatBytes($this->stats['space_freed']));
        }

        $this->info('✅ Limpeza concluída!');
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
