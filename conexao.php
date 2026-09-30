<?php

$host     = getenv('DB_HOST')     ?: 'localhost';
$usuario  = getenv('DB_USER')     ?: 'root';
$senha    = getenv('DB_PASSWORD') ?: 'planner_pass';
$banco    = getenv('DB_NAME')     ?: 'bdplannerall';

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8");