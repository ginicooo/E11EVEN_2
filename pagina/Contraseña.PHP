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
    <link rel="stylesheet" href="Contraseña.css" />
  </head>
  
 
<body>
<script src="contra.js"></script>

   
  <div class="fondo">
  

<div id="arribacabeza">
      <a href="Registro.html"> <button class="botones" >Mi Cuenta</button></a>

     <a href="contacto.html"> <button class="botones">Contactanos</button></a>
    </div>
    <header>
     <div><a href="index.php">
        <button style="background-color: #000000; border: none">
          
            <img id="logo" src="imagenes/123.png" alt="" />
          </a>
        </button>
      </div>

     

 
    </header>



  <div class="form-container">
	<p class="title">Restablecer Contraseña</p>
	<form class="form">
		<div class="input-group">
			<label for="username">Ingrese su nueva contraseña</label>
				<input type="password" id="clave" placeholder="Escribe tu clave">

      <div id="mostrarcontra">
  <button id="toggleBtn" type="button" onclick="verClave(event)">SI</button>  
<LABEL id="labdecontra">Desea Mostrar su contraseña</LABEL>
</div>

		</div>
		<div class="input-group">
			<label for="password"> Confirmar Contraseña</label>
				<input type="password" id="contra" placeholder="Escribe tu clave">


			<div id="mostrarcontra">
  <button id="toggleBoton" type="button" onclick="verContra(event)">SI</button>  
<LABEL id="labdecontra">Desea Mostrar su contraseña</LABEL>


</div>
		</div>
   
		<button class="sign">  
      <a href="INICIODESESION.html" style="color: black;   text-decoration:none;"> Ir a Iniciar sesion
    </button>
  </a>
	</form>

	
	<p class="signup">No tenes cuenta?
		<a rel="noopener noreferrer" href="Registro.html" class="">Registrarse</a>
	</p>



</div>


</body>


</html>