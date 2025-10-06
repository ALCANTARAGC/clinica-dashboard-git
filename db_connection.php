<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "clinica_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexión exitosa a la base de datos.";
} catch(PDOException $e) {
    echo "❌ Error en la conexión: " . $e->getMessage();
}
?>
