<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro com JSON</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h2>Cadastro de Usuários (JSON)</h2>

  <form action="salvar.php" method="post">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <button type="submit">Cadastrar</button>
  </form>

  <hr>

  <h3>Usuários cadastrados:</h3>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $arquivo = 'usuarios.json';

        if (file_exists($arquivo)) {
            $conteudoJson = file_get_contents($arquivo);
            $dados = json_decode($conteudoJson, true);

            if ($dados && count($dados) > 0) {
                foreach ($dados as $indice => $usuario) {
                    echo "<tr>
                            <td>" . ($indice + 1) . "</td>
                            <td>" . htmlspecialchars($usuario['nome']) . "</td>
                            <td>" . htmlspecialchars($usuario['email']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
        }
      ?>
    </tbody>
  </table>

</body>
</html>
