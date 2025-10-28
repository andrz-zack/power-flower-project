<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "project2";

// Crear conexión
$conn = new mysqli($host, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Función para limpiar datos de entrada
function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>