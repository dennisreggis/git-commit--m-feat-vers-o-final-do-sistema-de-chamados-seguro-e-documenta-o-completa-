<?php
// config/database.php
$host = 'localhost';
$dbname = 'sistema_chamados';
$user = 'root'; // Ajuste conforme seu ambiente
$pass = '';     // Ajuste conforme seu ambiente

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Configura o PDO para lançar exceções em caso de erro (RS04)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Previne que o PDO emule os prepared statements
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Erro de conexão com o banco de dados. Contate o administrador.");
}
?>