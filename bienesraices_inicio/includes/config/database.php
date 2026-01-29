<?php

function conectarDB() : mysqli {
    $db = new mysqli('localhost', 'root', 'root', 'bienesraices_crud');

    if($db->connect_error) {
        echo 'Error: No se pudo conectar a la base de datos - ' . $db->connect_error;
        exit;
    }
    return $db;
}