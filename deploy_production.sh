#!/bin/bash

echo "🚀 Resolvendo problema de otimização de imagens em produção..."
echo "=========================================================="

# Verificar se estamos no diretório correto
if [ ! -f "artisan" ]; then
    echo "❌ Erro: Execute este script no diretório raiz do Laravel"
    exit 1
fi

echo "📁 Diretório atual: $(pwd)"
echo "🐘 Versão do PHP: $(php -v | head -n1)"
echo "📦 Versão do Composer: $(composer --version | head -n1)"

echo ""
echo "🔧 Passo 1: Verificando dependências..."
if [ ! -d "vendor/intervention" ]; then
    echo "⚠️  Biblioteca Intervention Image não encontrada"
    echo "📥 Instalando dependências..."

    # Fazer backup do composer.lock se existir
    if [ -f "composer.lock" ]; then
        cp composer.lock composer.lock.backup
        echo "💾 Backup do composer.lock criado"
    fi

    # Instalar dependências
    composer install --no-dev --optimize-autoloader

    if [ $? -eq 0 ]; then
        echo "✅ Dependências instaladas com sucesso"
    else
        echo "❌ Erro ao instalar dependências"
        echo "🔍 Verifique se o Composer está funcionando"
        exit 1
    fi
else
    echo "✅ Biblioteca Intervention Image encontrada"
fi

echo ""
echo "🔧 Passo 2: Verificando extensões PHP..."
if php -m | grep -q "gd"; then
    echo "✅ Extensão GD encontrada"
else
    echo "⚠️  Extensão GD não encontrada"
    echo "💡 Execute: sudo apt-get install php8.1-gd"
fi

if php -m | grep -q "imagick"; then
    echo "✅ Extensão Imagick encontrada"
else
    echo "⚠️  Extensão Imagick não encontrada"
    echo "💡 Execute: sudo apt-get install php8.1-imagick"
fi

echo ""
echo "🔧 Passo 3: Limpando caches do Laravel..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo "✅ Caches limpos"

echo ""
echo "🔧 Passo 4: Otimizando autoloader..."
composer dump-autoload --optimize
echo "✅ Autoloader otimizado"

echo ""
echo "🔧 Passo 5: Verificando permissões..."
if [ -d "storage" ]; then
    echo "📁 Corrigindo permissões do storage..."
    sudo chown -R www-data:www-data storage/ 2>/dev/null || echo "⚠️  Não foi possível alterar owner (execute como root)"
    sudo chmod -R 755 storage/ 2>/dev/null || echo "⚠️  Não foi possível alterar permissões (execute como root)"
    echo "✅ Permissões verificadas"
fi

echo ""
echo "🔧 Passo 6: Testando comando de otimização..."
if php artisan list | grep -q "images:optimize"; then
    echo "✅ Comando images:optimize encontrado"

    echo ""
    echo "🧪 Testando com modo simulação..."
    php artisan images:optimize --dry-run

    if [ $? -eq 0 ]; then
        echo ""
        echo "🎉 SUCESSO! Sistema de otimização funcionando"
        echo ""
        echo "📋 Comandos disponíveis:"
        echo "   php artisan images:optimize          # Otimizar todas as imagens"
        echo "   php artisan images:optimize --force  # Forçar reotimização"
        echo "   php artisan images:cleanup           # Limpar imagens antigas"
        echo ""
        echo "💡 Dica: Use --dry-run primeiro para simular"
    else
        echo ""
        echo "❌ Ainda há problemas. Verifique os logs:"
        echo "   tail -f storage/logs/laravel.log"
    fi
else
    echo "❌ Comando images:optimize não encontrado"
    echo "🔍 Verifique se os arquivos foram criados corretamente"
fi

echo ""
echo "🔧 Passo 7: Verificando logs..."
if [ -f "storage/logs/laravel.log" ]; then
    echo "📄 Últimas linhas do log:"
    tail -5 storage/logs/laravel.log
else
    echo "⚠️  Arquivo de log não encontrado"
fi

echo ""
echo "=========================================================="
echo "🏁 Processo concluído!"
echo ""
echo "📚 Para mais informações, consulte: docs/DEPLOY_PRODUCTION.md"
echo "🆘 Se houver problemas, verifique os logs e extensões PHP"
