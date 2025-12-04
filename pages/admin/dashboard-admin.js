// ==== UTILIDADES BÁSICAS ====
const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const showToast = m => {
  const t = $('#toast');
  if (!t) { console.log('[Toast]', m); return; }
  t.textContent = m;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2000);
};

// ==== SECCIONES ====
const SECTIONS = [
  '#dashboard',
  '#crearUsuarioSection',
  '#modificarUsuarioSection',
  '#solicitudesSection',
  '#crearHorariosSection',
  '#modificarHorariosSection',
  '#legalSection',
  '#feriadosSection'
];

const showSection = id => {
  SECTIONS.forEach(sel => { const el = $(sel); if (el) el.style.display = 'none'; });
  const target = $(id);
  if (target) target.style.display = 'block';
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

// ==== SIDEBAR ====
$$('.toggle').forEach(el => {
  el.onclick = () => {
    const s = el.nextElementSibling;
    if (!s) return;
    s.style.display = s.style.display === 'block' ? 'none' : 'block';
  };
});

// ==== PERFIL ====
$('#openProfile')?.addEventListener('click', () => $('#drawerPerfil')?.classList.add('open'));
$('#closePerfil')?.addEventListener('click', () => $('#drawerPerfil')?.classList.remove('open'));
$('#photoInput')?.addEventListener('change', e => {
  const f = e.target.files?.[0];
  if (!f) return;
  const url = URL.createObjectURL(f);
  const avatar = $('#avatarAdmin');
  if (avatar) avatar.style.backgroundImage = `url('${url}')`;
  showToast('Foto de perfil actualizada (sin guardar)');
});

$('#saveProfileChanges')?.addEventListener('click', async () => {
  const userId = document.body.dataset.userId;
  if (!userId) {
    showToast('Error: No se pudo identificar al usuario.');
    return;
  }

  const correo = $('#email').value;
  const telefono = $('#phone').value;
  const fotoFile = $('#photoInput').files?.[0];

  const payload = {
    id: userId,
    correo,
    telefono,
  };

  const handleUpdate = async (finalPayload) => {
    try {
      // We need to get the rest of the user data to avoid overwriting it with nulls
      const users = await apiListUsers();
      const currentUser = users.find(u => String(u.id) === String(userId));
      if (!currentUser) {
        showToast('Error: No se encontraron los datos del usuario actual.');
        return;
      }

      // Merge new data with existing data
      const fullPayload = {
        ...currentUser, // Start with existing data
        ...finalPayload  // Overwrite with new data
      };

      await apiUpdateUser(fullPayload);
      showToast('Perfil actualizado correctamente.');
      // Reload to see changes reflected everywhere
      setTimeout(() => window.location.reload(), 1000);
    } catch (err) {
      console.error(err);
      showToast(err.message || 'No se pudo actualizar el perfil.');
    }
  };

  if (fotoFile) {
    const reader = new FileReader();
    reader.onload = (e) => {
      payload.foto = e.target.result; // Add base64 photo to payload
      handleUpdate(payload);
    };
    reader.readAsDataURL(fotoFile);
  } else {
    handleUpdate(payload); // Update without changing the photo
  }
});

// ==== SÓLO HORARIOS EN LOCAL ====
const SCHEDULES_KEY = 'syncwork_schedules';
const loadSchedules = () => JSON.parse(localStorage.getItem(SCHEDULES_KEY) || '[]');
const saveSchedules = o => localStorage.setItem(SCHEDULES_KEY, JSON.stringify(o));

// ==== API BACKEND ====
const API_URL = "../../backend/usuarios_api.php";
const SOLICITUDES_API_URL = "../../backend/solicitudes_api.php";

async function apiListUsers() {
  const res = await fetch(API_URL, { cache: 'no-store' });
  const data = await res.json();
  if (!res.ok) throw new Error(data?.message || 'Error al listar usuarios');
  return data;
}

async function apiCreateUser(usuario) {
  const res = await fetch(API_URL, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(usuario)
  });
  const data = await res.json();
  if (!res.ok || data?.success === false) throw new Error(data?.message || 'Error al crear usuario');
  return data;
}

async function apiDeleteUser(id) {
  const res = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, { method: 'DELETE' });
  const data = await res.json();
  if (!res.ok || data?.success === false) throw new Error(data?.message || 'Error al eliminar usuario');
  return data;
}

