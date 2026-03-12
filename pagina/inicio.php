<?php
$servidor = "localhost";   // Servidor donde está alojada la base de datos
$usuario = "root";         // Usuario de la base de datos
$password = "";            // Contraseña del usuario
$base_datos = "camisetascl"; // Nombre de la base de datos
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

session_start();

$email = trim($_POST['email']);
$contrasena = $_POST['contrasena'];

/*En PHP, $stmt hace referencia a un objeto de declaración preparada (Prepared Statement) cuando trabajas con bases de datos mediante MySQLi o PDO. Se usa principalmente para ejecutar consultas SQL de manera más segura y eficiente, especialmente cuando se manejan entradas de usuarios, ya que ayuda a prevenir ataques de inyección SQL.*/
// Preparar la consulta
$stmt = $conexion->prepare("SELECT hash FROM registro WHERE email = ?");

// Vincular el parámetro (email)
$stmt->bind_param("s", $email);

// Ejecutar la consulta
$stmt->execute(); 

// Va a guardar el resultado de la busqueda en la DB en $password_hash_db
$stmt->bind_result($password_hash_db);

// Obtener el resultado, La función $stmt->fetch() en PHP se utiliza para recuperar el siguiente resultado de una consulta ejecutada con una declaración preparada (Prepared Statement). Después de vincular variables con bind_result(), fetch() asigna los valores de la fila actual del conjunto de resultados a esas variables.

    // Validar campos vacíos
    if (empty($email) || empty($contrasena)) {
                echo'<script>
                window.location.href="Registro.html";
            alert("Usted tiene que rellenar los campos");
            </script>';
        exit;
    }

if ($stmt->fetch()) {
    // password_verify() toma la contraseña ingresada y el hash almacenado y verifica si el hash de la contraseña ingresada coincide con el hash almacenado.
    if (password_verify($contrasena, $password_hash_db)) {
        header("Location: index.php");
        $_SESSION["email"] = $email;
        exit; // detenemos el script
    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "<script type='text/javascript'>alert('Usuario No Encontrado');
        window.location.href = 'InicioDeSesion.html';</script>";
}

// Cerrar la declaración
$stmt->close();
//cerramos la conexion a la base de datos
$conexion->close();
?>