function toggleMenu() {
  let menu = document.getElementById("menues");
  if (menu.style.display === "none") {
    menu.style.display = "block";
  } else {
    menu.style.display = "none";
  }
}

function enviarconsulta() {
  let menu = document.getElementById("menues");
  menu.style.display = "block";
}
