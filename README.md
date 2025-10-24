# Panel Laravel - Proyecto Base

Proyecto base Laravel 12 configurado para hosting compartido con reglas y mejores prácticas incluidas.

---

## 🎯 Información del Proyecto

- **Framework**: Laravel 12.34.0
- **PHP**: 8.2.12
- **Base de Datos**: MySQL 5.7+ (producción), SQLite (desarrollo)
- **Frontend**: Blade + Tailwind CSS v4
- **Hosting**: Compartido (Apache 2.4.59)

---

## 📚 Documentación

### Documentos Universales (para TODOS los proyectos):

- **[docs/GENERAL_RULES.md](docs/GENERAL_RULES.md)** ⭐
  - Reglas universales de desarrollo
  - Stack tecnológico permitido
  - Filosofía y principios
  - Proceso de deployment
  - **Usar como base para cualquier proyecto Laravel**

- **[docs/AI_DEVELOPMENT_GUIDELINES.md](docs/AI_DEVELOPMENT_GUIDELINES.md)** ⭐
  - Trabajar con asistentes de IA
  - Mitigar alucinaciones y errores
  - Prompts efectivos
  - Checklist de verificación de código

- **[docs/SECURITY_CHECKLIST.md](docs/SECURITY_CHECKLIST.md)** ⭐
  - Checklist completo de seguridad
  - Antes, durante y después del deploy
  - Protecciones de Laravel
  - Plan de respuesta a incidentes

- **[docs/CONTEXT.md](docs/CONTEXT.md)**
  - Resumen rápido del proyecto actual
  - Flujo de trabajo
  - Recordatorios importantes

### Reglas Técnicas (específicas de este proyecto):

- **[.cursor/rules/project-rules.md](.cursor/rules/project-rules.md)**
  - Filosofía del proyecto
  - Limitaciones del servidor
  - Stack tecnológico específico

- **[.cursor/rules/i18n-rules.md](.cursor/rules/i18n-rules.md)**
  - Sistema de traducciones obligatorio
  - NUNCA hardcodear textos
  - Cambios centralizados

- **[.cursor/rules/code-conventions.md](.cursor/rules/code-conventions.md)**
  - Convenciones de código
  - Ejemplos de PHPDoc
  - Buenas prácticas

- **[.cursor/rules/deployment-rules.md](.cursor/rules/deployment-rules.md)**
  - Proceso de deployment
  - Qué subir al servidor
  - Configuración de producción

---

## 🚀 Instalación

### Desarrollo Local:

```bash
# 1. Clonar proyecto
git clone [url-del-repo]
cd proyecto

# 2. Instalar dependencias PHP
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos
# Editar .env con tus credenciales MySQL
# O crear database.sqlite en database/

# 5. Ejecutar migraciones
php artisan migrate

# 6. (Opcional) Seeders para datos de prueba
php artisan db:seed

# 7. Instalar dependencias frontend
npm install

# 8. Iniciar desarrollo
composer run dev
# O manualmente:
php artisan serve
npm run dev
```

### Producción:

Ver **[docs/GENERAL_RULES.md](docs/GENERAL_RULES.md)** para proceso completo.

**Resumen**:
1. Tests pasando
2. Compilar assets localmente: `npm run build`
3. Optimizar: `composer install --optimize-autoloader --no-dev`
4. Subir vendor/ completo (NO ejecutar composer en servidor)
5. Configurar .env de producción
6. Ejecutar migraciones
7. Optimizar Laravel (config/route/view cache)

---

## 🧪 Testing

```bash
# Ejecutar todos los tests
php artisan test

# Con cobertura
php artisan test --coverage

# Solo un test específico
php artisan test --filter test_can_create_invoice

# Verificar estilo de código
vendor/bin/pint --test
```

---

## 🌍 Internacionalización

Este proyecto usa sistema de traducciones obligatorio:

```blade
{{-- ❌ NO hacer --}}
<h1>Productos</h1>

{{-- ✅ HACER --}}
<h1>{{ __('models.product.plural') }}</h1>
```

**Archivos de idioma**: `resources/lang/es/`

**Beneficio**: Cambiar textos = editar 1 archivo, todo se actualiza.

Ver **[.cursor/rules/i18n-rules.md](.cursor/rules/i18n-rules.md)** para detalles.

---

## 📦 Comandos Útiles

