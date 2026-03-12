function verClave(event) {
  event.preventDefault();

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
