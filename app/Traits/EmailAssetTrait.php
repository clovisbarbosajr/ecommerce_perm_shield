<?php

namespace App\Traits;

trait EmailAssetTrait
{
    /**
     * Garante que a URL base esteja configurada corretamente para emails
     */
    protected function ensureAppUrl()
    {
        if (!config('app.url')) {
            config(['app.url' => env('APP_URL', 'http://127.0.0.1:8000')]);
        }
    }

    /**
     * Processa o conteúdo HTML do email para garantir que os assets sejam resolvidos corretamente
     */
    protected function processEmailContent($html)
    {
        // Garante que a URL base esteja configurada
        $this->ensureAppUrl();

        // Substitui referências de asset() por URLs absolutas
        $html = preg_replace_callback(
            '/\{\{\s*asset\(\s*[\'"]([^\'"]+)[\'"]\s*\)\s*\}\}/',
            function ($matches) {
                return asset_url($matches[1]);
            },
            $html
        );

        return $html;
    }
}