// (Opcional) Activar cuando tengas endpoint update en PHP (?action=update)
async function apiUpdateUser(payload) {
  const res = await fetch(`${API_URL}?action=update`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await res.json();
  if (!res.ok || data?.success === false) throw new Error(data?.message || 'Error al actualizar');
  return data;
}

async function apiGetSolicitudes() {
  const res = await fetch(SOLICITUDES_API_URL, { cache: 'no-store' });
  const data = await res.json();
  if (!res.ok) throw new Error(data?.message || 'Error al listar solicitudes');
  return data;
}

// ==== LISTADO (CREAR USUARIO) DESDE BD ====
async function renderUsers(f = '') {
  try {
    const u = await apiListUsers();
    const tb = $('#userTable tbody');
    if (!tb) return;
    const s = (f || '').toLowerCase();
    const rows = u.filter(
      x =>
        (x.nombre || '').toLowerCase().includes(s) ||
        (x.apellido || '').toLowerCase().includes(s) ||
        (x.rut || '').toLowerCase().includes(s)
    );
    tb.innerHTML = '';
    rows.forEach(x => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><img src="${x.foto_perfil || '/syncwork_project/assets/default-avatar.svg'}" class="user-photo" alt=""></td>
        <td>${x.rut || ''}</td>
        <td>${x.usuario || ''}</td>  
        <td>${x.nombre || ''}</td>
        <td>${x.apellido || ''}</td>
        <td>${x.correo || ''}</td>
        <td><button class='btn btn-danger' data-id='${x.id}'>Eliminar</button></td>
      `;
      tb.appendChild(tr);
    });
    if (!rows.length)
      tb.innerHTML =
        '<tr><td colspan="6" style="text-align:center;color:var(--muted)">No hay usuarios</td></tr>';
  } catch (err) {
    console.error(err);
    showToast('No se pudieron cargar los usuarios');
  }
}

// ==== GESTIÓN DE SOLICITUDES (ADMIN) ====
async function apiUpdateSolicitudes(updates) {
  const res = await fetch(`${SOLICITUDES_API_URL}?action=update_status`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(updates)
  });
  const data = await res.json();
  if (!res.ok || data?.success === false) throw new Error(data?.message || 'Error al guardar cambios');
  return data;
}

async function renderSolicitudes() {
  try {
    const solicitudes = await apiGetSolicitudes();
    const tbody = $('#solicitudesTable tbody');
    if (!tbody) return;

    tbody.innerHTML = '';
    if (solicitudes.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--muted)">No hay solicitudes.</td></tr>';
      return;
    }

    solicitudes.forEach(s => {
      const tr = document.createElement('tr');
      const estadoActual = s.estado || 'Pendiente';
      
      tr.innerHTML = `
        <td>${s.nombre || ''} ${s.apellido || ''}</td>
        <td>${s.tipo || ''}</td>
        <td>${s.fecha_inicio || ''} al ${s.fecha_fin || ''}</td>
        <td><span title="${s.motivo}">${(s.motivo || '').substring(0, 30)}...</span></td>
        <td><span class="status status-${estadoActual.toLowerCase()}">${estadoActual}</span></td>
        <td>
          <select class="status-select" 
                  data-id="${s.id}" 
                  data-id-usuario="${s.id_usuario}" 
                  data-tipo="${s.tipo}" 
                  data-original-estado="${estadoActual}">
            <option value="Pendiente" ${estadoActual === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
            <option value="Aprobada" ${estadoActual === 'Aprobada' ? 'selected' : ''}>Aprobada</option>
            <option value="Rechazada" ${estadoActual === 'Rechazada' ? 'selected' : ''}>Rechazada</option>
          </select>
        </td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudieron cargar las solicitudes');
  }
}

$('#saveSolicitudesChanges')?.addEventListener('click', async () => {
  const selects = $$('#solicitudesTable .status-select');
  const updates = [];

  selects.forEach(select => {
    const originalEstado = select.dataset.originalEstado;
    const nuevoEstado = select.value;

    if (originalEstado !== nuevoEstado) {
      updates.push({
        id: select.dataset.id,
        id_usuario: select.dataset.idUsuario,
        tipo: select.dataset.tipo,
        estado: nuevoEstado
      });
    }
  });

  if (updates.length === 0) {
    showToast('No hay cambios para guardar.');
    return;
  }

  try {
    const res = await apiUpdateSolicitudes(updates);
    showToast(res.message || 'Cambios guardados con éxito.');
    await renderSolicitudes(); // Refresh the table
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudieron guardar los cambios.');
  }
});


// ==== FORMATO RUT ====
function formatRut(rut) {
    // Limpiar todo excepto números y la letra K, y convertir a mayúsculas
    const cleanRut = rut.replace(/[^0-9kK]/g, '').toUpperCase();
    if (cleanRut.length < 2) return cleanRut; // No formatear si es muy corto

    const body = cleanRut.slice(0, -1);
    const verifier = cleanRut.slice(-1);
    
    // Formatear el cuerpo con puntos
    const formattedBody = new Intl.NumberFormat('de-DE').format(body.replace(/\./g, '')); // Asegurar que no haya puntos antes de formatear
    
    return `${formattedBody}-${verifier}`;
}
['#rut', '#editRut'].forEach(sel => {
  const i = $(sel);
  if (!i) return;
  // Aplicar formato solo al perder el foco para permitir edición libre
  i.addEventListener('blur', e => {
    e.target.value = formatRut(e.target.value);
  });
  // Limpiar al escribir para que el usuario pueda ingresar libremente
  i.addEventListener('input', e => {
    e.target.value = e.target.value.replace(/[^0-9kK.-]/g, ''); // Permitir K, . y - temporalmente para edición
  });
});

// ==== NAVEGACIÓN ====
$('#btnCrearUsuario')?.addEventListener('click', () => {
  showSection('#crearUsuarioSection');
  renderUsers('');
  renderEditUsers('');
});
$('#btnModificarUsuario')?.addEventListener('click', () => {
  showSection('#modificarUsuarioSection');
  renderEditUsers('');
});
$('#btnGestionSolicitudes')?.addEventListener('click', () => {
  showSection('#solicitudesSection');
  renderSolicitudes();
});
$('#btnGestionFeriados')?.addEventListener('click', () => {
  showSection('#feriadosSection');
  renderFeriados();
});
$('#verHorarios')?.addEventListener('click', () => showSection('#dashboard'));
$('#crearHorarios')?.addEventListener('click', () => {
  showSection('#crearHorariosSection');
  setupCrearHorarioSection();
});
$('#btnNotificaciones')?.addEventListener('click', () => {
  showSection('#dashboard');
});
$('#btnLegal')?.addEventListener('click', () => {
  showSection('#legalSection');
});

async function renderModificarHorariosSection() {
  showSection('#modificarHorariosSection');
  const container = $('#listaHorariosOficialesContainer');
  if (!container) return;

  container.innerHTML = '<p>Cargando horarios oficiales...</p>';

  try {
    const response = await fetch('../../backend/listar_horarios_oficiales.php');
    const data = await response.json();

    if (!data.success || !data.horarios) {
      throw new Error(data.message || 'No se pudieron cargar los horarios.');
    }

    if (data.horarios.length === 0) {
      container.innerHTML = '<p style="color:var(--muted)">No hay horarios oficiales guardados.</p>';
      return;
    }

    let tableHTML = `
      <table id="tablaHorariosOficiales">
        <thead>
          <tr>
            <th>Descripción</th>
            <th>Período</th>
            <th>Fecha de Creación</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.horarios.forEach(h => {
      tableHTML += `
        <tr>
          <td>${h.descripcion}</td>
          <td>${String(h.mes).padStart(2, '0')}/${h.anio}</td>
          <td>${new Date(h.fecha_creacion).toLocaleString()}</td>
          <td><button class="btn btn-sm btn-modificar-horario" data-id="${h.id}">Modificar</button></td>
        </tr>
      `;
    });

    tableHTML += '</tbody></table>';
    container.innerHTML = tableHTML;

  } catch (err) {
    console.error(err);
    container.innerHTML = `<p style="color:var(--error-color);">${err.message}</p>`;
    showToast(err.message);
  }
}

$('#modificarHorarios')?.addEventListener('click', renderModificarHorariosSection);

function renderHorarioEditable(data, generacionId) {
  const container = $('#editorHorarioContainer');
  if (!container) return;

  const { users, dates, schedule } = data;

  let tableHTML = `
    <h3>Editando Horario ID: ${generacionId}</h3>
    <div class="table-container">
      <table class="schedule-table editable-schedule">
        <thead>
          <tr>
            <th>Ejecutivo</th>
  `;
  dates.forEach(dateStr => {
    const date = new Date(dateStr + 'T00:00:00');
    const isMonday = date.getDay() === 1; // 1 for Monday
    const separatorClass = isMonday ? ' class="week-separator"' : '';
    tableHTML += `<th${separatorClass}>${date.toLocaleDateString('es-CL', { weekday: 'short', day: 'numeric', month: 'short' })}</th>`;
  });
  tableHTML += `
          </tr>
        </thead>
        <tbody>
  `;

  for (const userId in users) {
    const userName = users[userId];
    tableHTML += `<tr><td class="user-name">${userName}</td>`;
    dates.forEach(dateStr => {
      const date = new Date(dateStr + 'T00:00:00');
      const isMonday = date.getDay() === 1;
      const separatorClass = isMonday ? ' class="week-separator"' : '';
      const shift = schedule[userId]?.[dateStr] || 'L';
      tableHTML += `
        <td${separatorClass}>
          <input type="text" 
                 value="${shift}" 
                 class="shift-input" 
                 data-user-id="${userId}" 
                 data-date="${dateStr}">
        </td>
      `;
    });
    tableHTML += `</tr>`;
  }

  tableHTML += `
        </tbody>
      </table>
    </div>
    <div class="form-actions" style="margin-top: 20px; justify-content: flex-end; gap: 10px;">
      <button class="btn" id="btnCancelarEdicionHorario">Cancelar</button>
      <button class="btn btn-primary" id="btnGuardarCambiosHorario" data-id="${generacionId}">Guardar Cambios</button>
    </div>
  `;

  container.innerHTML = tableHTML;
  $('#listaHorariosOficialesContainer').style.display = 'none';
  container.style.display = 'block';
}

// Delegated event listener for the "Modificar" buttons
$('#modificarHorariosSection').addEventListener('click', async (e) => {
  const btn = e.target.closest('.btn-modificar-horario');
  if (!btn) return;

  const generacionId = btn.dataset.id;
  showToast(`Cargando horario ${generacionId}...`);

  try {
    const response = await fetch(`../../backend/obtener_detalle_horario.php?generacion_id=${generacionId}`);
    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message);
    }

    renderHorarioEditable(result.data, generacionId);

  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudo cargar el detalle del horario.');
  }
});

// Listener for "Cancelar" button in editor
$('#modificarHorariosSection').addEventListener('click', (e) => {
  if (e.target.id !== 'btnCancelarEdicionHorario') return;
  
  $('#editorHorarioContainer').style.display = 'none';
  $('#listaHorariosOficialesContainer').style.display = 'block';
});

// Listener for "Guardar Cambios" button in editor
$('#modificarHorariosSection').addEventListener('click', async (e) => {
  if (e.target.id !== 'btnGuardarCambiosHorario') return;

  const btn = e.target;
  const generacionId = btn.dataset.id;
  if (!generacionId) {
    showToast('Error: No se pudo identificar el horario.');
    return;
  }

  const shiftInputs = $$('#editorHorarioContainer .shift-input');
  const shifts = shiftInputs.map(input => ({
    user_id: input.dataset.userId,
    date: input.dataset.date,
    shift: input.value
  }));

  if (!confirm('¿Estás seguro de que quieres guardar estos cambios? Los turnos anteriores serán reemplazados.')) {
    return;
  }

  showToast('Guardando cambios...');
  btn.disabled = true;

  try {
    const response = await fetch('../../backend/modificar_horario.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ generacion_id: generacionId, shifts: shifts })
    });
    const result = await response.json();

    if (result.success) {
      showToast(result.message || 'Cambios guardados con éxito.');
      $('#editorHorarioContainer').style.display = 'none';
      renderModificarHorariosSection(); // Refresh the list
    } else {
      throw new Error(result.message);
    }
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudieron guardar los cambios.');
  } finally {
    btn.disabled = false;
  }
});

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
function isValidRut(rut) {
  if (!rut) return 'El RUT es obligatorio.';
  rut = rut.replace(/\./g, '').replace(/-/g, '');
  if (!/^\d{7,8}[0-9Kk]$/.test(rut)) return 'Formato de RUT inválido.';
  return '';
}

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

function isValidName(name, fieldName) {
  if (/\d/.test(name)) return `El ${fieldName} no puede contener números.`;
  return '';
}

// ==== CREAR USUARIO (ENVÍA A BD) ====
// ==== CREAR USUARIO (ENVÍA A BD) ====
$('#userForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  clearErrors('userForm'); // Clear previous errors

  const rut = $('#rut')?.value.trim();
  const nombre = $('#nombre')?.value.trim();
  const apellido = $('#apellido')?.value.trim();
  const correo = $('#correo')?.value.trim();
  const telefono = $('#telefono')?.value.trim(); // Get phone value
  const cargo = $('#cargo')?.value.trim();
  const rol = $('#rol')?.value;
  const foto = $('#foto')?.files?.[0];

  let hasError = false;

  // Validate fields
  let error = isRequired(rut, 'RUT');
  if (error) { displayError('rut', error); hasError = true; }
  error = isValidRut(rut);
  if (error) { displayError('rut', error); hasError = true; }

  error = isRequired(nombre, 'nombre');
  if (error) { displayError('nombre', error); hasError = true; }
  error = isValidName(nombre, 'nombre'); // NEW VALIDATION
  if (error) { displayError('nombre', error); hasError = true; }

  error = isRequired(apellido, 'apellido');
  if (error) { displayError('apellido', error); hasError = true; }
  error = isValidName(apellido, 'apellido'); // NEW VALIDATION
  if (error) { displayError('apellido', error); hasError = true; }

  error = isRequired(correo, 'correo');
  if (error) { displayError('correo', error); hasError = true; }
  error = isValidEmail(correo);
  if (error) { displayError('correo', error); hasError = true; }

  error = isValidPhone(telefono);
  if (error) { displayError('telefono', error); hasError = true; }

  if (hasError) {
    showToast('Por favor, corrige los errores en el formulario.');
    return;
  }

  const enviar = async (foto64) => {
    try {
      const payload = { rut, nombre, apellido, correo, telefono, cargo, rol, jornada_tipo: $('#jornada_tipo').value, incluir_en_horario: $('#incluir_en_horario').checked ? 1 : 0 }; // Include new fields
      if (foto64) payload.foto = foto64;

      const res = await apiCreateUser(payload);

      showToast(
        (res.message || 'Usuario creado ✅') +
        (res.usuario_generado ? ` · Usuario: ${res.usuario_generado} · Pass: SyncWork321_` : '')
      );

      await renderUsers('');
      await renderEditUsers('');
      e.target.reset();

    } catch (err) {
      console.error(err);
      showToast(err.message || 'Error al crear usuario');
    }
  };

  if (foto) {
    const R = new FileReader();
    R.onload = ev => enviar(ev.target.result);
    R.readAsDataURL(foto);
  } else {
    enviar(null);
  }
});

// ==== ELIMINAR USUARIO (TABLA CREAR) ====
$('#userTable')?.addEventListener('click', async e => {
  const btn = e.target.closest('.btn-danger');
  if (!btn) return;
  const id = btn.dataset.id;
  if (!id) return;
  if (!confirm('¿Eliminar este usuario?')) return;

  try {
    const res = await apiDeleteUser(id);
    showToast(res.message || 'Usuario eliminado');
    await renderUsers($('#searchInput')?.value || '');
    await renderEditUsers($('#searchEdit')?.value || '');
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudo eliminar');
  }
});

$('#searchInput')?.addEventListener('input', e => renderUsers(e.target.value));

// ==== MODIFICAR USUARIOS (LISTAR PARA EDITAR) ====
let __editSelectedId = null;

async function renderEditUsers(f = '') {
  try {
    const u = await apiListUsers();
    const tb = $('#editUserTable tbody');
    if (!tb) return;
    const s = (f || '').toLowerCase();
    const rows = u.filter(
      x =>
        (x.nombre || '').toLowerCase().includes(s) ||
        (x.apellido || '').toLowerCase().includes(s) ||
        (x.rut || '').toLowerCase().includes(s)
    );
    tb.innerHTML = '';
    rows.forEach(x => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><img src="${x.foto_perfil || '/syncwork_project/assets/default-avatar.svg'}" class="user-photo" alt=""></td>
        <td>${x.rut || ''}</td>
        <td>${x.nombre || ''}</td>
        <td>${x.apellido || ''}</td>
        <td>${x.correo || ''}</td>
        <td><button class='btn btn-edit' data-id='${x.id}'>Editar</button></td>
      `;
      tb.appendChild(tr);
    });
    if (!rows.length)
      tb.innerHTML =
        '<tr><td colspan="6" style="text-align:center;color:var(--muted)">Sin resultados</td></tr>';
  } catch (err) {
    console.error(err);
    showToast('No se pudieron cargar usuarios');
  }
}

$('#searchEdit')?.addEventListener('input', e => renderEditUsers(e.target.value));

// Cargar usuario a formulario
$('#editUserTable')?.addEventListener('click', async e => {
  const btn = e.target.closest('.btn-edit'); // Selector más específico
  if (!btn) return;
  const id = btn.dataset.id;
  if (!id) return;

  try {
    const users = await apiListUsers();
    const user = users.find(x => String(x.id) === String(id));
    if (!user) return;

    __editSelectedId = id;
    const form = $('#editForm');
    if (form) {
      form.style.display = 'grid';
      $('#editRut').value      = user.rut || '';
      $('#editNombre').value   = user.nombre || '';
      $('#editApellido').value = user.apellido || '';
      $('#editCorreo').value   = user.correo || '';
      $('#editTelefono').value = user.telefono || '';
      $('#editJornada_tipo').value = user.jornada_tipo || 'completa';
      $('#editIncluir_en_horario').checked = user.incluir_en_horario == 1;
    }
  } catch (err) {
    console.error(err);
    showToast('No se pudo abrir el editor');
  }
});

// GUARDAR CAMBIOS (activar cuando tengas endpoint UPDATE en PHP)
$('#editForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  clearErrors('editForm'); // Clear previous errors

  if (!__editSelectedId) { showToast('Selecciona un usuario'); return; }

  const rut = $('#editRut').value.trim();
  const nombre = $('#editNombre').value.trim();
  const apellido = $('#editApellido').value.trim();
  const correo = $('#editCorreo').value.trim();
  const telefono = $('#editTelefono').value.trim(); // Get phone value

  let hasError = false;

  // Validate fields
  let error = isRequired(rut, 'RUT');
  if (error) { displayError('edit-rut', error); hasError = true; }
  error = isValidRut(rut);
  if (error) { displayError('edit-rut', error); hasError = true; }

  error = isRequired(nombre, 'nombre');
  if (error) { displayError('edit-nombre', error); hasError = true; }
  error = isValidName(nombre, 'nombre'); // NEW VALIDATION
  if (error) { displayError('edit-nombre', error); hasError = true; }

  error = isRequired(apellido, 'apellido');
  if (error) { displayError('edit-apellido', error); hasError = true; }
  error = isValidName(apellido, 'apellido'); // NEW VALIDATION
  if (error) { displayError('edit-apellido', error); hasError = true; }

  error = isRequired(correo, 'correo');
  if (error) { displayError('edit-correo', error); hasError = true; }
  error = isValidEmail(correo);
  if (error) { displayError('edit-correo', error); hasError = true; }

  error = isValidPhone(telefono);
  if (error) { displayError('edit-telefono', error); hasError = true; }

  if (hasError) {
    showToast('Por favor, corrige los errores en el formulario.');
    return;
  }

  try {
    const payload = {
      id: __editSelectedId,
      rut,
      nombre,
      apellido,
      correo,
      telefono, // Include telefono
      jornada_tipo: $('#editJornada_tipo').value,
      incluir_en_horario: $('#editIncluir_en_horario').checked ? 1 : 0
      // foto: (si agregas, la conviertes a base64 y la adjuntas)
    };
    const res = await apiUpdateUser(payload);
    showToast(res.message || 'Usuario actualizado');
    $('#editForm').reset();
    $('#editForm').style.display = 'none';
    await renderEditUsers($('#searchEdit')?.value || '');
    await renderUsers($('#searchInput')?.value || '');
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudo actualizar');
  }
});

