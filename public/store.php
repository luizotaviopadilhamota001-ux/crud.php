<?php

// A conexao com o banco de dados
require_once "../config/conexao.php";

// Pega os dados do form
$nome = $_POST['nome'];
$email = $_POST['email'];

// SQL para inserir os dados
$sql = "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')";

// executa o codigo SQL
if ($conexao->query($sql) === TRUE) {
    echo "Usuário cadastrado com sucesso!";
} else {
    echo "Erro: " . $conexao->error;
}