<?php
session_start();

if(isset($_SESSION["email"])){
  
  $flag_login =true;
}
else{
$flag_login =false;
}




?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="contacto.css" />
  </head>
  <body style="background-color: #cfcaca">
    <script src="contacto.js"></script>

    <div id="arribacabeza">
      <a href="contacto.html"> <button class="botones">Contactanos</button></a>

      <button class="botones" onclick="toggleMenu()">Mi cuenta</button>
      <div id="menues" style="display: none; height: 60px">
        <a href="INICIODESESION.html">
          <button class="botones2">Inicio de sesion</button></a
        >
        <p></p>
        <a href="Registro.html"> <button class="botones2">Registro</button></a>
      </div>
    </div>
    <header>
      <div>
         <button style="background-color: #000000; border: none">     
      <a href="index.php">       
          <img  id="logo" src="imagenes/eleven"  alt="">
      </a>
        </button>

        </div>

      <div class="search-bar">
        <input type="text" placeholder="Que esta buscando..." />
        <button type="submit">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="18"
            height="5%"
            fill="white"
            viewBox="0 0 24 24"
          >
            <path
              d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12 6 6 0 010-12z"
            />
          </svg>
        </button>
      </div>
    </header>

    <center><div class="subtitulo">Mandanos tu consulta</div></center>
    <div class="texto">
      📆 Nuestro equipo de asistencia responde a los mensajes de lunes a sabado.
      de 9:30 hrs a 14hrs y por la tarde de 17:30 a 21 hrs
    </div>

    <div class="texto2">
      ⏱️ Respondemos a todos los mensajes en 1-2 dias laborales.Si no es para
      aportar mas informacion,evita escribirnos de nuevo antes de que hayamos
      podidp responder a tu ultimo mensaje, porque esto demorara nuestra
      respuesta.
    </div>

    <div class="subtitulo2">Ingresa tu Gmail :</div>
    <input class="input1" type="text" placeholder="Ingrese su Gmail aqui" />
    <div class="subtitulo2">Ingresa tu Numero de telefono :</div>
    <input
      class="input1"
      type="number"
      placeholder="Ingrese su Numero de telefono aqui"
    />

    <div class="subtitulo3">Descripcion :</div>
    <div class="input48">
      <textarea
        style="font-size: 20px"
        rows="8"
        cols="120"
        placeholder="Describi tu problema..."
      ></textarea>
    </div>

      <?php if ($flag_login): ?>
 <a href="index.php"><button id="abrirModal" class="botonenviar">Enviar Consuta</button>
</a>
  <div class="modal" id="modal">
    <div class="modal-contenido">
      <span id="cerrarModal" class="cerrar">&times;</span>
   <div class="texto2" style=background-color:white;>
      Tu consulta fue enviada correctamente

  </div>
  </div>
 </div>
  <script>
    const modal = document.getElementById("modal");
    const estrellas = document.getElementById("estrellas");

    document.getElementById("abrirModal").onclick = () => modal.style.display = "flex";
    document.getElementById("cerrarModal").onclick = () => modal.style.display = "none";
    
  </script>
  


    <?php endif; ?>


       <?php if (!$flag_login): ?>

    <button id="abrirModal" class="botonenviar">Enviar Consuta</button>

  <div class="modal" id="modal">
    <div class="modal-contenido">
      <span id="cerrarModal" class="cerrar">&times;</span>
   <div class="texto2" style=background-color:white;>
      Para Enviar Consultas debes Iniciar Sesion
