
window.addEventListener("load", () => {
  const container = document.querySelector(".container");
  if (container) {
    container.style.opacity = 0;
    container.style.transition = "opacity 0.8s ease";
    setTimeout(() => container.style.opacity = 1, 100);
  }
});


function validarFormulario() {
  const correo = document.querySelector('input[name="correo"]').value;
  const nombre = document.querySelector('input[name="nombre"]').value;
  const asunto = document.querySelector('input[name="asunto"]').value;
  const comentario = document.querySelector('textarea[name="comentario"]').value;

  if (!correo.includes("@") || correo.trim() === "") {
    alert("Por favor, ingresa un correo válido.");
    return false;
  }

  if (nombre.length < 2 || asunto.length < 2 || comentario.length < 5) {
    alert("Por favor, completa todos los campos con al menos unos pocos caracteres.");
    return false;
  }

  return true;
}
