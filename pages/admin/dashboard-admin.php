<?php
require_once '../../backend/auth_check.php';
require_login(); // Proteger la página, solo para usuarios logueados

require_once '../../backend/db.php';
$stmt = $conn->prepare("SELECT nombre, correo, telefono, foto_perfil FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>SyncWork - Panel Administrador</title>
 <link rel="stylesheet" href="/syncwork_project/pages/admin/styledb-admin.css">
 <style>
   .avatar-small {
     width: 30px;
     height: 30px;
     border-radius: 50%;
     margin-right: 10px;
   }
 </style>
</head>
<body data-user-id="<?php echo htmlspecialchars($_SESSION['user_id']); ?>" data-role="<?php echo htmlspecialchars($_SESSION['rol']); ?>">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <img src="/syncwork_project/assets/img/logo.png" alt="SyncWork Logo" class="sidebar-logo">
    <h2>SyncWork Admin</h2>
    <div class="user" id="openProfile">
        <img src="/syncwork_project/<?php echo htmlspecialchars($userData['foto_perfil'] ?? 'assets/default-avatar.svg'); ?>" alt="Avatar" class="avatar-small">
        <?php echo htmlspecialchars($userData['nombre']); ?>
    </div>
    <!-- DEBUG: User role is '<?php echo htmlspecialchars($_SESSION['rol'] ?? 'NOT SET'); ?>' -->
    <nav class="menu">
      <?php if (isset($_SESSION['rol']) && trim(strtolower($_SESSION['rol'])) === 'admin'): ?>
      <ul>
        <li class="menu-item">
          <span class="toggle">Gestión de Usuarios</span>
          <ul class="submenu">
            <li id="btnCrearUsuario">Crear Usuario</li>
            <li id="btnModificarUsuario">Modificar Usuario</li>
          </ul>
        </li>
        <li class="menu-item">
          <span class="toggle">Horarios</span>
          <ul class="submenu">
            <li id="verHorarios">Ver Horarios</li>
            <li id="crearHorarios">Crear Horarios</li>
            <li id="modificarHorarios">Modificar Horarios</li>
          </ul>
        </li>
        <li class="menu-item">
          <span class="toggle">Centro de Alertas</span>
          <ul class="submenu">
            <li id="btnGestionSolicitudes">Gestión de Solicitudes</li>
            <li id="btnGestionFeriados">Gestión de Feriados</li>
            <li id="btnNotificaciones">Notificaciones <span id="unread-notifications-count" class="notification-count"></span></li>
            <li id="btnLegal">A.L (Términos legales)</li>
          </ul>
        </li>
      </ul>
      <?php else: // Menu para 'ejecutivo' ?>
      <ul>
        <li class="menu-item" id="btnMiHorario">
          <span>Mi Horario</span>
        </li>
        <li class="menu-item" id="btnMisSolicitudes">
          <span>Mis Solicitudes</span>
        </li>
      </ul>
      <?php endif; ?>
    </nav>
    <!-- Botón de logout funcional -->
    <a href="../../backend/logout.php" style="text-decoration: none;">
      <button class="logout">Cerrar Sesión</button>
    </a>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <?php if (isset($_SESSION['rol']) && trim(strtolower($_SESSION['rol'])) === 'admin'): ?>
      <!-- Admin Sections -->
      <section class="cards" id="dashboard">
        <div class="card" id="notifications-container">
          <h2>Notificaciones recientes</h2>
          <div id="notifications-list"></div>
        </div>
        <div class="card">
          <h2>Resumen Semanal</h2>
          <p>Consulta rápida de turnos y estado general.</p>
        </div>
      </section>

      <section class="card" id="solicitudesSection" style="display:none;">
        <h2>Gestión de Solicitudes</h2>
        <div class="table-container">
          <table id="solicitudesTable">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Tipo</th>
                <th>Fechas</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
              <!-- Rows will be inserted here by JavaScript -->
            </tbody>
          </table>
        </div>
        <div class="form-actions" style="margin-top: 20px;">
          <button class="btn" id="saveSolicitudesChanges">Guardar Cambios</button>
        </div>
      </section>

      <section class="card" id="crearUsuarioSection" style="display:none">
        <h2>Crear Usuario</h2>
        <form id="userForm" class="grid-form">
          <div><label>RUT <span style="color:red">*</span></label><input type="text" id="rut" placeholder="Ingresa sin puntos ni guión" required><span class="error-message" id="rut-error"></span></div>
          <div><label>Nombre <span style="color:red">*</span></label><input type="text" id="nombre" placeholder="Primer nombre" required><span class="error-message" id="nombre-error"></span></div>
          <div><label>Apellido <span style="color:red">*</span></label><input type="text" id="apellido" placeholder="Primer apellido" required><span class="error-message" id="apellido-error"></span></div>
          <div><label>Correo <span style="color:red">*</span></label><input type="email" id="correo" placeholder="ejemplo@dominio.cl" required><span class="error-message" id="correo-error"></span></div>
          <div><label>Teléfono</label><input type="tel" id="telefono" placeholder="912345678"><span class="error-message" id="telefono-error"></span></div>
          <div><label>Cargo</label><input type="text" id="cargo"></div>
          <div>
            <label>Rol <span style="color:red">*</span></label>
            <select id="rol" required>
              <option value="ejecutivo">Ejecutivo</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
          <div>
            <label>Tipo de Jornada</label>
            <select id="jornada_tipo">
              <option value="completa">Completa (44h)</option>
              <option value="parcial_30">Parcial (30h)</option>
              <option value="parcial_20">Parcial (20h)</option>
            </select>
          </div>
          <div>
            <label>Incluir en Horario</label>
            <input type="checkbox" id="incluir_en_horario" checked>
          </div>
          <div><label>Foto</label><input type="file" id="foto" accept="image/*"></div>
          <div class="form-actions"><button class="btn" type="submit">Guardar Usuario</button></div>
        </form>
        <hr><h3>Usuarios registrados</h3>
        <div class="search-box"><input type="text" id="searchInput" placeholder="Buscar..."></div>
        <table id="userTable">
          <thead><tr><th>Foto</th><th>RUT</th><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Acciones</th></tr></thead>
          <tbody></tbody>
        </table>
      </section>

      <section class="card" id="modificarUsuarioSection" style="display:none">
        <h2>Modificar / Eliminar Usuario</h2>
        <div class="search-box"><input type="text" id="searchEdit" placeholder="Buscar por RUT o nombre..."></div>
        <table id="editUserTable">
          <thead><tr><th>Foto</th><th>RUT</th><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Acciones</th></tr></thead>
          <tbody></tbody>
        </table>

        <form id="editForm" class="grid-form" style="display:none;margin-top:20px;">
          <div><label>RUT</label><input type="text" id="editRut" placeholder="Ingresa sin puntos ni guión" required><span class="error-message" id="edit-rut-error"></span></div>
          <div><label>Nombre</label><input type="text" id="editNombre" required><span class="error-message" id="edit-nombre-error"></span></div>
          <div><label>Apellido</label><input type="text" id="editApellido" required><span class="error-message" id="edit-apellido-error"></span></div>
          <div><label>Correo</label><input type="email" id="editCorreo" required><span class="error-message" id="edit-correo-error"></span></div>
          <div><label>Teléfono</label><input type="tel" id="editTelefono"><span class="error-message" id="edit-telefono-error"></span></div>
          <div>
            <label>Tipo de Jornada</label>
            <select id="editJornada_tipo">
              <option value="completa">Completa (44h)</option>
              <option value="parcial_30">Parcial (30h)</option>
              <option value="parcial_20">Parcial (20h)</option>
            </select>
          </div>
          <div>
            <label>Incluir en Horario</label>
            <input type="checkbox" id="editIncluir_en_horario">
          </div>
          <div><label>Foto</label><input type="file" id="editFoto" accept="image/*"></div>
          <div class="form-actions" style="gap:10px;justify-content:flex-end;">
            <button class="btn btn-danger" id="deleteUser" type="button">Eliminar Usuario</button>
            <button class="btn" type="submit">Guardar Cambios</button>
          </div>
        </form>
      </section>

      <section class="card" id="crearHorariosSection" style="display:none;">
        <h2>Generador Automático de Horarios</h2>
        <div class="generator-layout">
          <div class="generator-params">
            <h3>1. Parámetros de Generación</h3>
            <form id="scheduleParamsForm">
              <div class="param-group">
                <label>Tipo de Horario:</label>
                <select id="paramTipoHorario">
                  <option value="semanal">Semanal</option>
                  <option value="mensual">Mensual</option>
                </select>
              </div>
              <div class="param-group">
                <label>Jornada del Local:</label>
                <div class="time-inputs">
                  <input type="time" id="paramHoraApertura" value="09:00">
                  <span>a</span>
                  <input type="time" id="paramHoraCierre" value="21:00">
                </div>
              </div>
              <div class="param-group">
                <label>Dotación Mínima por Día:</label>
                <div class="daily-staffing-inputs" style="display: flex; justify-content: space-between; gap: 5px; padding: 5px; border: 1px solid #ccc; border-radius: 5px;">
                  <label style="flex: 1; text-align: center;">L <input type="number" id="paramMinPersonalLun" value="2" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">M <input type="number" id="paramMinPersonalMar" value="2" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">X <input type="number" id="paramMinPersonalMie" value="2" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">J <input type="number" id="paramMinPersonalJue" value="2" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">V <input type="number" id="paramMinPersonalVie" value="2" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">S <input type="number" id="paramMinPersonalSab" value="1" min="0" style="width: 90%;"></label>
                  <label style="flex: 1; text-align: center;">D <input type="number" id="paramMinPersonalDom" value="1" min="0" style="width: 90%;"></label>
                </div>
              </div>
              <div class="param-group">
                <label><input type="checkbox" id="paramIncluirFinesDeSemana" checked> Incluir fines de semana</label>
              </div>
              <button type="button" class="btn" id="btnGenerarPrototipo">Mostrar Prototipo de Horario</button>
            </form>
          </div>
          <div class="generator-users">
            <h3>2. Usuarios a Incluir</h3>
            <div id="scheduleUserList" class="user-list-container"></div>
          </div>
        </div>
        <div id="scheduleResultContainer" class="result-container" style="display:none;">
          <h3>Horario Propuesto</h3>
          <div id="scheduleResultTable"></div>
          <div class="form-actions" style="margin-top: 20px; justify-content: flex-end; gap: 10px;">
            <button class="btn btn-primary" id="btnGuardarHorarioOficial" style="display:none;">Guardar Horario Oficial</button>
            <button class="btn" id="btnExportarHorarioExcel" style="display:none;">Exportar a Excel</button>
          </div>
        </div>
      </section>

      <section class="card" id="modificarHorariosSection" style="display:none;">
        <h2>Modificar Horarios</h2>
        <p>Selecciona un horario oficial para ver sus detalles y modificarlo.</p>
        <div id="listaHorariosOficialesContainer" class="table-container"></div>
        <div id="editorHorarioContainer" style="display:none; margin-top: 20px;"></div>
      </section>

      <section class="card" id="legalSection" style="display:none;">
        <div class="legal-header">
          <h2>Información Legal sobre Horarios Laborales en Chile</h2>
          <p>Un resumen de los puntos clave del Código del Trabajo para empleadores y trabajadores.</p>
        </div>
        <div class="legal-grid">
          <div class="legal-card">
            <div class="legal-icon">⏱️</div>
            <h3>Jornada Laboral Ordinaria</h3>
            <p>La jornada laboral en Chile está en un proceso de cambio gradual. Actualmente, el límite es de <strong>44 horas semanales</strong>, pero se reducirá a 42 horas en 2026 y a 40 horas en 2028.</p>
            <ul>
              <li><strong>Distribución:</strong> Mínimo 5 y máximo 6 días a la semana, con un tope de 10 horas diarias.</li>
              <li><strong>Colación:</strong> Derecho a un mínimo de 30 minutos de descanso para colación, no imputable a la jornada.</li>
            </ul>
          </div>
          <div class="legal-card">
            <div class="legal-icon">📅</div>
            <h3>Descanso Dominical y Festivos</h3>
            <p>Por regla general, los domingos y festivos son de descanso. El descanso semanal debe empezar a más tardar a las 21:00 del día anterior al domingo o festivo y terminar a las 06:00 del día siguiente.</p>
            <ul>
              <li><strong>Comercio:</strong> Trabajadores del comercio tienen derecho a 7 domingos de descanso adicionales al año y no pueden trabajar más de dos domingos seguidos.</li>
            </ul>
          </div>
          <div class="legal-card">
            <div class="legal-icon">➕</div>
            <h3>Horas Extraordinarias</h3>
            <p>Son las horas que exceden la jornada máxima legal. Deben pactarse por escrito y no pueden ser más de 2 horas diarias.</p>
            <ul>
              <li><strong>Remuneración:</strong> Se pagan con un recargo mínimo del 50% sobre el sueldo convenido.</li>
              <li><strong>Compensación:</strong> Se puede acordar por escrito compensar las horas extras por días adicionales de feriado.</li>
            </ul>
          </div>
          <div class="legal-card">
            <div class="legal-icon">🕒</div>
            <h3>Jornadas Parciales (Part-Time)</h3>
            <p>Se considera jornada parcial aquella que <strong>no excede las 30 horas semanales</strong>. Esto incluye contratos de 30, 20, 18, 16 horas, etc.</p>
            <ul>
              <li><strong>Derechos:</strong> Gozan de los mismos derechos que los trabajadores a tiempo completo, aplicados de forma proporcional.</li>
              <li><strong>Jornada Diaria:</strong> Debe ser continua y no puede exceder las 10 horas.</li>
              <li><strong>Horas Extras:</strong> Se pueden pactar, pagándose con un recargo del 50%.</li>
            </ul>
          </div>
        </div>
        <p class="legal-disclaimer"><em>Nota: Esta información es un resumen y no reemplaza la consulta a la legislación vigente en el Código del Trabajo de Chile o la asesoría legal profesional.</em></p>
      </section>

      <section class="card" id="feriadosSection" style="display:none;">
        <h2>Gestión de Feriados</h2>
        <p>Añade o elimina los días feriados que el sistema debe considerar como no laborables al generar horarios.</p>
        <div class="feriados-layout" style="display: grid; grid-template-columns: 1fr; gap: 30px; margin-top: 20px;">
          <div class="feriados-form">
            <h3>Añadir Nuevo Feriado</h3>
            <form id="feriadoForm" style="display: flex; gap: 15px; align-items: flex-end;">
              <div style="flex-grow: 1;">
                <label for="feriadoFecha">Fecha</label>
                <input type="date" id="feriadoFecha" required style="width: 100%;">
              </div>
              <div style="flex-grow: 2;">
                <label for="feriadoDescripcion">Descripción</label>
                <input type="text" id="feriadoDescripcion" placeholder="Ej: Navidad" required style="width: 100%;">
              </div>
              <button type="submit" class="btn">Guardar Feriado</button>
            </form>
          </div>
          <div class="feriados-list">
            <h3>Feriados Registrados</h3>
            <div class="table-container" style="max-height: 400px; overflow-y: auto;">
              <table id="feriadosTable">
                <thead>
                  <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Los feriados se insertarán aquí vía JS -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
    <?php else: // Ejecutivo Sections ?>
      <section class="card" id="miHorarioSection">
        <h2>Mi Horario</h2>
        <div id="vistaHorarioUsuario" class="table-container">
          <p>Cargando tu horario...</p>
        </div>
      </section>
      <section class="card" id="misSolicitudesSection" style="display:none;">
        <h2>Mis Solicitudes de Ausencia</h2>
        <!-- Form and table for user's own requests will go here -->
      </section>
    <?php endif; ?>
  </main>

  <div class="drawer" id="drawerPerfil">
    <div class="panel">
      <h2>Perfil</h2>
      <div style="display:flex;flex-direction:column;align-items:center;margin-bottom:16px">
        <div class="avatar-lg" id="avatarAdmin" style="background-image: url('/syncwork_project/<?php echo htmlspecialchars($userData['foto_perfil'] ?? 'assets/default-avatar.svg'); ?>')"></div>
        <label class="btn" for="photoInput">Cambiar foto</label>
        <input type="file" id="photoInput" accept="image/*" style="display:none">
      </div>
      <div><label>Correo</label><input id="email" type="email" value="<?php echo htmlspecialchars($userData['correo']); ?>"></div>
      <div><label>Teléfono</label><input id="phone" type="tel" value="<?php echo htmlspecialchars($userData['telefono']); ?>"></div>
      <div style="text-align:right;margin-top:12px;display:flex;justify-content:flex-end;gap:10px;">
        <button class="btn btn-primary" id="saveProfileChanges">Guardar Cambios</button>
        <button class="btn" id="closePerfil">Cerrar</button>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"></div>
  <script src="/syncwork_project/pages/admin/dashboard-admin.js"></script>
</body>
</html>