</div>
<a href="index.php"><button class="agregar" style=margin-top:5%;>Volver al inicio</button></a>
</div>
  </div>

  <script>
    const modal = document.getElementById("modal");
    const estrellas = document.getElementById("estrellas");

    document.getElementById("abrirModal").onclick = () => modal.style.display = "flex";
    document.getElementById("cerrarModal").onclick = () => modal.style.display = "none";
    
  </script>
  

    <?php endif; ?>
  </body>


  <footer class="footer">
    <div class="footer-columns">
      <div class="footer-column">
        <h4>CATEGORIAS</h4>
        <ul>
          <a
            href="#"
            style="color: white; font-family: 'Trebuchet MS'; font-size: 15px"
          >
            <li>Inicio</li></a
          >
          <a
            href="Registro.html"
            style="color: white; font-family: 'Trebuchet MS'; font-size: 15px"
          >
            <li>Registro</li></a
          >
          <button
            id="abrirModal"
            style="
              padding: 0;
              border: none;
              background-color: #111;
              color: white;
              font-family: 'Trebuchet MS';
              font-size: 15px;
            "
          >
            Calificar nuestra pagina
          </button>

          <div class="modal" id="modal">
            <div class="modal-contenido">
              <span id="cerrarModal" class="cerrar">&times;</span>
              <h2 style="color: black">Calificá tu experiencia</h2>
              <div class="estrellas" id="estrellas">
                <input
                  type="radio"
                  name="estrella"
                  id="estrella5"
                  value="5"
                /><label for="estrella5">★</label>
                <input
                  type="radio"
                  name="estrella"
                  id="estrella4"
                  value="4"
                /><label for="estrella4">★</label>
                <input
                  type="radio"
                  name="estrella"
                  id="estrella3"
                  value="3"
                /><label for="estrella3">★</label>
                <input
                  type="radio"
                  name="estrella"
                  id="estrella2"
                  value="2"
                /><label for="estrella2">★</label>
                <input
                  type="radio"
                  name="estrella"
                  id="estrella1"
                  value="1"
                /><label for="estrella1">★</label>
              </div>
            </div>
          </div>

          <script>
            const modal = document.getElementById("modal");
            const estrellas = document.getElementById("estrellas");

            document.getElementById("abrirModal").onclick = () =>
              (modal.style.display = "flex");
            document.getElementById("cerrarModal").onclick = () =>
              (modal.style.display = "none");
            window.onclick = (e) => {
              if (e.target === modal) modal.style.display = "none";
            };

            // Ocultar modal al seleccionar una estrella
            estrellas.addEventListener("click", (e) => {
              if (e.target.tagName === "INPUT") {
                modal.style.display = "none";
                console.log("Calificación seleccionada:", e.target.value); // opcional
              }
            });
          </script>
        </ul>
      </div>

      <div class="footer-column">
        <h4>NUESTROS LOCALES</h4>
        <ul>
          <li>Av eden 115</li>
          <li>Av España 777</li>
          <li>Horarios:</li>
          <li>De 9:30 a 13:30</li>
          <li>De 17 a 21</li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>CONTACTOS</h4>
        <ul>
          <li>CamisetasCL@gmail.com</li>

          <li>3548-433100</li>

          <li>3548-406797</li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>MANTENETE AL DÍA</h4>
        <p>Seguinos es nuestras redes sociales</p>

        <div class="footer-images">
          <a href="#" class="footer-images">
            <img
              style="padding-left: 0px; width: 40px"
              src="imagenes/wsp ig.png"
              alt="logo wsp"
          /></a>
          <a href="#" class="footer-images">
            <img class="footer-images" src="imagenes/logo ig.png" alt="logo ig"
          /></a>
          <a href="#" class="footer-images"
            ><img
              class="footer-images"
              src="imagenes/tiktok logo.png"
              alt="logo tiktok"
          /></a>
          <a href="#" class="footer-images">
            <img class="footer-images" src="imagenes/x logo.png" alt="logo tw"
          /></a>
          <a href="#" class="footer-images">
            <img class="footer-images" src="imagenes/yt logo.png" alt="logo yt"
          /></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <ul>
        <li>Términos y Condiciones</li>
        <li>Política de privacidad</li>
      </ul>
      <p>©Camisetas Clasicas, 2025. Todos los derechos reservados</p>
    </div>
  </footer>

  
</html>
