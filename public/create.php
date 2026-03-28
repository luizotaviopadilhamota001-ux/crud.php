<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha crud</title>
</head>
<body>
   <h1>Formulario</h1>
    <form action="store.php" method="post">
              <label for="nome">Nome:</label>
              <input type="text" id="nome" name="nome" required><br><br>
    
              <label for="email">Email:</label>
              <input type="email" id="email" name="email" required><br><br>
    
              <input type="submit" value="Enviar">
 <nav>
     <a href="create.php">Adicionar Usuário</a> | 
     <a href="index.php">Ver Usuários</a>
</nav>
<hr>

    </form>




</body>
</html>