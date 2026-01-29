<?php

// Importar la Conexion

// Incluye el Header
require 'includes/app.php';

$db = conectarDB();


// Crear un e-mail y password

$email = 'correo@correo.com';
$password = '123456';

$passwordHash = password_hash($password, PASSWORD_DEFAULT);


// Query para crear el usuario

$query = "INSERT INTO usuarios (email, password) VALUES ('$email', '$passwordHash');";

// echo $query;


// Insertar en la base de datos

mysqli_query($db, $query);

?>