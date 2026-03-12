<?php
$servidor = "localhost";   // Servidor donde está alojada la base de datos
$usuario = "root";         // Usuario de la base de datos
$password = "";            // Contraseña del usuario
$base_datos = "camisetascl"; // Nombre de la base de datos
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $fecha = $_POST['fecha_de_nacimiento'];
    $contrasena = $_POST['contrasena'];
    $rep_contrasena = $_POST['rep_contrasena'];

    // Validar campos vacíos
    if (empty($nombre) || empty($apellido) || empty($email) || empty($fecha) || empty($contrasena)) {
                echo'<script>
                window.location.href="Registro.html";
            alert("Usted tiene que rellenar los campos");
            </script>';
        exit;
    }
    // Validar contraseñas
    if ($contrasena !== $rep_contrasena) {
        echo "Las contraseñas no coinciden.";
        exit;
    }

    // Encriptar contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Insertar en la tabla
    $sql = "INSERT INTO registro (nombre, apellido, email, fecha_de_nacimiento, hash)
            VALUES ('$nombre', '$apellido', '$email', '$fecha', '$hash')";

    if ($conexion->query($sql) === TRUE) {
        echo'<script>
            alert("Usted se registro con exito");
            window.location.href="index.php";
            </script>';
    } else {
        echo "Error: " . $conexion->error;
    }
}

$conexion->close();
?>