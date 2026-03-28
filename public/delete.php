<?php
require_once "../config/conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    echo "Deletado com sucesso!";
} else {
    echo "Erro: " . $conexao->error;
}