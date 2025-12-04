<?php
require_once '../../backend/auth_check.php';
require_role('ejecutivo'); // Proteger la página, solo para ejecutivos

require_once '../../backend/db.php';
$stmt = $conn->prepare("SELECT rut, nombre, apellido, correo, telefono, cargo FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Ejecutivo – SyncWork</title>
  <style>
    :root {
      --primary: #0F3D5E;
      --primary-600: #0b2f49;
      --accent: #D88E3D;
      --accent-600: #C55A2B;
      --bg: #F7F9FC;
      --surface: #fff;
      --text: #0F172A;
      --muted: #64748B;
      --border: #E5E7EB;
      --radius: 16px;
      --shadow: 0 10px 30px rgba(2, 6, 23, .08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui, -apple-system, Segoe UI, Roboto, Inter, "Helvetica Neue", Arial, "Noto Sans", sans-serif}

    /* Layout */
    .shell{display:grid;grid-template-columns:auto 1fr;grid-template-rows:64px 1fr;height:100%}
    .topbar{
      grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;
      padding:0 16px;background:var(--surface);border-bottom:1px solid var(--border);box-shadow:var(--shadow)
    }
    .brand{font-weight:800;color:var(--primary)}
    .user-chip{display:flex;align-items:center;gap:10px;cursor:pointer}
    .avatar{width:36px;height:36px;border-radius:50%;background-size: cover; background-position: center;}

    /* Sidebar */
    .sidebar{
      grid-row:2/-1;background:var(--primary);border-right:1px solid var(--border);
      display:flex;flex-direction:column;align-items:flex-start;padding:8px;width:60px;transition:width .3s;overflow:hidden
    }
    .sidebar.expanded{width:220px}
    .icon-btn{
      width:100%;display:flex;align-items:center;gap:10px;padding:10px 12px;
      border:none;background:none;border-radius:10px;cursor:pointer;font-size:18px;
      color:#fff; /* Changed to white for contrast */
      font-weight:600;transition:background .2s,color .2s
    }
    .icon-btn span{display:none}
    .sidebar.expanded .icon-btn span{display:inline}
    .icon-btn:hover{background:var(--primary-600);color:#fff}
    .spacer{flex:1}

    /* Content & cards */
    .content{padding:20px;overflow:auto}
    .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);margin-bottom:20px}
    .card .inner{padding:16px}
    h2{margin:0 0 10px}

    /* Buttons */
    .btn{padding:8px 14px;border-radius:10px;border:none;cursor:pointer;font-weight:700}
    .btn--primary{background:var(--primary);color:#fff}
    .btn--primary:hover{background:var(--primary-600)}
    .btn--ghost{background:transparent;border:1px solid var(--border);color:var(--text)}
    .btn--ghost:hover{background:#eef2f7}

    /* FAB */
    .fab{
      position:fixed;bottom:20px;right:20px;z-index:90;
      background:var(--primary);color:#fff;border:none;border-radius:50px;
      padding:14px 18px;font-size:16px;font-weight:700;cursor:pointer;box-shadow:var(--shadow)
    }
    .fab:hover{background:var(--primary-600)}

    /* Schedule */
    .schedule{width:100%;border-collapse:collapse;margin-top:12px; user-select:none; touch-action:none;}
    .schedule th,.schedule td{border:1px solid var(--border);text-align:center}
    .schedule th{background:var(--bg)}
    .schedule .time{background:var(--bg);text-align:right;padding:4px 8px;font-size:14px;color:var(--muted);white-space:nowrap}
    .cell{height:36px;cursor:pointer}
    .cell.available{background:var(--primary);color:#fff}
    .summary{margin-top:10px;font-size:14px;color:var(--muted)}

    /* Toast */
    .toast{position:fixed;bottom:16px;right:16px;background:var(--primary);color:#fff;padding:10px 14px;border-radius:10px;display:none;z-index:100}
    .toast.show{display:block}

    /* Drawer perfil & Modals */
    .drawer,.modal{position:fixed;inset:0;background:rgba(0,0,0,.45);display:none;place-items:center;z-index:95}
    .drawer.open,.modal.open{display:grid}
    .panel,.box{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);width:min(520px,94vw);padding:20px}
    .field{margin-bottom:12px;display:flex;flex-direction:column}
    .field input,.field textarea{padding:10px;border:1px solid var(--border);border-radius:10px}
    .field input[disabled]{background:#f1f5f9}
    .avatar-lg{width:84px;height:84px;border-radius:50%;background-size: cover; background-position: center;margin-bottom:10px}
    .fields-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .fields-grid .field { margin-bottom: 0; }
    .requests-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .requests-table th, .requests-table td { border: 1px solid var(--border); padding: 8px 12px; text-align: left; }
    .requests-table th { background: var(--bg); }
    .status { padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 12px; text-transform: capitalize; }
    .status-pendiente { background: #eab308; color: #fff; }
    .status-aprobada { background: #22c55e; color: #fff; }
    .status-rechazada { background: #ef4444; color: #fff; }
    .notification-item { padding: 8px; border-bottom: 1px solid var(--border); }
    .notification-item:last-child { border-bottom: none; }
    .notification-item .time { font-size: 12px; color: var(--muted); }
    .topbar-logo {
      height: 40px; /* Adjust as needed */
      object-fit: contain;
      margin-right: 10px;
    }
    .error-message {
      color: red;
      font-size: 0.8em;
      margin-top: 5px;
      display: block; /* Ensure it takes its own line */
    }
    .notification-count {
      background-color: var(--accent);
      color: white;
      border-radius: 50%;
      padding: 2px 6px;
      font-size: 0.7em;
      margin-left: 5px;
      vertical-align: super;
    }
    .notification-count.has-unread {
      background-color: #ff4d4d; /* Red for unread */
    }
    .notification-item {
      padding: 10px;
      border-bottom: 1px solid var(--border);
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .notification-item:last-child {
      border-bottom: none;
    }
    .notification-item:hover {
      background-color: #f0f0f0; /* Light hover effect */
    }
    .notification-item.unread {
      background-color: #e6f7ff; /* Light blue for unread */
      font-weight: bold;
    }
    .notification-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 5px;
    }
    .notification-time {
      font-size: 0.8em;
      color: var(--muted);
    }
    .notification-body {
      font-size: 0.9em;
      color: var(--text);
    }

    /* --- Schedule Table Enhancements --- */
    .table-container {
      max-height: 70vh;
      overflow: auto;
      border: 1px solid var(--border);
      border-radius: var(--radius);
    }
    .schedule-table {
      width: 100%;
      border-collapse: collapse;
    }
    .schedule-table th, .schedule-table td {
      border: 1px solid var(--border);
      padding: 10px;
      text-align: center;
      white-space: nowrap;
    }
    .schedule-table th {
      background: var(--primary);
      color: #fff;
      position: -webkit-sticky;
      position: sticky;
      top: 0;
      z-index: 2;
    }
    .schedule-table .user-name {
      position: -webkit-sticky;
      position: sticky;
      left: 0;
      background-color: var(--surface);
      z-index: 3;
      border-right: 2px solid var(--border);
      text-align: left;
    }
    .schedule-table thead th:first-child {
      left: 0;
      z-index: 4;
    }
    .week-separator {
      border-left: 3px solid var(--primary-600);
    }
    .current-user-row {
      background-color: #e6f7ff; /* A light blue to highlight the current user */
    }
    .current-user-row .user-name {
        background-color: #e6f7ff; /* Ensure sticky column has same highlight */
    }

    /* --- User Filter for Executive View --- */
    .user-filter-container {
      margin-bottom: 15px;
      padding: 10px;
      background-color: var(--bg);
      border-radius: var(--radius);
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      align-items: center;
    }
    .user-filter-container label {
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .user-filter-container input[type="checkbox"] {
      height: 1em;
      width: 1em;
    }

    .executive-info-message {
        background-color: #fff3cd; /* Light yellow background */
        color: #856404; /* Dark yellow text */
        border: 1px solid #ffeeba;
        border-radius: 5px;
        padding: 10px 15px;
        margin-bottom: 15px;
        font-weight: bold;
        text-align: center;
    }

  </style>
</head>
<body>
  <div class="shell">
    <!-- TOPBAR -->
    <div class="topbar">
      <div class="brand">
        <img src="/syncwork_project/assets/img/logo.png" alt="SyncWork Logo" class="topbar-logo">
        SyncWork
      </div>
      <div class="user-chip" id="openProfile">
        <div class="avatar" id="avatarSmall" style="background-image: url('/syncwork_project/<?php echo htmlspecialchars($userData['foto_perfil'] ?? 'assets/default-avatar.svg'); ?>')"></div>
        <span><?php echo htmlspecialchars($userData['nombre']); ?></span>
      </div>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
      <button class="icon-btn" id="toggle">☰ <span>Menú</span></button>
      <div id="menu" style="display:none;flex-direction:column;gap:8px;width:100%">
        <button class="icon-btn" id="btnHome">⌂ <span>Inicio</span></button>
        <button class="icon-btn" id="btnProfile">⚙️ <span>Perfil</span></button>
        <button class="icon-btn" id="btnDisponibilidad">📅 <span>Disponibilidad</span></button>
        <button class="icon-btn" id="btnMiHorario">📊 <span>Mi Horario</span></button>
        <button class="icon-btn" id="btnSolicitud">✉️ <span>Mis Solicitudes</span></button>
        <button class="icon-btn" id="btnNotificaciones">🔔 <span>Notificaciones <span id="unread-notifications-count" class="notification-count"></span></span></button>
        <button class="icon-btn">❔ <span>Ayuda</span></button>
        <div class="spacer"></div>
        <!-- Botón de logout funcional -->
        <a href="../../backend/logout.php" style="text-decoration: none; width: 100%;">
          <button class="icon-btn">⏏️ <span>Salir</span></button>
        </a>
      </div>
    </aside>

    <!-- CONTENT -->
    <main class="content">
      <!-- Publicaciones (Inicio) -->
      <section class="card" id="publicaciones">
        <div class="inner">
          <h2>Publicaciones</h2>
          <!-- Fijada -->
          <div class="card" style="background:var(--bg);border:1px solid var(--border);margin-bottom:16px">
            <div class="inner" style="display:flex;align-items:center;gap:12px">
              <img src="/syncwork_project/assets/img/logo.png" alt="Logo empresa" style="width:50px;height:50px;border-radius:8px">
              <div>
                <strong>Comunicado de la empresa</strong>
                <p style="margin:4px 0;color:var(--muted)">Recordamos que el próximo lunes será feriado. 🎉</p>
              </div>
            </div>
          </div>
          <div id="postList"><p style="color:var(--muted)">No hay publicaciones aún.</p></div>
        </div>
      </section>

      <!-- Disponibilidad -->
      <section class="card" id="disponibilidad" style="display:none">
        <div class="inner">
          <h2>Disponibilidad semanal</h2>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button class="btn btn--ghost" id="clear">Limpiar</button>
            <button class="btn btn--primary" id="save">Guardar</button>
          </div>

          <table class="schedule" id="schedule" aria-label="Calendario semanal">
            <thead>
              <tr>
                <th class="time">Hora</th>
                <th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th><th>Dom</th>
              </tr>
            </thead>
            <tbody id="tbody"></tbody>
          </table>
          <div class="summary" id="summary">Aún no registras disponibilidad.</div>
        </div>
      </section>

      <!-- Mi Horario -->
      <section class="card" id="miHorarioSection" style="display:none;">
        <div class="inner">
          <h2>Mi Horario</h2>
          <div id="vistaHorarioUsuario">
            <p>Cargando tu horario...</p>
          </div>
        </div>
      </section>

      <!-- Mis Solicitudes -->
      <section class="card" id="misSolicitudesSection" style="display:none">
        <div class="inner">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px;">
            <h2>Mis Solicitudes</h2>
            <button class="btn btn--primary" id="btnCrearNuevaSolicitud">✚ Crear Solicitud</button>
          </div>
          <table class="requests-table" id="misSolicitudesTable">
            <thead>
              <tr>
                <th>Tipo</th>
                <th>Fechas</th>
                <th>Estado</th>
                <th>Fecha Creación</th>
              </tr>
            </thead>
            <tbody><!-- JS will populate this --></tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <!-- DRAWER PERFIL -->
  <div class="drawer" id="drawer">
    <form class="panel" id="profileForm">
      <h2>Perfil del usuario</h2>
      <div style="display:flex;flex-direction:column;align-items:center;margin-bottom:16px">
        <div class="avatar-lg" id="avatarBig" style="background-image: url('/syncwork_project/<?php echo htmlspecialchars($userData['foto_perfil'] ?? 'assets/default-avatar.svg'); ?>')"></div>
        <label class="btn btn--ghost" for="photoInput">Cambiar foto</label>
        <input type="file" id="photoInput" accept="image/*" style="display:none">
      </div>
      <!-- Campos de perfil con nombre dinámico -->
      <div class="fields-grid">
        <div class="field"><label>Nombre</label><input id="nombre" value="<?php echo htmlspecialchars($userData['nombre']); ?>" required><span class="error-message" id="nombre-error"></span></div>
        <div class="field"><label>Apellido</label><input id="apellido" value="<?php echo htmlspecialchars($userData['apellido']); ?>" required><span class="error-message" id="apellido-error"></span></div>
        <div class="field"><label>RUT</label><input value="<?php echo htmlspecialchars($userData['rut']); ?>" disabled></div>
        <div class="field"><label>Cargo</label><input value="<?php echo htmlspecialchars($userData['cargo']); ?>" disabled></div>
        <div class="field" style="grid-column: 1 / -1;"><label>Correo</label><input id="email" type="email" value="<?php echo htmlspecialchars($userData['correo']); ?>" required><span class="error-message" id="email-error"></span></div>
        <div class="field" style="grid-column: 1 / -1;"><label>Teléfono</label><input id="phone" type="tel" value="<?php echo htmlspecialchars($userData['telefono']); ?>"><span class="error-message" id="phone-error"></span></div>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button type="submit" class="btn btn--primary" id="saveProfile">Guardar cambios</button>
        <button type="button" class="btn btn--ghost" id="closeDrawer">Cerrar</button>
      </div>
    </form>
  </div>

  <!-- MODAL PUBLICACIÓN -->
  <div class="modal" id="modalPublicacion">
    <div class="box">
      <h2>Nueva publicación</h2>
      <div class="field"><label>Comentario</label><textarea id="postInput" placeholder="Escribe una publicación..."></textarea></div>
      <div class="field"><label>Foto (opcional)</label><input type="file" id="postImage" accept="image/*"></div>
      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button class="btn btn--primary" id="addPost">Publicar</button>
        <button class="btn btn--ghost" id="closePublicacion">Cerrar</button>
      </div>
    </div>
  </div>

  <!-- MODAL SOLICITUD -->
  <div class="modal" id="modalSolicitud">
    <div class="box">
      <h2>Nueva solicitud</h2>
      <div class="field">
        <label>Tipo de solicitud</label>
        <select id="requestType" required>
          <option value="" disabled selected>Selecciona un tipo</option>
          <option value="vacaciones">Vacaciones</option>
          <option value="permiso">Permiso</option>
          <option value="licencia">Licencia</option>
        </select>
      </div>
      <div class="field"><label>Fecha inicio</label><input id="fStart" type="date" required></div>
      <div class="field"><label>Fecha fin</label><input id="fEnd" type="date" required></div>
      <div class="field"><label>Motivo</label><textarea id="reason" required></textarea></div>
      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button class="btn btn--primary" id="enviarSolicitud">Enviar</button>
        <button class="btn btn--ghost" id="closeSolicitud">Cerrar</button>
      </div>
    </div>
  </div>

  <!-- DRAWER NOTIFICACIONES -->
  <div class="drawer" id="drawerNotificaciones">
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Notificaciones</h2>
        <button type="button" class="btn btn--ghost" id="closeNotificaciones">Cerrar</button>
      </div>
      <div id="notificacionesList" style="margin-top: 16px;"></div>
    </div>
  </div>

  <!-- FAB -->
  <button class="fab" id="openPublicacion">✚ Publicar</button>

  <!-- TOAST -->
  <div class="toast" id="toast">Guardado correctamente ✅</div>

  <script>
    // Inyectar el nombre del usuario de la sesión de PHP a JavaScript
    const currentUserName = "<?php echo htmlspecialchars(get_user_name()); ?>";
    const SOLICITUDES_API_URL = '../../backend/solicitudes_api.php';
    const NOTIFICACIONES_API_URL = '../../backend/notificaciones_api.php';

    const $=s=>document.querySelector(s);const $$=s=>[...document.querySelectorAll(s)];
    const showToast=(m)=>{const t=$('#toast');t.textContent=m;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2000)};
    const show=id=>{['#publicaciones','#disponibilidad', '#misSolicitudesSection', '#miHorarioSection'].forEach(s=>$(s).style.display='none');$(id).style.display='block';$('#openPublicacion').style.display=(id==='#publicaciones')?'block':'none';};

    // Helper to display/clear error messages
    function displayError(elementId, message) {
      const errorSpan = $(`#${elementId}-error`);
      if (errorSpan) {
        errorSpan.textContent = message;
      }
    }

    function clearErrors(formId) {
      $$(`#${formId} .error-message`).forEach(span => span.textContent = '');
    }

    // Validation functions
    function isValidEmail(email) {
      if (!email) return 'El correo es obligatorio.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return 'Formato de correo inválido.';
      return '';
    }

    function isValidPhone(phone) {
      if (!phone) return ''; // Phone is optional
      phone = phone.replace(/\D/g, ''); // Remove non-digits
      if (!/^\d{7,15}$/.test(phone)) return 'El teléfono debe contener entre 7 y 15 dígitos numéricos.';
      return '';
    }

    function isRequired(value, fieldName) {
      if (!value || value.trim() === '') return `El ${fieldName} es obligatorio.`;
      return '';
    }

    async function renderMiHorarioSection() {
      show('#miHorarioSection');
      const container = $('#vistaHorarioUsuario');
      if (!container) return;

      container.innerHTML = '<p>Cargando tu horario...</p>';

      try {
        const response = await fetch('../../backend/horario_usuario_api.php');
        const result = await response.json();

        if (!result.success) {
          throw new Error(result.message);
        }
        
        if (result.data === null) {
            container.innerHTML = `<p style="color:var(--muted)">${result.message || 'No tienes un horario oficial publicado.'}</p>`;
            return;
        }


        const { users, dates, schedule } = result.data;
        const currentUserId = "<?php echo htmlspecialchars($_SESSION['user_id']); ?>";
        const executiveMessage = result.executive_message;

        let messageHTML = '';
        if (executiveMessage) {
            messageHTML = `<div class="executive-info-message">${executiveMessage}</div>`;
        }


        // 1. Build Filter UI
        let filterHTML = '<div class="user-filter-container"><strong>Mostrar a:</strong>';
        for (const userId in users) {
            const isCurrentUser = String(userId) === currentUserId;
            filterHTML += `
                <label>
                    <input type="checkbox" class="user-filter-cb" value="${userId}" ${isCurrentUser ? 'checked disabled' : 'checked'}>
                    ${users[userId]}
                </label>
            `;
        }
        filterHTML += '</div>';

        // 2. Sort users to show current user first
        const userEntries = Object.entries(users);
        userEntries.sort(([idA], [idB]) => {
            if (idA === currentUserId) return -1;
            if (idB === currentUserId) return 1;
            return users[idA].localeCompare(users[idB]);
        });

        // 3. Build Table HTML
        let tableHTML = `
          <div class="table-container">
            <table class="schedule-table">
              <thead>
                <tr>
                  <th>Ejecutivo</th>
          `;
        dates.forEach(dateStr => {
          const date = new Date(dateStr + 'T00:00:00');
          const isMonday = date.getDay() === 1;
          const separatorClass = isMonday ? ' class="week-separator"' : '';
          tableHTML += `<th${separatorClass}>${date.toLocaleDateString('es-CL', { weekday: 'short', day: 'numeric' })}</th>`;
        });
        tableHTML += `
                </tr>
              </thead>
              <tbody>
          `;

        for (const [userId, userName] of userEntries) {
          const isCurrentUser = String(userId) === String(currentUserId);
          tableHTML += `<tr class="${isCurrentUser ? 'current-user-row' : ''}" data-user-id="${userId}">`;
          tableHTML += `<td class="user-name">${userName}</td>`;
          dates.forEach(dateStr => {
            const date = new Date(dateStr + 'T00:00:00');
            const isMonday = date.getDay() === 1;
            const separatorClass = isMonday ? ' class="week-separator"' : '';
            const shift = schedule[userId]?.[dateStr] || 'Libre';
            tableHTML += `<td${separatorClass}>${shift}</td>`;
          });
          tableHTML += `</tr>`;
        }

        tableHTML += `</tbody></table></div>`;
        
        container.innerHTML = messageHTML + filterHTML + tableHTML;

        // 4. Add event listener for filtering
        $$('.user-filter-cb').forEach(cb => {
            cb.addEventListener('change', () => {
                const selectedUserIds = $$('.user-filter-cb:checked').map(c => c.value);
                $$('.schedule-table tbody tr').forEach(tr => {
                    if (selectedUserIds.includes(tr.dataset.userId)) {
                        tr.style.display = '';
                    } else {
                        tr.style.display = 'none';
                    }
                });
            });
        });

      } catch (err) {
        console.error(err);
        container.innerHTML = `<p style="color:var(--error-color);">${err.message}</p>`;
        showToast(err.message);
      }
    }

    /* Sidebar */
    const sidebar=$('#sidebar'), menu=$('#menu');
    $('#toggle').onclick=()=>{sidebar.classList.toggle('expanded');menu.style.display=menu.style.display==='none'?'flex':'none';};
    $('#btnHome').onclick=()=>show('#publicaciones');
    $('#btnMiHorario').onclick=()=>renderMiHorarioSection();
    $('#btnDisponibilidad').onclick=()=>show('#disponibilidad');
    $('#btnSolicitud').onclick=()=>{show('#misSolicitudesSection');renderMisSolicitudes();};

    /* Perfil */
    const drawer=$('#drawer'), avatarSmall=$('#avatarSmall'), avatarBig=$('#avatarBig');
    $('#openProfile').onclick=()=>drawer.classList.add('open');
    $('#btnProfile').onclick=()=>drawer.classList.add('open');
    $('#closeDrawer').onclick=()=>drawer.classList.remove('open');
    
    $('#profileForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors('profileForm'); // Clear previous errors

        const nombre = $('#nombre').value.trim();
        const apellido = $('#apellido').value.trim();
        const correo = $('#email').value.trim();
        const telefono = $('#phone').value.trim();
        const file = $('#photoInput').files[0];

        let hasError = false;

        // Validate fields
        let error = isRequired(nombre, 'nombre');
        if (error) { displayError('nombre', error); hasError = true; }

        error = isRequired(apellido, 'apellido');
        if (error) { displayError('apellido', error); hasError = true; }

        error = isRequired(correo, 'correo');
        if (error) { displayError('email', error); hasError = true; }
        error = isValidEmail(correo);
        if (error) { displayError('email', error); hasError = true; }

        error = isValidPhone(telefono);
        if (error) { displayError('phone', error); hasError = true; }

        if (hasError) {
            showToast('Por favor, corrige los errores en el formulario.');
            return;
        }

        const toBase64 = file => new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = () => resolve(reader.result);
            reader.onerror = error => reject(error);
        });

        let foto_b64 = null;
        if (file) {
            foto_b64 = await toBase64(file);
        }

        try {
            const response = await fetch('../../backend/profile_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nombre, apellido, correo, telefono, foto: foto_b64 })
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message);
                drawer.classList.remove('open');
                location.reload();
            } else {
                showToast(result.message || 'Error al actualizar el perfil.');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error de conexión al actualizar el perfil.');
        }
    });

    $('#photoInput').onchange=e=>{const f=e.target.files[0];if(!f)return;const url=URL.createObjectURL(f);avatarBig.style.backgroundImage=`url('${url}')`;avatarSmall.style.backgroundImage=`url('${url}')`;};

    /* Publicaciones (home) */
    const POSTS_KEY='syncwork_posts';const postList=$('#postList');
    const loadPosts=()=>{try{return JSON.parse(localStorage.getItem(POSTS_KEY)||'[]')}catch{return[]}};
    const savePosts=a=>localStorage.setItem(POSTS_KEY,JSON.stringify(a));
    const renderPosts=()=>{const posts=loadPosts();postList.innerHTML=posts.length?'':'';posts.slice().reverse().forEach(p=>{const card=document.createElement('div');card.className='card';card.innerHTML=`<div class="inner"><strong>👤 ${p.author||'Ejecutivo'}</strong>${p.text?`<p>${p.text}</p>`:''}${p.img?`<img src="${p.img}" style="max-width:100%;border-radius:8px;margin-top:8px">`:''}<span style="font-size:12px;color:var(--muted)">${p.time}</span></div>`;postList.appendChild(card)});if(!posts.length)postList.innerHTML='<p style="color:var(--muted)">No hay publicaciones aún.</p>';};
    renderPosts();show('#publicaciones');

    // FAB publicaciones
    $('#openPublicacion').onclick=()=>$('#modalPublicacion').classList.add('open');
    $('#closePublicacion').onclick=()=>$('#modalPublicacion').classList.remove('open');
    $('#addPost').onclick=()=>{const text=$('#postInput').value.trim();const file=$('#postImage').files[0];if(!text&&!file){showToast('Escribe algo o agrega una foto');return;}
      const add=(img)=>{const posts=loadPosts();posts.push({text,img,time:new Date().toLocaleString(),author:currentUserName});savePosts(posts);renderPosts();$('#modalPublicacion').classList.remove('open');$('#postInput').value='';$('#postImage').value='';showToast('Publicación creada');};
      if(file){const r=new FileReader();r.onload=e=>add(e.target.result);r.readAsDataURL(file);}else add('');
    };

    /* Solicitudes */
    const modalSol=$('#modalSolicitud');
    $('#btnCrearNuevaSolicitud').onclick=()=>modalSol.classList.add('open');
    $('#closeSolicitud').onclick=()=>modalSol.classList.remove('open');
    $('#enviarSolicitud').onclick = async () => {
      const request_type = $('#requestType').value;
      const start_date = $('#fStart').value;
      const end_date = $('#fEnd').value;
      const reason = $('#reason').value.trim();

      if (!request_type || !start_date || !end_date || !reason) {
          showToast('Completa todos los campos');
          return;
      }

      try {
          const response = await fetch(SOLICITUDES_API_URL, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ request_type, start_date, end_date, reason })
          });
          const result = await response.json();
          if (result.success) {
              showToast(result.message);
              modalSol.classList.remove('open');
              renderMisSolicitudes(); // Refresh the list
          } else {
              showToast(result.message || 'Error al enviar la solicitud.');
          }
      } catch (error) {
          console.error('Error:', error);
          showToast('Error de conexión al enviar la solicitud.');
      }
    };

    async function apiGetMisSolicitudes() {
      const res = await fetch(SOLICITUDES_API_URL, { cache: 'no-store' });
      if (!res.ok) throw new Error('Error al cargar solicitudes');
      return await res.json();
    }

    async function renderMisSolicitudes() {
      try {
        const solicitudes = await apiGetMisSolicitudes();
        const tbody = $('#misSolicitudesTable tbody');
        if (!tbody) return;
        tbody.innerHTML = '';
        if (solicitudes.length === 0) {
          tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:var(--muted)">No tienes solicitudes.</td></tr>';
          return;
        }
        solicitudes.forEach(s => {
          const tr = document.createElement('tr');
          const estado = s.estado || 'Pendiente';
          tr.innerHTML = `
            <td>${s.tipo}</td>
            <td>${s.fecha_inicio} al ${s.fecha_fin}</td>
            <td><span class="status status-${estado.toLowerCase()}">${estado}</span></td>
            <td>${new Date(s.fecha_creacion).toLocaleDateString()}</td>
          `;
          tbody.appendChild(tr);
        });
      } catch (err) {
        console.error(err);
        showToast(err.message);
      }
    }

    /* Notificaciones */
    const drawerNotif = $('#drawerNotificaciones');

    async function fetchUnreadCount() {
      try {
        const response = await fetch(`${NOTIFICACIONES_API_URL}?action=unread_count`);
        const data = await response.json();
        const countSpan = $('#unread-notifications-count');
        if (countSpan) {
          countSpan.textContent = data.unread_count > 0 ? `(${data.unread_count})` : '';
          if (data.unread_count > 0) {
            countSpan.classList.add('has-unread');
          } else {
            countSpan.classList.remove('has-unread');
          }
        }
      } catch (error) {
        console.error('Error fetching unread notification count:', error);
      }
    }

    async function markNotificationAsRead(notificationId) {
      try {
        const response = await fetch(`${NOTIFICACIONES_API_URL}?action=mark_as_read`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ notification_id: notificationId })
        });
        const data = await response.json();
        if (data.success) {
          console.log(data.message);
          renderNotifications(); // Re-render notifications
          fetchUnreadCount(); // Update count
        } else {
          console.error(data.message);
        }
      } catch (error) {
        console.error('Error marking notification as read:', error);
      }
    }

    async function apiGetNotifications() {
      const res = await fetch(NOTIFICACIONES_API_URL, { cache: 'no-store' });
      if (!res.ok) throw new Error('Error al cargar notificaciones');
      return await res.json();
    }

    async function renderNotifications() {
      try {
        const notifications = await apiGetNotifications();
        const list = $('#notificacionesList');
        if (!list) return;
        list.innerHTML = '';
        if (notifications.length === 0) {
          list.innerHTML = '<p style="color:var(--muted)">No tienes notificaciones.</p>';
          return;
        }
        notifications.forEach(n => {
          const div = document.createElement('div');
          div.className = `notification-item ${n.leido == 0 ? 'unread' : ''}`;
          div.dataset.id = n.id;
          div.innerHTML = `
            <div class="notification-header">
              <strong>${n.titulo || 'Sin título'}</strong>
              <span class="notification-time">${new Date(n.fecha_creacion).toLocaleString()}</span>
            </div>
            <div class="notification-body">
              ${n.mensaje}
            </div>
          `;
          list.appendChild(div);
        });

        // Add event listeners to mark as read
        $$('.notification-item').forEach(notificationDiv => {
          notificationDiv.addEventListener('click', () => {
            const notificationId = notificationDiv.dataset.id;
            if (notificationId && notificationDiv.classList.contains('unread')) {
              markNotificationAsRead(notificationId);
            }
          });
        });

      } catch (err) {
        console.error(err);
        showToast(err.message);
      }
    }

    $('#btnNotificaciones').onclick = () => {
      drawerNotif.classList.add('open');
      renderNotifications();
      fetchUnreadCount(); // Ensure count is updated when drawer opens
    };
    $('#closeNotificaciones').onclick = () => drawerNotif.classList.remove('open');

    // Initial call for unread count
    fetchUnreadCount();


    /* ===== Disponibilidad: click simple + arrastre ===== */
    const tbody=$('#tbody'),summary=$('#summary');
    const hours=Array.from({length:13},(_,i)=>i+8); // 08..20
    const days=['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];

    let isDragging=false;      // estamos arrastrando
    let toggleMode=null;       // 'add' | 'remove'

    hours.forEach(h=>{
      const tr=document.createElement('tr');
      const th=document.createElement('th'); th.className='time'; th.textContent=`${String(h).padStart(2,'0')}:00`; tr.appendChild(th);

      for(let d=0; d<7; d++){
        const td=document.createElement('td');
        td.className='cell'; td.dataset.day=d; td.dataset.hour=h;

        td.addEventListener('click', (e)=>{
          if(td._dragHandled) { td._dragHandled=false; return; }
          td.classList.toggle('available');
          updateSummary();
        });

        td.addEventListener('pointerdown', (e)=>{
          if(e.button !== 0) return;
          isDragging=true;
          toggleMode = td.classList.contains('available') ? 'remove' : 'add';
          if(toggleMode==='add') td.classList.add('available'); else td.classList.remove('available');
          td._dragHandled = true;
          updateSummary();
          e.preventDefault();
        });

        td.addEventListener('pointerenter', ()=>{
          if(!isDragging) return;
          if(toggleMode==='add') td.classList.add('available'); else td.classList.remove('available');
          updateSummary();
        });

        td.addEventListener('pointerup', ()=>{
          isDragging=false; toggleMode=null;
          setTimeout(()=>{ td._dragHandled=false; },0);
        });

        tr.appendChild(td);
      }
      tbody.appendChild(tr);
    });

    window.addEventListener('pointerup', ()=>{ isDragging=false; toggleMode=null; });

    $('#clear').onclick=()=>{ document.querySelectorAll('.cell.available').forEach(c=>c.classList.remove('available')); updateSummary(); };
    $('#save').onclick = async () => {
      const slots = [...document.querySelectorAll('.cell.available')].map(c => ({
          day: days[+c.dataset.day],
          hour: +c.dataset.hour
      }));

      if (slots.length === 0) {
          showToast('No hay disponibilidad seleccionada.');
          return;
      }

      const availability = [];
      const slotsByDay = days.map((day, i) => slots.filter(s => s.day === day));

      slotsByDay.forEach((daySlots, i) => {
          if (daySlots.length > 0) {
              daySlots.sort((a, b) => a.hour - b.hour);
              let currentSlot = { day: days[i], start: daySlots[0].hour, end: daySlots[0].hour + 1 };
              for (let j = 1; j < daySlots.length; j++) {
                  if (daySlots[j].hour === currentSlot.end) {
                      currentSlot.end = daySlots[j].hour + 1;
                  } else {
                      availability.push({
                          day: currentSlot.day,
                          start: `${String(currentSlot.start).padStart(2, '0')}:00`,
                          end: `${String(currentSlot.end).padStart(2, '0')}:00`
                      });
                      currentSlot = { day: days[i], start: daySlots[j].hour, end: daySlots[j].hour + 1 };
                  }
              }
              availability.push({
                  day: currentSlot.day,
                  start: `${String(currentSlot.start).padStart(2, '0')}:00`,
                  end: `${String(currentSlot.end).padStart(2, '0')}:00`
              });
          }
      });

      try {
          const response = await fetch('../../backend/disponibilidad_api.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ availability })
          });
          const result = await response.json();
          if (result.success) {
              showToast(result.message);
          } else {
              showToast('Error al guardar la disponibilidad.');
          }
      } catch (error) {
          console.error('Error:', error);
          showToast('Error de conexión al guardar la disponibilidad.');
      }
    };

    function pad(n){ return String(n).padStart(2,'0'); }
    function toRanges(list){
      if(!list.length) return [];
      const sorted=[...list].sort((a,b)=>a-b);
      const ranges=[]; let start=sorted[0], prev=sorted[0];
      for(let i=1;i<=sorted.length;i++){
        const cur=sorted[i];
        if(cur===prev+1){ prev=cur; continue; }
        ranges.push([start, prev+1]);
        start=cur; prev=cur;
      }
      return ranges;
    }
    function updateSummary(){
      const slots=[...document.querySelectorAll('.cell.available')].map(c=>({ d:+c.dataset.day, h:+c.dataset.hour }));
      const text=days.map((name,i)=>{
        const hs=slots.filter(s=>s.d===i).map(s=>s.h);
        if(!hs.length) return `${name}: —`;
        const ranges=toRanges(hs);
        return `${name}: `+ranges.map(([s,e])=>`${pad(s)}:00–${pad(e)}:00`).join(', ');
      }).join(' · ');
      summary.textContent=text||'Aún no registras disponibilidad.';
    }
  </script>
</body>
</html>