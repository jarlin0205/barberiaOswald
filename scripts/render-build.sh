#!/bin/sh

# Salir si hay errores
set -e

echo "🚀 Iniciando proceso de construcción para Render..."

# 1. Caché de configuraciones (Importante para velocidad en producción)
echo "📦 Optimizando Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Enlace simbólico de almacenamiento
echo "🔗 Creando enlaces simbólicos..."
php artisan storage:link || echo "Storage link already exists"

# 3. Migraciones de Base de Datos
# Nota: En Supabase, esto aplicará el esquema PostgreSQL
echo "🗄️ Ejecutando migraciones..."
php artisan migrate --force

echo "✅ Construcción completada con éxito!"
