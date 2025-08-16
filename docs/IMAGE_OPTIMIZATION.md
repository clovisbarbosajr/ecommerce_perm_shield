# Sistema de Otimização de Imagens

## Visão Geral

Este sistema implementa otimização automática de imagens no Laravel, incluindo redimensionamento, compressão, geração de thumbnails e conversão para WebP.

## Funcionalidades

### 🚀 Otimização Automática
- Redimensionamento inteligente mantendo proporção
- Compressão com qualidade configurável
- Geração automática de thumbnails
- Conversão para formato WebP
- Remoção de metadados desnecessários

### 📱 Múltiplos Tamanhos
- **Thumbnail**: 150x150px (qualidade 80%)
- **Small**: 300x300px (qualidade 85%)
- **Medium**: 600x600px (qualidade 85%)
- **Large**: 800x800px (qualidade 85%)
- **Original**: Mantém tamanho original (qualidade 90%)

### 🌐 Suporte a Formatos
- JPEG com compressão otimizada
- PNG com otimização
- WebP para navegadores modernos
- Fallback automático para formatos tradicionais

## Instalação

### 1. Instalar Dependências

```bash
composer require intervention/image
```

### 2. Publicar Configurações (Opcional)

```bash
php artisan vendor:publish --tag=image-optimization
```

### 3. Verificar Configurações

O arquivo `config/image-optimization.php` contém todas as configurações:

```php
'default' => [
    'quality' => 85,
    'max_width' => 800,
    'max_height' => 800,
    'thumb_quality' => 80,
    'thumb_width' => 150,
    'thumb_height' => 150,
],
```

## Uso

### Comandos Artisan

#### Otimizar Imagens Existentes

```bash
# Otimizar todas as imagens
php artisan images:optimize

# Forçar reotimização
php artisan images:optimize --force

# Simular sem fazer alterações
php artisan images:optimize --dry-run

# Otimizar apenas imagens de um diretório específico
php artisan images:optimize --path=products/beach-beige
```

#### Limpar Imagens Antigas

```bash
# Limpar imagens mais antigas que 30 dias
php artisan images:cleanup

# Limpar imagens mais antigas que 60 dias
php artisan images:cleanup --older-than=60

# Simular limpeza
php artisan images:cleanup --dry-run

# Forçar limpeza sem confirmação
php artisan images:cleanup --force
```

### Uso nos Templates

#### Helper de Imagens

```php
// Imagem otimizada média
{{ \App\Helpers\ImageHelper::medium($product->image) }}

// Thumbnail
{{ \App\Helpers\ImageHelper::thumbnail($product->image) }}

// Imagem grande
{{ \App\Helpers\ImageHelper::large($product->image) }}

// Tag picture com WebP
{!! \App\Helpers\ImageHelper::picture($product->image, 'Alt text', 'css-class') !!}
```

#### Exemplo no Blade

```blade
@if (count($product->images) > 0)
    {!! \App\Helpers\ImageHelper::picture(
        $product->images[0]->file, 
        $product->images[0]->alt ?? $product->product_title, 
        'img-1', 
        'medium'
    ) !!}
@endif
```

### Uso no Código

#### Serviço de Otimização

```php
use App\Services\ImageOptimizationService;

$imageOptimizer = new ImageOptimizationService();

// Otimizar imagem existente
$optimizedPath = $imageOptimizer->optimizeExistingImage('products/image.jpg');

// Otimizar e armazenar nova imagem
$optimizedImages = $imageOptimizer->optimizeAndStore($uploadedFile, 'products');
```

## Configuração

### Configurações Principais

```php
'optimization' => [
    'auto_optimize_on_upload' => true,    // Otimizar automaticamente no upload
    'generate_thumbnails' => true,        // Gerar thumbnails
    'convert_to_webp' => true,           // Converter para WebP
    'strip_metadata' => true,            // Remover metadados
    'progressive_jpeg' => true,          // JPEG progressivo
],

'storage' => [
    'disk' => 'public',                  // Disco de storage
    'keep_original' => true,             // Manter original
    'cleanup_after_days' => 30,         // Limpar após X dias
],
```

### Configurações de Qualidade

```php
'sizes' => [
    'thumb' => [
        'width' => 150,
        'height' => 150,
        'quality' => 80,                 // Qualidade menor para thumbnails
        'suffix' => '_thumb'
    ],
    'medium' => [
        'width' => 600,
        'height' => 600,
        'quality' => 85,                 // Qualidade balanceada
        'suffix' => '_medium'
    ],
],
```

