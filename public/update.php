<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);



require_once "../config/conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];

$sql = "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    echo "Atualizado com sucesso!";
} else {
    echo "Erro: " . $conexao->error;
}