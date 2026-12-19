
<?php

$host = "localhost";
$banco = "cadastro_cliente";
$usuario = "root";
$senhaBanco = "";

$pdo = new PDO(
    "mysql:host=$host;dbname=$banco;charset=utf8mb4",
    $usuario,
    $senhaBanco
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);