## Monitoramento

### Logs

O sistema gera logs detalhados para monitoramento:

```php
// Log de sucesso
Log::info("Imagem otimizada com sucesso: {$path}");

// Log de erro
Log::error("Erro ao otimizar imagem: {$path}", [
    'error' => $e->getMessage()
]);
```

### Estatísticas

Os comandos exibem estatísticas detalhadas:

```
📈 RESULTADOS DA OTIMIZAÇÃO
========================
┌─────────────────────┬─────────┐
│ Métrica             │ Valor   │
├─────────────────────┼─────────┤
│ Total de imagens    │ 150     │
│ Processadas         │ 145     │
│ Puladas             │ 3       │
│ Erros               │ 2       │
│ Bytes economizados  │ 2.5 MB  │
│ Redução média       │ 35.2%   │
└─────────────────────┴─────────┘
```

## Manutenção

### Limpeza Automática

Configure um cron job para limpeza automática:

```bash
# Adicionar ao crontab
0 2 * * 0 cd /path/to/project && php artisan images:cleanup --older-than=90 --force
```

### Monitoramento de Espaço

```bash
# Verificar uso do storage
du -sh storage/app/public/*

# Verificar imagens otimizadas
find storage/app/public -name "*_optimized*" | wc -l
```

## Troubleshooting

### Problemas Comuns

#### 1. Erro de Memória

```bash
# Aumentar limite de memória
php -d memory_limit=1G artisan images:optimize
```

#### 2. Imagens Não Otimizadas

```bash
# Verificar permissões
chmod -R 755 storage/app/public

# Verificar symbolic link
php artisan storage:link
```

#### 3. Erro de GD/Imagick

```bash
# Verificar extensões PHP
php -m | grep -i image

# Instalar dependências do sistema
sudo apt-get install libpng-dev libjpeg-dev libfreetype6-dev
```

### Logs de Debug

```bash
# Ver logs em tempo real
tail -f storage/logs/laravel.log | grep "ImageOptimization"

# Ver logs específicos
grep "otimizar" storage/logs/laravel.log
```

## Performance

### Benefícios Esperados

- **Redução de tamanho**: 30-70% dependendo da imagem
- **Carregamento mais rápido**: Thumbnails pré-gerados
- **Suporte a WebP**: Melhor compressão para navegadores modernos
- **Lazy loading**: Carregamento sob demanda

### Métricas de Performance

```bash
# Antes da otimização
ls -lh storage/app/public/products/beach-beige/
# -rw-r--r-- 1 user user 26K Mar 25 22:06 N5HCE0WfCSbjjhEimlh9Hk8mMK2EnQMOb3zJ2gjJ.jpg

# Após otimização
ls -lh storage/app/public/products/beach-beige/
# -rw-r--r-- 1 user user 18K Mar 25 22:06 N5HCE0WfCSbjjhEimlh9Hk8mMK2EnQMOb3zJ2gjJ_optimized.jpg
# -rw-r--r-- 1 user user 8.5K Mar 25 22:06 N5HCE0WfCSbjjhEimlh9Hk8mMK2EnQMOb3zJ2gjJ_thumb.jpg
# -rw-r--r-- 1 user user 15K Mar 25 22:06 N5HCE0WfCSbjjhEimlh9Hk8mMK2EnQMOb3zJ2gjJ.webp
```

## Próximos Passos

### Melhorias Futuras

1. **CDN Integration**: Suporte a CDNs para distribuição global
2. **AI Optimization**: Otimização inteligente baseada em conteúdo
3. **Batch Processing**: Processamento em lotes para grandes volumes
4. **Real-time Monitoring**: Dashboard de monitoramento em tempo real
5. **Cloud Storage**: Suporte a S3, Google Cloud Storage, etc.

### Contribuição

Para contribuir com melhorias:

1. Fork do repositório
2. Criar branch para feature
3. Implementar mudanças
4. Adicionar testes
5. Criar Pull Request

## Suporte

Para dúvidas ou problemas:

- Verificar logs em `storage/logs/laravel.log`
- Consultar documentação do Intervention Image
- Abrir issue no repositório
- Contatar equipe de desenvolvimento
