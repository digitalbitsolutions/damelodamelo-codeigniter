# Operación local y migración de servidor

## Estado documentado

- Repositorio: `sttildeveloper/damelodamelo-codeigniter`.
- Rama principal: `master`.
- Cambio de garajes: commit `bcde37a`.
- No hay un flujo de despliegue versionado en el repositorio. Un `git push` no publica cambios por sí solo.
- El código de producción no se ha actualizado con el cambio de garajes todavía.

## Cambio funcional: formulario de garaje

Los campos **M de largo** y **M de ancho** ya son opcionales y aceptan valores con hasta dos decimales.

El cambio incluye:

- Formularios de alta y edición: campos numéricos con `step="0.01"`.
- Eliminación del formateador de miles que eliminaba el separador decimal.
- Conversión en el servidor de coma a punto antes de guardar.
- Migración `2026-12-16-190000_AllowDecimalGarageMeasurements`.
- Columnas `property.m_long` y `property.m_wide` como `DECIMAL(10,2)`.

## Entorno local con Docker

La configuración local se encuentra en `docker-compose.yml` y usa servicios aislados:

| Servicio | Dirección local | Finalidad |
| --- | --- | --- |
| Aplicación | `http://localhost:8082/` | Apache + PHP 8.2 |
| MySQL | `localhost:3307` | Base de datos local |

Iniciar los servicios:

```bash
docker compose up -d --wait
```

Ejecutar manualmente las migraciones:

```bash
docker compose exec -T app php spark migrate --no-interaction
```

Detener los servicios sin borrar los datos locales:

```bash
docker compose down
```

La configuración local presupone que la imagen Docker `web-app` ya existe en el equipo. No debe interpretarse como una definición de despliegue de producción.

## Base de datos local

Se localizó una copia de la base de datos de producción fuera del directorio `web`, en el directorio `assets` del proyecto. Se cargó exclusivamente en el contenedor local aislado y se ejecutó la migración de garajes después de la importación.

No se modificaron las bases de datos Docker de otros proyectos que ya estaban presentes en el equipo.

## Plan de migración de servidor

Antes de cambiar DNS o publicar la nueva instancia:

1. Preparar el nuevo servidor con PHP 8.1 o superior, MySQL/MariaDB y las extensiones `intl`, `mbstring`, `mysqli`, `json` y `curl`.
2. Crear una base de datos y un usuario exclusivos para la aplicación.
3. Generar un backup consistente de la base de datos de producción justo antes de la ventana de migración.
4. Copiar el repositorio en el nuevo servidor y crear su archivo `.env` con las credenciales del nuevo entorno. No versionar ese archivo.
5. Importar el backup en la nueva base de datos.
6. Ejecutar `php spark migrate --no-interaction` una vez importada la base.
7. Copiar los directorios de archivos subidos que use la aplicación, verificando especialmente `img/uploads`, `video/uploads` y `writable` cuando contengan datos de runtime necesarios.
8. Configurar el virtual host para servir la raíz del proyecto: este repositorio usa `index.php` en la raíz y su `.htaccess` contiene las reglas de reescritura. La carpeta `public` no contiene un front controller en esta versión.
9. Configurar HTTPS, `app.baseURL` y permisos de escritura para `writable` y los directorios de subida.
10. Validar inicio de sesión, alta y edición de un garaje con una medida decimal, búsqueda, subida de imágenes y envío de correo.
11. Cambiar DNS o el proxy inverso al nuevo servidor y conservar el servidor anterior disponible para rollback durante la ventana acordada.

## Datos que faltan para ejecutar la migración

Para realizar el despliegue o migración real aún hace falta definir el proveedor/servidor destino y facilitar una vía de acceso autorizada: SSH, panel de hosting o una integración de despliegue. Las credenciales y secretos deben residir solo en el gestor de secretos o en el `.env` del servidor.