// ELIMINAR DESDE EDITAR
$('#deleteUser')?.addEventListener('click', async () => {
  if (!__editSelectedId) { showToast('Selecciona un usuario primero'); return; }
  if (!confirm('¿Eliminar este usuario?')) return;
  try {
    const res = await apiDeleteUser(__editSelectedId);
    showToast(res.message || 'Usuario eliminado');
    $('#editForm')?.reset();
    $('#editForm').style.display = 'none';
    await renderEditUsers($('#searchEdit')?.value || '');
    await renderUsers($('#searchInput')?.value || '');
  } catch (err) {
    console.error(err);
    showToast(err.message || 'No se pudo eliminar');
  }
});

// ==== CREAR HORARIOS (con usuarios desde BD; guarda local) ====
function formatAvailability(disponibilidades) {
  if (!disponibilidades || disponibilidades.length === 0) {
    return 'Sin disponibilidad registrada.';
  }
  // Group by day
  const byDay = disponibilidades.reduce((acc, curr) => {
    const day = curr.dia_semana.substring(0, 3);
    const entry = `${curr.hora_inicio.substring(0, 5)}-${curr.hora_fin.substring(0, 5)}`;
    if (!acc[day]) {
      acc[day] = [];
    }
    acc[day].push(entry);
    return acc;
  }, {});

  return Object.entries(byDay)
    .map(([day, times]) => `<strong>${day}:</strong> ${times.join(', ')}`)
    .join(' | ');
}

