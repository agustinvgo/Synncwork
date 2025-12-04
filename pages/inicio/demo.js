document.getElementById("demoForm").addEventListener("submit", function (e) {
  e.preventDefault();

  // Oculta el formulario
  this.style.display = "none";

  // Muestra el mensaje de éxito
  document.getElementById("success").style.display = "block";
});

