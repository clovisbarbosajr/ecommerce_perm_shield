# Correção de Assets em Emails com Filas do Laravel

## Problema

Quando os emails são enviados utilizando as filas (queues) do Laravel, as imagens e assets não carregam corretamente, resultando em imagens quebradas nos emails.

### Causa do Problema

1. **Contexto das Filas**: Quando os emails são processados via filas, o contexto da aplicação pode não ter acesso ao `APP_URL` correto
2. **Caminho Relativo**: O helper `asset()` depende do `APP_URL` para gerar URLs absolutas
3. **Processamento em Background**: As filas são processadas em background, onde o contexto web pode não estar disponível

## Solução Implementada

### 1. Configuração no AppServiceProvider

Adicionada configuração no `AppServiceProvider` para garantir que o `APP_URL` seja configurado corretamente para filas:

```php
// Garante que o APP_URL seja configurado corretamente para filas
if (app()->runningInConsole() || app()->bound('queue.worker')) {
    if (!config('app.url')) {
        config(['app.url' => env('APP_URL', 'http://127.0.0.1:8000')]);
    }
}
```

### 2. Atualização do Template

O template `resources/views/mail/template.blade.php` foi atualizado para usar `config('app.url')` diretamente:

```php
<!-- Antes -->
<img src="{{ asset('template/images/logos/logo-permsite.png') }}" class="logo" alt="PermShield Logo"/>

<!-- Depois -->
<img src="{{ config('app.url') }}/template/images/logos/logo-permsite.png" class="logo" alt="PermShield Logo"/>
```

### 3. Trait EmailAssetTrait (Opcional)

Para emails que precisam de processamento adicional, foi criado um trait em `app/Traits/EmailAssetTrait.php`:

```php
trait EmailAssetTrait
{
    protected function ensureAppUrl()
    {
        if (!config('app.url')) {
            config(['app.url' => env('APP_URL', 'http://127.0.0.1:8000')]);
        }
    }

    protected function processEmailContent($html)
    {
        $this->ensureAppUrl();
        
        // Substitui referências de asset() por URLs absolutas
        $html = preg_replace_callback(
            '/\{\{\s*asset\(\s*[\'"]([^\'"]+)[\'"]\s*\)\s*\}\}/',
            function ($matches) {
                return config('app.url') . '/' . ltrim($matches[1], '/');
            },
            $html
        );
        
        return $html;
    }
}
```

## Como Usar

### Para Novos Emails

Use `config('app.url')` diretamente nos templates de email:

```php
<img src="{{ config('app.url') }}/template/images/logos/logo-permsite.png" alt="Logo"/>
```

### Para Emails Existentes

Atualize as classes de email existentes para usar o trait (opcional):

```php
use App\Traits\EmailAssetTrait;

class ContactForm extends Mailable
{
    use Queueable, SerializesModels, EmailAssetTrait;
    
    public function build()
    {
        $html = view('mail.contact-form', $this->data)->render();
        $html = $this->processEmailContent($html); // Opcional
        
        return $this->html($html);
    }
}
```

## Teste

Para testar se a solução está funcionando, você pode criar um comando temporário:

```php
// Em app/Console/Commands/TestEmailTemplate.php
public function handle()
{
    $html = View::make('mail.template')->render();
    
    if (strpos($html, 'http://127.0.0.1:8000/template/images/logos/logo-permsite.png') !== false) {
        $this->info('✓ URL da logo está correta');
    }
}
```

## Benefícios

1. **Simplicidade**: Solução direta e fácil de implementar
2. **Compatibilidade**: Funciona tanto em contexto web quanto em filas
3. **Robustez**: Garante que URLs absolutas sejam sempre geradas
4. **Manutenibilidade**: Código claro e fácil de entender

## Configuração de Ambiente

Certifique-se de que o `APP_URL` esteja configurado corretamente no arquivo `.env`:

```env
APP_URL=http://127.0.0.1:8000
```

Para produção, use a URL real do seu domínio:

```env
APP_URL=https://seudominio.com
```

## Solução Alternativa (Se Necessário)

Se você precisar de uma função helper mais robusta, pode adicionar no `AppServiceProvider`:

```php
// Registra a função asset_url globalmente
if (!function_exists('asset_url')) {
    function asset_url($path)
    {
        $path = ltrim($path, '/');
        $baseUrl = config('app.url');
        $baseUrl = rtrim($baseUrl, '/');
        return $baseUrl . '/' . $path;
    }
}
```

E então usar nos templates:

```php
<img src="{{ asset_url('template/images/logos/logo-permsite.png') }}" alt="Logo"/>
``` 
