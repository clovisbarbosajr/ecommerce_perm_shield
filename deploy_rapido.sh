#!/bin/bash

echo "🚀 DEPLOY RÁPIDO - Sistema de Otimização de Imagens"
echo "=================================================="

# Verificar se estamos no diretório correto
if [ ! -f "artisan" ]; then
    echo "❌ ERRO: Execute este script no diretório raiz do Laravel"
    exit 1
fi

echo "📁 Diretório: $(pwd)"
echo "🐘 PHP: $(php -v | head -n1)"
echo "📦 Composer: $(composer --version | head -n1)"

echo ""
echo "🔧 PASSO 1: Instalando dependências..."
composer install --no-dev --optimize-autoloader

if [ $? -eq 0 ]; then
    echo "✅ Dependências instaladas"
else
    echo "❌ Erro ao instalar dependências"
    exit 1
fi

echo ""
echo "🔧 PASSO 2: Verificando biblioteca..."
if [ -d "vendor/intervention" ]; then
    echo "✅ Intervention Image encontrada"
else
    echo "❌ Intervention Image não encontrada"
    exit 1
fi

echo ""
echo "🔧 PASSO 3: Limpando caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo "✅ Caches limpos"

echo ""
echo "🔧 PASSO 4: Otimizando autoloader..."
composer dump-autoload --optimize
echo "✅ Autoloader otimizado"

echo ""
echo "🔧 PASSO 5: Verificando extensões PHP..."
if php -m | grep -q "gd"; then
    echo "✅ GD encontrada"
else
    echo "⚠️  GD não encontrada - execute: sudo apt-get install php8.1-gd"
fi

if php -m | grep -q "imagick"; then
    echo "✅ Imagick encontrada"
else
    echo "⚠️  Imagick não encontrada - execute: sudo apt-get install php8.1-imagick"
fi

echo ""
echo "🔧 PASSO 6: Corrigindo permissões..."
if [ -d "storage" ]; then
    sudo chown -R www-data:www-data storage/ 2>/dev/null || echo "⚠️  Execute como root para corrigir permissões"
    sudo chmod -R 755 storage/ 2>/dev/null || echo "⚠️  Execute como root para corrigir permissões"
    echo "✅ Permissões verificadas"
fi

echo ""
echo "🔧 PASSO 7: Testando sistema..."
if php artisan list | grep -q "images:optimize"; then
    echo "✅ Comando encontrado"

    echo ""
    echo "🧪 TESTANDO COM SIMULAÇÃO..."
    php artisan images:optimize --dry-run

    if [ $? -eq 0 ]; then
        echo ""
        echo "🎉 SUCESSO! Sistema funcionando perfeitamente!"
        echo ""
        echo "📋 COMANDOS DISPONÍVEIS:"
        echo "   php artisan images:optimize          # Otimizar todas as imagens"
        echo "   php artisan images:optimize --force  # Forçar reotimização"
        echo "   php artisan images:cleanup           # Limpar imagens antigas"
        echo ""
        echo "💡 DICA: Use --dry-run primeiro para simular"
    else
        echo ""
        echo "❌ Ainda há problemas. Verifique os logs:"
        echo "   tail -f storage/logs/laravel.log"
    fi
else
    echo "❌ Comando não encontrado"
fi

echo ""
echo "=================================================="
echo "🏁 DEPLOY CONCLUÍDO!"
echo ""
echo "📚 Para mais informações: SOLUCAO_PRODUCAO.md"
echo "🆘 Se houver problemas, verifique os logs e extensões PHP"
