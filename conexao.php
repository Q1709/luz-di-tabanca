<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$servidor = "127.0.0.1";
$baseDados = "luz_di_tabanca";
$utilizador = "root";
$palavraPasse = ""; // Altera caso o teu MySQL tenha palavra-passe
$charset = "utf8mb4";

$dsn = "mysql:host={$servidor};dbname={$baseDados};charset={$charset}";
$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $utilizador, $palavraPasse, $opcoes);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "erro" => "Erro na ligação ao MySQL: " . $e->getMessage()
    ]);
    exit;
}