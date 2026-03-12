<?php
session_start();

if(isset($_SESSION["email"])){
  
  $flag_login =true;
}
else{
$flag_login =false;
}




?>

<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Camiseta Manchester 1991</title>
    <link rel="stylesheet" href="remera.css" />
  </head>
  <body>
          <script src="index.js"></script>
    <div id="arribacabeza">
      <a href="Registro.html"> <button class="botones">Mi cuenta</button></a>

      <button class="botones">Contactanos</button>
    </div>
    <header>
      <div>
        <button style="background-color: #000000; border: none">
          <a href="INDEX.HTML">
            <img id="logo" src="imagenes/123.png" alt="" />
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

    <div style="margin-top: 100px">
      <div class="producto">
        <div class="galeria">
          <div class="miniaturas">
            <img
              src="imagenes/remera del milan (2006-2007).jpg"
              alt="miniatura"
              class="thumb"
            />
            <img
              src="imagenes/remera del milan (2006-2007)(ATRAS).jpg"
              alt="miniatura"
              class="thumb"
            />
            <img
              src="imagenes/Remera del milan1 (2006-2007) (COSTADO).jpg"
              alt="miniatura"
              class="thumb"
            />
          </div>
          <div class="imagen-principal">
            <img
              id="main-image"
              src="imagenes/remera del milan (2006-2007).jpg"
              alt="camiseta principal"
            />
          </div>
        </div>

        <div class="detalle">
          <p class="precio">Camiseta del AC Milan 2006-2007</p>
          <p class="precio">$54.999,00</p>
          <p class="cuotas">12 cuotas de $4.600,00</p>

          <p class="texto">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry. Lorem Ipsum has been the industry's standard dummy text
            ever since the 1500s, when an unknown printer took a galley of type
            and scrambled it to make a type specimen book.
          </p>

          <div class="talles">
            <p><strong>Talle:</strong></p>
             <div class="botones-talle">
    <input id="talle1" type="radio" name="talle1" class="talle" value="S">S</input>
 <input  id="talle2" type="radio" name="talle1"  class="talle" value="M">M</input>
   <input id="talle3" type="radio" name="talle1" class="talle" value="L">L</input>
 <input id="talle4"  type="radio"  name="talle1"  class="talle" value="XL">XL</input>
  <input id="talle5" type="radio" name="talle1" class="talle" value="XXL">XXL</input>

  </div>
  
</div>

<button class="agregar" onclick="agregarAlCarrito()">Agregar al carrito</button>

<div id="overlay" class="overlay">
  <div class="cuadro">
    <span id="mensaje" style="color:black;font-family:trebuchet"></span><br><br>
    <button class="agregar" onclick="cerrar()">Cerrar</button>
  </div>
</div>

<style>
  .overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    display: none;
    justify-content: center;
    align-items: center;
  }
  .cuadro {
    background-color: #cfcaca;
    padding: 20px;
    border-radius: 10px;
    min-width: 250px;
    text-align: center;
  }
  .talle.selected { background-color: lightgreen; }
</style>

<script>
  const botones = document.querySelectorAll('.talle');
  let talleSeleccionado = false;

  botones.forEach(boton => {
    boton.addEventListener('click', () => {
      botones.forEach(b => b.classList.remove('selected'));
      boton.classList.add('selected');
      talleSeleccionado = true;
    });
  });

  function agregarAlCarrito() {
    const estaLogueado = <?php echo $flag_login ? 'true' : 'false'; ?>;
    const mensaje = document.getElementById('mensaje');
    const overlay = document.getElementById('overlay');

    if (!estaLogueado) {
      mensaje.innerText = 'Debes iniciar sesión para agregar al carrito.';
    } else if (!talleSeleccionado) {
      mensaje.innerText = 'Debe seleccionar el talle de su remera.';
    } else {
      mensaje.innerText = 'Su compra fue agregada al carrito correctamente.';
    }

    overlay.style.display = 'flex';
  }

  function cerrar() {
    document.getElementById('overlay').style.display = 'none';
  }
</script>






    </div>

    

  </div>
</div>
    <script>
      const miniaturas = document.querySelectorAll(".thumb");
      const mainImage = document.getElementById("main-image");

      miniaturas.forEach((img) => {
        img.addEventListener("click", () => {
          mainImage.src = img.src;
          miniaturas.forEach((min) => min.classList.remove("selected"));
          img.classList.add("selected");
        });
      });

      miniaturas[0].classList.add("selected");
    </script>

    <div class="titi">Productos Similares</div>

    <div class="product-grid">
      <div class="product-card">
        <img
          src="imagenes/remera del barca 2009.jpg"
          alt="Camiseta barca 2009"
        />
        <p class="title">Camiseta del FC Barcelona 2009</p>
        <p class="price">$54.999,00</p>
        <a href="remera2.html">
          <button class="botoncomprar">Comprar</button>
        </a>
      </div>

      <div class="product-grid">
        <div class="product-card">
          <img
            src="imagenes/remera alemania 1994.jpg"
            alt="Camiseta barca 2009"
          />
          <p class="title">Camiseta de Alemania 1994</p>
          <p class="price">$54.999,00</p>
          <a href="remera.html">
            <button class="botoncomprar">Comprar</button>
          </a>
        </div>

        <div class="product-card">
          <img
            src="imagenes/remera arg (2010).jpeg"
            alt="Camiseta Argentina 2010"
          />
          <p class="title">Camiseta Argentina 2010</p>
          <p class="price">$54.999,00</p>
          <a href="remera4.html">
            <button class="botoncomprar">Comprar</button>
          </a>
        </div>
        <div class="product-card">
          <img
            src="imagenes/remera del liverpool 2007.jpg"
            alt="Camiseta Liverpool 2007"
          />
          <p class="title">Camiseta del Liverpool 2007</p>
          <p class="price">$54.999,00</p>
          <a href="remera5.html">
            <button class="botoncomprar">Comprar</button>
          </a>
        </div>
      </div>
    </div>
  </body>

  <footer class="footer">
    <div class="footer-columns">
      <div class="footer-column">
        <h4>CATEGORIAS</h4>
        <ul>
          <a
            href="INDEX.HTML"
            style="
              text-decoration: none;
              color: white;
              font-family: 'Trebuchet MS';
              font-size: 15px;
            "
          >
            <li>Inicio</li></a
          >
          <a
            href="Registro.html"
            style="
              text-decoration: none;
              color: white;
              font-family: 'Trebuchet MS';
              font-size: 15px;
            "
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
