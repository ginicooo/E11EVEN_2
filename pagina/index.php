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
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tienda Online</title>

    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
<script src="index.js"></script>


  <?php if ($flag_login): ?>

  
    <div id="arribacabeza">
   <a href="contacto.PHP">  <button class="botones">Contactanos</button></a>

  <button class="botones" onclick="toggleMenu()">Mi cuenta</button>
<div id="menues" style="display:none; height: 60px; ">
   <a href="usuario.html">  <button class="botones2">Mis datos</button></a>
  <p>

  </p>
  <a href="logout.php">  <button class="botones2">cerrar sesion</button></a>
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

    <?php endif; ?>





    <?php if (!$flag_login ): ?>

  
    <div id="arribacabeza">
   <a href="contacto.PHP">  <button class="botones">Contactanos</button></a>

  <button class="botones" onclick="toggleMenu()">Mi cuenta</button>
<div id="menues" style="display:none; height: 60px; ">
   <a href="iniciodesesion.html">  <button class="botones2">Inicio de sesion</button></a>
  <p>

  </p>
  <a href="registro.html">  <button class="botones2">Registro</button></a>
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

    <?php endif; ?>

      

  <div class="slider-frame">
      <ul style="height: 30%;">
        <li><img src="imagenes/CARRUSEL RMADRID.jpg" alt="" / height="500px"></li>
        <li><img src="imagenes/final.png" alt="" / height="500px"></li>
        <li><img src="imagenes/carrusel juve.jpg" alt="" / height="500px"></li>
        <li><img src="imagenes/cPUMA.jpg" alt="" / height="500px"></li>
      </ul>
    </div>



<div id="titulo1">
Selecciones nacionales
</div>
  <a href="todoselec.html" >
  <img  class="botonimagen" src="imagenes/toda las selecciones.jpg"  >
</a>

  <a href="arg.html" >
  <img  class="botonimagen" src="imagenes/ARGENTINA IMAGEN.jpg"  >
</a>



  <a href="francia.html" >
  <img  class="botonimagen" src="imagenes/FRANCIA IMAGEN.jpg"  >
</a>



  <a href="brasil.html" >
  <img  class="botonimagen" src="imagenes/BRASIL IMAGEN.jpg"  >
</a>



  <a href="alem.html" >
  <img  class="botonimagen" src="imagenes/ALEMANIA IMAGEN.jpg"  >
</a>


<div id="titulo2">
Grandes de Europa
</div>


  <a href="todoequipos.html" >
  <img  class="botonimagen" src="imagenes/todos los equipo.jpg"  >
</a>


  <a href="liverpool.html" >
  <img  class="botonimagen" src="imagenes/LIVERPOOL IMAGEN.jpg"  >
</a>

 

  <a href="barca.html" >
  <img  class="botonimagen" src="imagenes/BARCELONA IMAGEN.jpg"  >
</a>
<a href="rmadrid.html" >
  <img  class="botonimagen" src="imagenes/REAL MADRID IMAGEN.jpg"  >
</a>


  <a href="milan.html" >
  <img  class="botonimagen" src="imagenes/milan imagen.jpg"  >
</a>

<div id="titulo1">
<center>Ofertas disponibles</center>

</div>


<div class="product-grid">
  <div class="product-card">
    <img src="imagenes/remera del barca 2009.jpg" alt="Camiseta barca 2009">
    <p class="title"> Camiseta del FC Barcelona 2009</p>
    <p class="price">$52.000</p>
   <a href="remera2.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
 
  <div class="product-card">
   <img src="imagenes/remera del milan (2006-2007).jpg" alt="Camiseta Milan 2006-2007">
    <p class="title"> Camiseta del AC Milan 2007</p>
    <p class="price">$50.000</p>
     <a href="remera3.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
  <div class="product-card">
     <img src="imagenes/remera arg (2010).jpeg" alt="Camiseta Argentina 2010">
    <p class="title"> Camiseta Argentina 2010</p>
    <p class="price">$60.000</p>
 <a href="arg3.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
    <div class="product-card">
     <img src="imagenes/remera del liverpool 2007.jpg" alt="Camiseta Liverpool 2007">
    <p class="title">Camiseta del Liverpool 2007</p>
    <p class="price">$55.000</p>
 <a href="liv3.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
  
