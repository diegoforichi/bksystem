# TODO - Nivel 1 (Interfaz)

## 1. VisualizaciÃ³n de logs
- [ ] Crear ruta/controlador /admin/logs
- [ ] Tabs para ackups.log, ackup_cron.log, cleanup_cron.log, laravel.log
- [ ] Mostrar Ãºltimas 200 lÃ­neas y botÃ³n para limpiar log
- [ ] Agregar middleware de autenticaciÃ³n existente

## 2. GestiÃ³n de exclusiones globales
- [ ] Formulario en /admin/settings/exclusions
- [ ] Guardar patrones en .env (BACKUP_GLOBAL_EXCLUDES)
- [ ] Leer en config/backup.php y combinar con patrÃ³n por perfil
- [ ] Mostrar exclusiones vigentes en la vista de perfil (show)

## 3. MÃ©tricas por perfil
- [ ] Mostrar cantidad de bases vinculadas
- [ ] Mostrar tamaÃ±o estimado del directorio (cÃ¡lculo previo)
- [ ] Mostrar tiempo promedio de ejecuciÃ³n (Ãºltimos X registros)
- [ ] Badge con porcentaje de Ã©xito (completados vs fallidos)
- [ ] Advertencia si excede tamaÃ±o/tiempo configurado

## 4. Delay configurable entre perfiles
- [ ] Agregar columna delay_seconds en ackup_configs
- [ ] Actualizar formulario (create/edit) para delay opcional (por defecto 0)
- [ ] Modificar BackupRunAllCommand para aplicar sleep()
- [ ] Documentar uso en README

---

Ãšltima actualizaciÃ³n: 2025-10-24
