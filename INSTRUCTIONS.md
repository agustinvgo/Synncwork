# Instrucciones de Integración y Correcciones del Proyecto SyncWork

He realizado las correcciones y mejoras que solicitaste. Sigue estos pasos para que todo funcione:

## 1. Mover el Proyecto

1.  Asegúrate de que la carpeta `syncwork_project` esté en tu directorio `htdocs` de XAMPP. La ruta debería ser `C:\xampp\htdocs\syncwork_project`.

## 2. Configuración de la Base de Datos

1.  **MUY IMPORTANTE:** Ejecuta las siguientes consultas SQL en tu base de datos `syncwork_db` para actualizar la tabla `usuarios` y crear la tabla `notificaciones`.

    ```sql
    -- Actualiza el rol de 'usuario' a 'ejecutivo'
    ALTER TABLE usuarios MODIFY rol ENUM('admin', 'ejecutivo') NOT NULL;
    UPDATE usuarios SET rol = 'ejecutivo' WHERE rol = 'usuario';

    -- Agrega las nuevas columnas para RUT, cargo y foto de perfil
    ALTER TABLE usuarios
    ADD COLUMN rut VARCHAR(20) UNIQUE,
    ADD COLUMN cargo VARCHAR(50),
    ADD COLUMN foto_perfil VARCHAR(255);

    -- Crea la tabla de notificaciones
    CREATE TABLE notificaciones (
      id INT AUTO_INCREMENT PRIMARY KEY,
      id_usuario INT NOT NULL,
      mensaje VARCHAR(255) NOT NULL,
      leido BOOLEAN NOT NULL DEFAULT FALSE,
      fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
    );
    ```

## 3. Resumen de Cambios

*   **Crear Usuario (Mejorado):** El administrador ahora puede especificar el `cargo` y `rol` (ejecutivo o admin) al crear un nuevo usuario.
*   **Modificar Perfil:** Los usuarios ahora pueden modificar su propia información de perfil (nombre, apellido, correo, teléfono y foto), y los cambios se guardarán en la base de datos.
*   **Sistema de Notificaciones:** El panel de administrador ahora mostrará notificaciones cuando un ejecutivo actualice su disponibilidad o envíe una solicitud.
*   **Visualización de `rut` y `cargo`:** La información de `rut` y `cargo` ahora se muestra en el perfil del usuario y no es editable por el ejecutivo.

## 4. Archivos Modificados

*   `pages/admin/dashboard-admin.php`: Actualizado para incluir los nuevos campos en el formulario de creación de usuario y para mostrar las notificaciones.
*   `pages/admin/dashboard-admin.js`: Actualizado para manejar los nuevos campos y para obtener y mostrar las notificaciones.
*   `pages/usuario/Ejecutivo.php`: Actualizado para permitir la edición del perfil y para mostrar los campos `rut` y `cargo`.
*   `backend/usuarios_api.php`: Actualizado para manejar los campos `cargo` y `rol` al crear usuarios.
*   `backend/profile_api.php`: Nuevo archivo para manejar la actualización de perfiles.
*   `backend/notificaciones_api.php`: Nuevo archivo para obtener las notificaciones.
*   `backend/disponibilidad_api.php` y `backend/solicitudes_api.php`: Actualizados para generar notificaciones.

Ahora tu aplicación debería funcionar como esperas.
