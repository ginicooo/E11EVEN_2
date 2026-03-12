function verClave(event) {
  event.preventDefault(); // evita que el botón refresque la página
  
  let input = document.getElementById("clave");
  let btn = document.getElementById("toggleBtn");

  if (input.type === "password") {
    input.type = "text";
    btn.textContent = "NO";
  } else {
    input.type = "password";
    btn.textContent = "SI";
  }
}

function verContra(event) {
  event.preventDefault(); // evita que el botón refresque la página
  
  let input = document.getElementById("contra");
  let btn = document.getElementById("toggleBoton");

  if (input.type === "password") {
    input.type = "text";
    btn.textContent = "NO";
  } else {
    input.type = "password";
    btn.textContent = "SI";
  }
}