# Guia de Deploy em Produção - Sistema de Otimização de Imagens

## Problema Identificado

**Erro**: `Class "Intervention\Image\Facades\Image" not found`

**Causa**: A biblioteca `intervention/image` não está instalada no servidor de produção.

## Solução

### 1. Instalar Dependências no Servidor

```bash
# Acessar o diretório do projeto
cd /path/to/ecommerce_perm_shield

# Instalar dependências
composer install --no-dev --optimize-autoloader

# OU se precisar de dependências de desenvolvimento
composer install --optimize-autoloader
```

### 2. Verificar Instalação

```bash
# Verificar se a biblioteca foi instalada
composer show intervention/image

# Verificar se o autoload foi gerado
ls -la vendor/intervention/
```

### 3. Limpar Cache do Laravel

```bash
# Limpar todos os caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Otimizar autoloader
composer dump-autoload --optimize
```

### 4. Verificar Extensões PHP

```bash
# Verificar se as extensões necessárias estão instaladas
php -m | grep -i gd
php -m | grep -i imagick

# Se não estiverem instaladas, instalar:
sudo apt-get update
sudo apt-get install php8.1-gd php8.1-imagick
# OU para outras versões do PHP
sudo apt-get install php8.0-gd php8.0-imagick
```

### 5. Reiniciar Serviços

```bash
# Reiniciar PHP-FPM
sudo systemctl restart php8.1-fpm
# OU
sudo systemctl restart php8.0-fpm

# Reiniciar Apache/Nginx
sudo systemctl restart apache2
# OU
sudo systemctl restart nginx
```

## Verificação Pós-Instalação

### 1. Testar Comando

```bash
# Testar se o comando funciona
php artisan images:optimize --dry-run

# Verificar se não há erros
php artisan list | grep images
```

### 2. Verificar Logs

```bash
# Verificar logs do Laravel
tail -f storage/logs/laravel.log

# Verificar logs do sistema
sudo journalctl -u php8.1-fpm -f
```

## Problemas Comuns e Soluções

### Problema 1: Permissões de Arquivo

```bash
# Corrigir permissões
sudo chown -R www-data:www-data storage/
sudo chmod -R 755 storage/
sudo chmod -R 775 storage/logs/
```

### Problema 2: Memória Insuficiente

```bash
# Aumentar limite de memória
php -d memory_limit=1G artisan images:optimize

# OU editar php.ini
sudo nano /etc/php/8.1/fpm/php.ini
# Alterar: memory_limit = 1G
```

### Problema 3: Extensões PHP Ausentes

```bash
# Instalar dependências do sistema
sudo apt-get install libpng-dev libjpeg-dev libfreetype6-dev

# Reinstalar PHP com extensões
sudo apt-get install --reinstall php8.1-gd php8.1-imagick
```

### Problema 4: Autoload Corrompido

```bash
# Remover vendor e reinstalar
rm -rf vendor/
rm composer.lock
composer install --no-dev --optimize-autoloader
```

## Script de Deploy Automatizado

Crie um arquivo `deploy.sh` no servidor:

```bash
#!/bin/bash

echo "🚀 Iniciando deploy..."

# Parar aplicação (opcional)
# sudo systemctl stop php8.1-fpm

# Fazer backup
cp -r . ../backup_$(date +%Y%m%d_%H%M%S)

# Atualizar código
git pull origin main

# Instalar dependências
composer install --no-dev --optimize-autoloader

# Limpar caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Otimizar autoloader
composer dump-autoload --optimize

# Corrigir permissões
sudo chown -R www-data:www-data storage/
sudo chmod -R 755 storage/

# Reiniciar serviços
sudo systemctl restart php8.1-fpm
sudo systemctl restart apache2

echo "✅ Deploy concluído!"

# Testar sistema
php artisan images:optimize --dry-run
```

## Monitoramento

### 1. Verificar Status dos Serviços

```bash
# Status do PHP-FPM
sudo systemctl status php8.1-fpm

# Status do Apache/Nginx
sudo systemctl status apache2
# OU
sudo systemctl status nginx

# Logs em tempo real
sudo tail -f /var/log/php8.1-fpm.log
```

### 2. Verificar Uso de Recursos

```bash
# Uso de memória
free -h

# Uso de disco
df -h

# Processos PHP
ps aux | grep php
```

## Troubleshooting Avançado

### 1. Debug de Autoload

```bash
# Verificar autoload gerado
php -r "var_dump(class_exists('Intervention\Image\Image'));"

# Verificar namespace
php -r "var_dump(get_included_files());"
```

### 2. Verificar Versões

```bash
# Versão do PHP
php -v

# Versão do Composer
composer --version

# Versão do Laravel
php artisan --version
```

### 3. Logs Detalhados

```bash
# Habilitar debug no .env
APP_DEBUG=true
LOG_LEVEL=debug

# Ver logs específicos
grep "Intervention" storage/logs/laravel.log
```

## Contato e Suporte

Se os problemas persistirem:

1. Verificar logs em `storage/logs/laravel.log`
2. Verificar logs do sistema: `sudo journalctl -u php8.1-fpm`
3. Verificar permissões de arquivos
4. Verificar extensões PHP instaladas
5. Contatar equipe de desenvolvimento

## Comandos Úteis

```bash
# Verificar estrutura do projeto
tree -L 2 -I vendor

# Verificar dependências instaladas
composer show

# Verificar autoload
composer dump-autoload --classmap-authoritative

# Verificar configurações PHP
php -i | grep -i memory
php -i | grep -i max_execution_time
```
