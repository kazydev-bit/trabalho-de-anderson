<?php
// Conexão com o MySQL via PDO (sem ORM)
$host = 'localhost';
$base = 'meusistema';
$user = 'meusistema_user';
$pass = 'Senha@123';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Erro ao conectar ao banco de dados: ' . htmlspecialchars($e->getMessage()));
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
