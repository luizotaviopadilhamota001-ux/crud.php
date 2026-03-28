<?php
require_once "../config/conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = $conexao->query($sql);

$usuario = $resultado->fetch_assoc();
?>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

    Nome:
    <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>"><br>

    Email:
    <input type="text" name="email" value="<?php echo $usuario['email']; ?>"><br>

    <button type="submit">Atualizar</button>
</form>