# Configuración de Google Drive para Respaldos

## Variables de entorno necesarias

Agrega estas variables a tu archivo `.env` en el hosting (reemplaza con tus valores reales):

```env
# Google Drive Configuration
GOOGLE_DRIVE_CLIENT_ID=tu_client_id_aqui
GOOGLE_DRIVE_CLIENT_SECRET=tu_client_secret_aqui
GOOGLE_DRIVE_REFRESH_TOKEN=tu_refresh_token_aqui
GOOGLE_DRIVE_FOLDER_ID=1HlEBJReLXmYi7pF247cwj7DU0ZjMGIY5
```

## Cambiar el disco de respaldo

Para usar Google Drive en lugar de almacenamiento local, cambia esta variable en tu `.env`:

```env
BACKUP_DISK=google
```

Si quieres mantenerlo en local (dentro del servidor):

```env
BACKUP_DISK=local
```

## Archivos modificados que debes subir al hosting

Estos son los archivos que han sido modificados y que debes actualizar en tu servidor:

### 1. Dependencias de Composer
- `composer.json`
- `composer.lock`
- `vendor/` (toda la carpeta)

### 2. Configuración
- `config/filesystems.php`

### 3. Service Provider
- `app/Providers/GoogleDriveServiceProvider.php`
- `bootstrap/providers.php`

### 4. Archivo .env
Agrega las variables mencionadas arriba a tu archivo `.env` en el hosting.

## Pasos para subir al hosting

1. **Sube los archivos modificados:**
   - Usa FTP/SFTP para subir:
     - `composer.json`
     - `composer.lock`
     - `vendor/` (toda la carpeta - puede tardar)
     - `config/filesystems.php`
     - `app/Providers/GoogleDriveServiceProvider.php`
     - `bootstrap/providers.php`

2. **Actualiza el archivo `.env` en el hosting:**
   - Edita el archivo `.env` y agrega las variables de Google Drive
   - Si quieres usar Google Drive, cambia `BACKUP_DISK=google`

3. **Limpia el cache de configuración en el hosting:**
   - Conéctate por SSH (si está disponible) y ejecuta:
     ```bash
     php artisan config:clear
     ```
   - Si no tienes SSH, puedes crear un archivo temporal `clear-config.php` en la raíz con este contenido:
     ```php
     <?php
     require __DIR__.'/vendor/autoload.php';
     $app = require_once __DIR__.'/bootstrap/app.php';
     $app->make('Illuminate\Contracts\Console\Kernel')->call('config:clear');
     echo "Cache limpiado";
     ```
   - Visita `https://bksystem.puntocomdurazno.net/clear-config.php` y luego elimina el archivo.

## Cómo funciona

Una vez configurado:

1. Los respaldos se ejecutarán normalmente usando el endpoint POST que ya tienes.
2. En lugar de guardarse en `storage/app/private/backups/`, se subirán automáticamente a Google Drive en la carpeta que especificaste.
3. La limpieza automática (`BACKUP_KEEP_LOCAL_MINUTES`) solo aplicará a archivos locales. En Google Drive los archivos permanecerán hasta que los elimines manualmente.

## Configurar Cron Job

Para ejecutar los respaldos automáticamente cada noche (por ejemplo a las 2 AM):

1. Accede a cPanel → Cron Jobs
2. Agrega un nuevo cron job:
   - **Minuto:** 0
   - **Hora:** 2
   - **Día:** *
   - **Mes:** *
   - **Día de la semana:** *
   - **Comando:**
     ```bash
     curl -X POST https://bksystem.puntocomdurazno.net/api/backup/TU_TOKEN_AQUI
     ```

Reemplaza `TU_TOKEN_AQUI` con el token del perfil de respaldo que quieres ejecutar.

## Notas importantes

- El primer respaldo puede tardar más porque debe autenticarse con Google Drive.
- Asegúrate de que la carpeta en Google Drive exista y sea accesible con la cuenta que autorizaste.
- Si tienes problemas de permisos en Google Drive, verifica que el usuario de prueba esté correctamente configurado en Google Cloud Console.