async function setupCrearHorarioSection() {
  try {
    const users = await apiListUsers();
    const userListContainer = $('#scheduleUserList');
    if (!userListContainer) return;

    userListContainer.innerHTML = '';

    if (users.length === 0) {
      userListContainer.innerHTML = '<p>No hay usuarios registrados.</p>';
      return;
    }

    let tableHTML = '<table class="user-select-table">';
    users.forEach(user => {
      const availabilitySummary = formatAvailability(user.disponibilidades);
      tableHTML += `
        <tr>
          <td class="col-checkbox"><input type="checkbox" class="user-select-checkbox" data-user-id="${user.id}" ${user.incluir_en_horario == 1 ? 'checked' : ''}></td>
          <td class="col-name"><strong>${user.nombre} ${user.apellido}</strong> <small>(${user.jornada_tipo})</small></td>
          <td class="col-availability">${availabilitySummary}</td>
        </tr>
      `;
    });
    tableHTML += '</table>';
    userListContainer.innerHTML = tableHTML;

  } catch (err) {
    console.error(err);
    showToast('No se pudieron cargar los usuarios para el generador de horarios.');
  }
}

$('#btnGenerarPrototipo')?.addEventListener('click', async () => {
  const selectedUserIds = $$('.user-select-checkbox:checked').map(cb => cb.dataset.userId);

  if (selectedUserIds.length === 0) {
    showToast('Por favor, selecciona al menos un usuario para generar el horario.');
    return;
  }

  const params = {
    tipoHorario: $('#paramTipoHorario').value,
    apertura: $('#paramHoraApertura').value,
    cierre: $('#paramHoraCierre').value,
    minPersonalPorDia: {
        Lunes: $('#paramMinPersonalLun').value,
        Martes: $('#paramMinPersonalMar').value,
        Miércoles: $('#paramMinPersonalMie').value,
        Jueves: $('#paramMinPersonalJue').value,
        Viernes: $('#paramMinPersonalVie').value,
        Sábado: $('#paramMinPersonalSab').value,
        Domingo: $('#paramMinPersonalDom').value
    },
    incluirFinesDeSemana: $('#paramIncluirFinesDeSemana').checked,
    userIds: selectedUserIds,
  };

  showToast('Generando prototipo de horario...');

  try {
    const response = await fetch('../../backend/generar_prototipo_horario.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(params)
    });
    const result = await response.json();

    if (result.success) {
      $('#scheduleResultTable').innerHTML = result.html;
      $('#scheduleResultContainer').style.display = 'block';
      // Store generacion_id and show buttons
      $('#scheduleResultContainer').dataset.generacionId = result.generacion_id;
      $('#btnGuardarHorarioOficial').style.display = 'inline-block';
      $('#btnExportarHorarioExcel').style.display = 'inline-block';
      showToast('Prototipo generado con éxito.');
    } else {
      showToast(result.message || 'Error al generar el horario.');
    }
  } catch (error) {
    console.error('Error al generar horario:', error);
    showToast('Error de conexión al generar el horario.');
  }
});