</div>

</div>


<div class="product-grid">
  <div class="product-card">
    <img src="https://acdn-us.mitiendanube.com/stores/002/872/034/products/gg-16b6072627aa82f18e17102706334880-1024-1024.png" alt="Camiseta Argentina 2006">
    <p class="title"> Camiseta de Brasil 2004</p>
    <p class="price">$70.000</p>
   <a href="br4.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
 
 <div class="product-card">
     <img src="imagenes/remera arg suplente (2006).jpg" alt="Camiseta Argentina 2006">
    <p class="title"> Camiseta Argentina 2006 </p>
    <p class="price">$70.000</p>
 <a href="arg2.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>

  <div class="product-card">
   <img src="imagenes/remera arsenal 2005-6.jpg" alt="Camiseta Arsenal 2006">
    <p class="title">Camiseta del Arsenal 2006</p>
    <p class="price">$52.900</p>
     <a href="remera8.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
 
    <div class="product-card">
     <img src="imagenes/remera alemania 1994.jpg" alt="Camiseta Alemania 1994">
    <p class="title">Camiseta de Alemania 1994</p>
    <p class="price">$54.999,00</p>
 <a href="remera.php">
   <button class="botoncomprar">
      Comprar
    </button> 
    </a> 
  </div>
  
</div>


<center>
  <a href="todaslasremeras.html">
<button id="botonvermas">
  Ver Más
</button>
</a>
</center>


  




<footer class="footer">
    <div class="footer-columns">
      <div class="footer-column">
        <h4>CATEGORIAS</h4>
        <ul>
        <a href="#" style="color: white; font-family: 'Trebuchet MS'; font-size: 15px;">  <li>Inicio</li></a>
        <a href="Registro.html" style="color: white; font-family: 'Trebuchet MS';font-size: 15px;">  <li>Registro</li></a>
       <button id="abrirModal" style="padding: 0; border: none; background-color: #111; color: white; font-family: 'Trebuchet MS';font-size: 15px;">Calificar nuestra pagina</button>

  <div class="modal" id="modal">
    <div class="modal-contenido">
      <span id="cerrarModal" class="cerrar">&times;</span>
      <h2 style="color: black;">Calificá tu experiencia</h2>
      <div class="estrellas" id="estrellas">
        <input type="radio" name="estrella" id="estrella5" value="5"><label for="estrella5">★</label>
        <input type="radio" name="estrella" id="estrella4" value="4"><label for="estrella4">★</label>
        <input type="radio" name="estrella" id="estrella3" value="3"><label for="estrella3">★</label>
        <input type="radio" name="estrella" id="estrella2" value="2"><label for="estrella2">★</label>
        <input type="radio" name="estrella" id="estrella1" value="1"><label for="estrella1">★</label>
      </div>
    </div>
  </div>

  <script>
    const modal = document.getElementById("modal");
    const estrellas = document.getElementById("estrellas");

    document.getElementById("abrirModal").onclick = () => modal.style.display = "flex";
    document.getElementById("cerrarModal").onclick = () => modal.style.display = "none";
    window.onclick = e => { if (e.target === modal) modal.style.display = "none"; };

    // Ocultar modal al seleccionar una estrella
    estrellas.addEventListener("click", e => {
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
          <li >CamisetasCL@gmail.com</li>
   
          <li>3548-433100</li>

          <li>3548-406797</li>
          
        </ul>
      </div>

      <div class="footer-column">
        <h4>MANTENETE AL DÍA</h4>
        <p>Seguinos es nuestras redes sociales</p>
       
 
         
       
        <div class="footer-images">
        <a href="#" class="footer-images">  <img style="padding-left: 0px; width:40px ;" src="imagenes/wsp ig.png" alt="logo wsp"></a>
      <a href="#" class="footer-images">    <img class="footer-images" src="imagenes/logo ig.png" alt="logo ig"></a>
          <a href="#" class="footer-images"><img class="footer-images" src="imagenes/tiktok logo.png" alt="logo tiktok"></a>
         <a href="#" class="footer-images">    <img class="footer-images" src="imagenes/x logo.png" alt="logo tw"></a>
          <a href="#" class="footer-images"> <img class="footer-images" src="imagenes/yt logo.png" alt="logo yt"></a>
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




 



