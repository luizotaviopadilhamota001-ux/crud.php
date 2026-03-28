<?php

$host = "localhost";
$user = "root";
$pass = "992345223";
$db = "crud_php";

$conexao = new mysqli($host, $user, $pass, $db);

if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}