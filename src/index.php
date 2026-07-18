<?php
// Configuración de conexión usando los nombres de servicio de Docker
$host = 'db'; 
$user = 'root';
$pass = 'password';
$db = 'test_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "<h1>Hola Mundo</h1>";
echo "<p>Conexión a la base de datos establecida correctamente.</p>";
?>