// Event listener for "Guardar Horario Oficial" button
$('#btnGuardarHorarioOficial')?.addEventListener('click', async () => {
  const generacionId = $('#scheduleResultContainer').dataset.generacionId;
  if (!generacionId) {
    showToast('Error: No se encontró el ID del horario generado.');
    return;
  }

  if (!confirm('¿Estás seguro de que quieres guardar este horario como oficial? Se notificará a los usuarios.')) {
    return;
  }

  showToast('Publicando horario como oficial...');

  try {
    const response = await fetch('../../backend/publicar_horario.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ generacion_id: generacionId })
    });
    const result = await response.json();

    if (result.success) {
      showToast(result.message || 'Horario publicado con éxito.');
      $('#btnGuardarHorarioOficial').style.display = 'none'; // Hide button after saving
      // Optionally, disable export button or change its text
    } else {
      showToast(result.message || 'Error al publicar el horario.');
    }
  } catch (error) {
    console.error('Error al publicar horario:', error);
    showToast('Error de conexión al publicar el horario.');
  }
});

$('#btnExportarHorarioExcel')?.addEventListener('click', () => {
  const generacionId = $('#scheduleResultContainer').dataset.generacionId;
  if (!generacionId) {
    showToast('Error: No se encontró el ID del horario generado para exportar.');
    return;
  }
  
  const url = `../../backend/exportar_horario_csv.php?generacion_id=${generacionId}`;
  window.open(url, '_blank');
});

