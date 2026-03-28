<?php

require_once "../config/conexao.php";

$sql = "SELECT * FROM usuarios";
$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <nav>
    <a href="create.php">Adicionar Usuário</a> | 
    <a href="index.php">Ver Usuários</a>
</nav>
<hr>

<h1>Usuários</h1>

<?php
while ($usuario = $resultado->fetch_assoc()) {
    echo $usuario['nome'] . " - " . $usuario['email'] . "<br>";
    echo "<a href='edit.php?id={$usuario['id']}'>Editar</a><br>";
    echo "<a href='delete.php?id={$usuario['id']}'>Deletar</a><br>";
}
?>

</body>
</html>