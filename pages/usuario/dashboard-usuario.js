// --- Utilidad Toast
const toast = (msg = "Guardado correctamente") => {
  const t = document.getElementById("toast");
  t.textContent = msg;
  t.classList.add("show");
  setTimeout(() => t.classList.remove("show"), 2400);
};

// --- Drawer Perfil
const drawer = document.getElementById("drawer");
const openProfileButtons = ["openProfile", "openProfile2", "openProfile3"]
  .map((id) => document.getElementById(id))
  .filter(Boolean);
openProfileButtons.forEach((b) =>
  b.addEventListener("click", () => drawer.classList.add("open"))
);
document.getElementById("closeDrawer").onclick = () =>
  drawer.classList.remove("open");

// Vista previa simple de foto
document.getElementById("photo").addEventListener("change", (e) => {
  const file = e.target.files?.[0];
  if (!file) return;
  const url = URL.createObjectURL(file);
  document.getElementById("bigAvatar").style.backgroundImage = `url('${url}')`;
  toast("Foto cargada (sin guardar)");
});

document.getElementById("saveProfile").addEventListener("click", () => {
  // Aquí enviarías los datos al backend
  toast("Perfil actualizado");
  drawer.classList.remove("open");
});

// --- Modal Solicitudes
const reqModal = document.getElementById("reqModal");
const openReqButtons = ["openReq", "openReq2"].map((id) =>
  document.getElementById(id)
);
openReqButtons.forEach((b) =>
  b.addEventListener("click", () => reqModal.classList.add("open"))
);
document.getElementById("closeReq").onclick = () =>
  reqModal.classList.remove("open");
document.getElementById("sendReq").addEventListener("click", () => {
  const s = document.getElementById("fStart").value;
  const e = document.getElementById("fEnd").value;
  const r = document.getElementById("reason").value.trim();
  if (!s || !e || !r) {
    toast("Completa todos los campos");
    return;
  }
  // Aquí enviarías la solicitud al backend
  toast("Solicitud enviada");
  reqModal.classList.remove("open");
});

// --- Calendario semanal (grilla interactiva)
const tbody = document.getElementById("tbody");
const hours = Array.from({ length: 13 }, (_, i) => i + 8); // 08..20
const days = ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"];

// Generar filas
hours.forEach((h) => {
  const tr = document.createElement("tr");
  const th = document.createElement("th");
  th.className = "time";
  const label = `${String(h).padStart(2, "0")}:00`;
  th.textContent = label;
  tr.appendChild(th);
  for (let d = 0; d < 7; d++) {
    const td = document.createElement("td");
    td.className = "cell";
    td.setAttribute("role", "gridcell");
    td.dataset.day = d;
    td.dataset.hour = h;
    tr.appendChild(td);
  }
  tbody.appendChild(tr);
});

// Selección con arrastre
let isDown = false,
  setTo = null;
const grid = document.getElementById("schedule");
grid.addEventListener("mousedown", (e) => {
  if (e.target.classList.contains("cell")) {
    isDown = true;
    setTo = !e.target.classList.contains("available");
    e.target.classList.toggle("available", setTo);
  }
});
grid.addEventListener("mouseover", (e) => {
  if (isDown && e.target.classList.contains("cell"))
    e.target.classList.toggle("available", setTo);
});
grid.addEventListener("mouseup", () => {
  isDown = false;
  setTo = null;
  updateSummary();
});
grid.addEventListener(
  "touchstart",
  (e) => {
    const t = e.target.closest(".cell");
    if (!t) return;
    setTo = !t.classList.contains("available");
    t.classList.toggle("available", setTo);
    isDown = true;
    e.preventDefault();
  },
  { passive: false }
);
grid.addEventListener(
  "touchmove",
  (e) => {
    if (!isDown) return;
    const el = document.elementFromPoint(
      e.touches[0].clientX,
      e.touches[0].clientY
    );
    const t = el && el.closest(".cell");
    if (!t) return;
    t.classList.toggle("available", setTo);
  },
  { passive: false }
);
window.addEventListener("touchend", () => {
  isDown = false;
  setTo = null;
  updateSummary();
});

// Limpiar & Guardar
document.getElementById("clear").addEventListener("click", () => {
  document
    .querySelectorAll(".cell.available")
    .forEach((c) => c.classList.remove("available"));
  updateSummary();
});
document.getElementById("save").addEventListener("click", () => {
  // Recopilar bloques seleccionados
  const slots = [...document.querySelectorAll(".cell.available")].map((c) => ({
    day: +c.dataset.day,
    hour: +c.dataset.hour,
  }));
  // Aquí enviarías `slots` al backend
  toast("Guardado correctamente");
  updateSummary();
});

// Resumen simple
function updateSummary() {
  const slots = [...document.querySelectorAll(".cell.available")].map((c) => ({
    d: +c.dataset.day,
    h: +c.dataset.hour,
  }));
  const byDay = days.map((d, i) => ({
    day: d,
    hours: slots
      .filter((s) => s.d === i)
      .map((s) => s.h)
      .sort((a, b) => a - b),
  }));
  const text = byDay
    .map(({ day, hours }) => {
      if (hours.length === 0) return `${day}: —`;
      return `${day}: ${hours
        .map((h) => String(h).padStart(2, "0") + ":00")
        .join(", ")}`;
    })
    .join(" · ");
  document.getElementById("summary").textContent = slots.length
    ? text
    : "Aún no registras disponibilidad esta semana.";
}
