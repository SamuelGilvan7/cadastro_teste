<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro Simples</title>
</head>
<body>

  <h2>Cadastro de Aluno</h2>

  <form action="salvar.php" method="post">

    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="idade">Idade:</label><br>
    <input type="number" id="idade" name="idade" required><br><br>

    <button type="submit">Cadastrar</button>

  </form>

</body>
</html>