function renderScheduleResult(schedule) {
  const container = $('#scheduleResultTable');
  if (!container) return;

  let tableHTML = `
    <table class="schedule-result-table">
      <thead>
        <tr>
          <th>Día</th>
          <th>Hora</th>
          <th>Asignados</th>
          <th>Requeridos</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
  `;

  schedule.forEach(slot => {
    const statusClass = slot.status === 'OK' ? 'status-ok' : 'status-faltan';
    tableHTML += `
      <tr>
        <td>${slot.day}</td>
        <td>${String(slot.hour).padStart(2, '0')}:00</td>
        <td>${slot.assigned_users.join(', ') || '---'}</td>
        <td>${slot.required}</td>
        <td><span class="${statusClass}">${slot.status}</span></td>
      </tr>
    `;
  });

  tableHTML += `
      </tbody>
    </table>
  `;

  container.innerHTML = tableHTML;
}

// ==== GESTIÓN DE FERIADOS ====
const FERIADOS_API_URL = "../../backend/feriados_api.php";

async function renderFeriados() {
  try {
    const response = await fetch(FERIADOS_API_URL, { cache: 'no-store' });
    const data = await response.json();

    if (!data.success) {
      throw new Error(data.message || 'No se pudieron cargar los feriados.');
    }

    const tbody = $('#feriadosTable tbody');
    if (!tbody) return;

    tbody.innerHTML = '';
    if (data.feriados.length === 0) {
      tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:var(--muted)">No hay feriados registrados.</td></tr>';
      return;
    }

    data.feriados.forEach(f => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${f.fecha}</td>
        <td>${f.descripcion}</td>
        <td><button class="btn btn-danger btn-sm" data-fecha="${f.fecha}">Eliminar</button></td>
      `;
      tbody.appendChild(tr);
    });

    // Add event listeners for delete buttons
    $$('#feriadosTable .btn-danger').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        const fecha = e.target.dataset.fecha;
        if (!fecha || !confirm(`¿Estás seguro de que quieres eliminar el feriado del ${fecha}?`)) {
          return;
        }
        try {
          const deleteResponse = await fetch(`${FERIADOS_API_URL}?fecha=${fecha}`, { method: 'DELETE' });
          const deleteData = await deleteResponse.json();
          showToast(deleteData.message || 'Acción completada.');
          if (deleteData.success) {
            renderFeriados(); // Refresh list
          }
        } catch (err) {
          console.error(err);
          showToast('Error al intentar eliminar el feriado.');
        }
      });
    });

  } catch (err) {
    console.error(err);
    showToast(err.message);
  }
}

$('#feriadoForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fecha = $('#feriadoFecha').value;
  const descripcion = $('#feriadoDescripcion').value;

  if (!fecha || !descripcion) {
    showToast('La fecha y la descripción son obligatorias.');
    return;
  }

  try {
    const response = await fetch(FERIADOS_API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ fecha, descripcion })
    });
    const data = await response.json();
    showToast(data.message || 'Acción completada.');
    if (data.success) {
      $('#feriadoForm').reset();
      renderFeriados(); // Refresh list
    }
  } catch (err) {
    console.error(err);
    showToast('Error al guardar el feriado.');
  }
});

// ==== VISTA HORARIO EJECUTIVO ====
async function renderMiHorarioSection() {
  showSection('#miHorarioSection');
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
    const currentUserId = document.body.dataset.userId;

    // --- START: NEW LOGIC ---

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
        // Optional: sort other users alphabetically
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
      const isMonday = date.getDay() === 1; // 1 for Monday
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
      // Add data-user-id to the row for filtering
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
    
    // Combine filter and table
    container.innerHTML = filterHTML + tableHTML;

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

    // --- END: NEW LOGIC ---

  } catch (err) {
    console.error(err);
    container.innerHTML = `<p style="color:var(--error-color);">${err.message}</p>`;
    showToast(err.message);
  }
}

$('#btnMiHorario')?.addEventListener('click', renderMiHorarioSection);


// ==== RENDER INICIAL ====
document.addEventListener('DOMContentLoaded', () => {
  const userRole = document.body.dataset.role;
  if (userRole === 'admin') {
    if ($('#crearUsuarioSection')) renderUsers('');
    if ($('#modificarUsuarioSection')) renderEditUsers('');
  } else if (userRole === 'ejecutivo') {
    renderMiHorarioSection();
  }
});



// ==== NOTIFICACIONES ====
const NOTIFICATIONS_API_URL = "../../backend/notificaciones_api.php";

async function fetchUnreadCount() {
  try {
    const response = await fetch(`${NOTIFICATIONS_API_URL}?action=unread_count`);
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
    const response = await fetch(`${NOTIFICATIONS_API_URL}?action=mark_as_read`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ notification_id: notificationId })
    });
    const data = await response.json();
    if (data.success) {
      console.log(data.message);
      // Re-render notifications and update count after marking as read
      renderNotifications();
      fetchUnreadCount();
    } else {
      console.error(data.message);
    }
  } catch (error) {
    console.error('Error marking notification as read:', error);
  }
}

async function renderNotifications() {
  try {
    const response = await fetch(NOTIFICATIONS_API_URL);
    const notifications = await response.json();
    const container = $('#notifications-list');
    if (!container) return;

    if (notifications.length === 0) {
      container.innerHTML = '<p>No hay notificaciones nuevas.</p>';
      return;
    }

    container.innerHTML = notifications.map(n => `
      <div class="notification ${n.leido == 0 ? 'unread' : ''}" data-id="${n.id}">
        <div class="notification-header">
          <strong>${n.titulo || 'Sin título'}</strong>
          <span class="notification-time">${new Date(n.fecha_creacion).toLocaleString()}</span>
        </div>
        <div class="notification-body">
          👤 ${n.nombre || ''} ${n.apellido || ''}: ${n.mensaje} 
        </div>
      </div>
    `).join('');

    // Add event listeners to mark as read
    $$('.notification').forEach(notificationDiv => {
      notificationDiv.addEventListener('click', () => {
        const notificationId = notificationDiv.dataset.id;
        if (notificationId && notificationDiv.classList.contains('unread')) {
          markNotificationAsRead(notificationId);
        }
      });
    });

  } catch (error) {
    console.error('Error fetching notifications:', error);
  }
}

// Initial calls
fetchUnreadCount();
renderNotifications();