```bash
# Desarrollo
composer run dev          # Servidor + Queue + Logs + Vite
php artisan serve        # Solo servidor
npm run dev              # Solo Vite

# Base de datos
php artisan migrate      # Ejecutar migraciones
php artisan migrate:fresh --seed  # Reset + seeds
php artisan db:seed      # Solo seeders

# Testing
php artisan test         # Tests
vendor/bin/pint          # Formatear código
php artisan test --coverage  # Cobertura

# Producción (en servidor)
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

## 🔧 Stack Tecnológico

### Backend:
- Laravel 12.34.0
- PHP 8.2.12
- MySQL 5.7.23
- Apache 2.4.59

### Frontend:
- Tailwind CSS v4
- Blade Templates
- Vite 7.0.7
- Alpine.js (opcional)

### Herramientas:
- Laravel Boost (MCP)
- Laravel Pint (formateo)
- PHPUnit (testing)
- Composer (dependencias)

---

## 🚨 Limitaciones del Hosting

Este proyecto está optimizado para **hosting compartido**:

- ❌ NO Node.js en servidor
- ❌ NO Docker/Sail en producción
- ❌ NO ejecutar composer/npm en servidor
- ✅ SÍ subir vendor/ completo
- ✅ SÍ compilar assets localmente
- ✅ SÍ MySQL en producción

Ver **[docs/GENERAL_RULES.md](docs/GENERAL_RULES.md)** para limitaciones completas.

---

## 📞 Soporte

### Desarrollo:
- Email: [tu email]
- GitHub Issues: [link]

### Hosting:
- cPanel: [url]
- Soporte: [contacto hosting]

---

## 📄 Licencia

Este proyecto es privado y propietario. Todos los derechos reservados.

---

## 🔄 Changelog

Ver [CHANGELOG.md](CHANGELOG.md) para historial de cambios.

---

## 🎯 Próximos Pasos

1. **Leer**: `docs/GENERAL_RULES.md` (reglas universales)
2. **Revisar**: `docs/AI_DEVELOPMENT_GUIDELINES.md` (si usas IA)
3. **Verificar**: `docs/SECURITY_CHECKLIST.md` (antes de deploy)
4. **Empezar**: Desarrollo siguiendo las reglas

---

**Nota**: Este es un proyecto plantilla que sigue las mejores prácticas para desarrollo Laravel en hosting compartido. Puedes usarlo como base para cualquier aplicación.

**Última actualización**: 2025-10-16

# BKSystem - Laravel Backup Manager

Aplicación Laravel 12 preparada para hosting compartido que ejecuta respaldos de directorios y bases MySQL, sube los ZIP a Google Drive y expone endpoints por token para orquestación externa.

---

## 🧭 Flujo actual del proyecto
- Autenticación básica para panel `/admin/backups`
- Crear perfiles → ruta a respaldar, bases MySQL, exclusiones
- Ejecutar manualmente desde UI o vía endpoint `POST /api/backup/{token}`
- Cron diario (cPanel) ejecuta `backups:run-all`; otro cron limpia Google Drive
- Historial de ejecuciones y bases por perfil
- Logs en `storage/logs/backups.log`, `backup_cron.log`, `cleanup_cron.log`

---

## 🔐 Variables de entorno esenciales

```env
BACKUP_PANEL_USER=admin
BACKUP_PANEL_PASSWORD_HASH=$2y$10$...
BACKUP_ALLOWED_BASE_PATHS=/home4/puntoco2/public_html,/home4/puntoco2/apps
BACKUP_DISK=google
BACKUP_RATE_LIMIT_MINUTES=5
BACKUP_KEEP_LOCAL_MINUTES=90
BACKUP_NOTIFY_EMAIL=tu@correo.com

GOOGLE_DRIVE_CLIENT_ID=...
GOOGLE_DRIVE_CLIENT_SECRET=...
GOOGLE_DRIVE_REFRESH_TOKEN=...
GOOGLE_DRIVE_FOLDER_ID=...
```

Ver `GOOGLE_DRIVE_SETUP.md` para obtener credenciales y tokens.

---

## 🛠️ Comandos Artisan útiles

```bash
# Ejecutar todos los perfiles activos
php artisan backups:run-all

# Limpiar respaldos viejos en Google Drive
php artisan backups:cleanup-drive --disk=google --days=10 --keep=20

# Generar ZIP de deploy (deploy/hosting_update_*.zip)
php scripts/build_deploy_zip.php

# Limpiar caches (config, routes, views, cache)
php scripts/clear_cache.php
```

---

## ⏰ Cron jobs configurados en cPanel

```
0 2 * * * /usr/local/bin/php /home4/puntoco2/public_html/backupsystem/artisan backups:run-all >> /home4/puntoco2/public_html/backupsystem/storage/logs/backup_cron.log 2>&1
0 3 * * * /usr/local/bin/php /home4/puntoco2/public_html/backupsystem/artisan backups:cleanup-drive --disk=google --days=10 --keep=20 >> /home4/puntoco2/public_html/backupsystem/storage/logs/cleanup_cron.log 2>&1
```

- Perfiles pausados (`is_active = 0`) **no** se ejecutan
- Tiempo estimado: 1-3 minutos según cantidad de perfiles/bases
- Logs quedan dentro de `storage/logs/`

---

## 📌 Nivel 1 – Mejoras planificadas (pendientes)

### 1. Visualización de logs desde UI
- Pestañas para `backups.log`, `backup_cron.log`, `cleanup_cron.log`, `laravel.log`
- Botón “Actualizar” y opción de limpiar log

### 2. Gestión de exclusiones globales
- Formulario para editar `default_exclude_patterns` (por defecto: vendor, node_modules, .git)
- Mostrar exclusiones vigentes en la vista de perfil

### 3. Métricas por perfil
- Mostrar: número de bases, tamaño estimado, tiempo promedio, último respaldo, tasa éxito/fallo
- Advertencia si el perfil supera cierto tamaño/tiempo (riesgo de timeout)

### 4. Delay configurable entre perfiles
- Agregar columna `delay_seconds` y aplicarla en `backups:run-all`
- Permite escalonar respaldos sin múltiples crons

Estas mejoras se documentan en `docs/todo.md` para futura implementación.

---

## 📁 Estructura relevante
- `app/Services/BackupService.php`: Lógica de respaldo (archivos + mysqldump + ZIP)
- `app/Console/Commands/BackupRunAllCommand.php`: Ejecuta todos los perfiles activos
- `config/backup.php`: Ajustes generales, rutas permitidas, mysqldump, exclusiones globales
- `storage/logs/backups.log`: Log principal de respaldos
- `routes/api.php`: Endpoint `POST /api/backup/{token}`

---

® 2025 – Proyecto privado BKSystem
