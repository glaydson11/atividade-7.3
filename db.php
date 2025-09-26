<?php
// Configurações Padrão do MySQL no Laragon
$host = "localhost";
$user = "root";
$pass = ""; // Geralmente a senha é vazia no ambiente Laragon/local
$db   = "agenda"; // Substitua pelo nome real do seu banco de dados

// Tenta a conexão com o banco de dados
$conn = mysqli_connect($host, $user, $pass, $db);

// Verifica se a conexão falhou
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Configura o charset para acentuação correta
mysqli_set_charset($conn, "utf8mb4");

// O objeto de conexão $conn pode agora ser usado em outros scripts (via require ou include)

?>