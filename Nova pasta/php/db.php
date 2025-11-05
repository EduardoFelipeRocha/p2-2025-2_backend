<?php

$servername = "db";
$username = "user";
$password = "user_password";
$dbname = "user_db";

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica se há erro de conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
