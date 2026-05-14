<?php

require_once "Usuario.class.php";
$u = new Usuario();

if (isset($_POST['btnCadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if ($u->conecta()) {
        if ($u->inserirUsuario($nome, $email, $senha)) {
            echo "<script>alert('Usuário cadastrado com sucesso!');</script>";
        } else {
            echo "<script>alert('Erro ao inserir no banco.');</script>";
        }
    } else {
        echo "Erro: Não foi possível conectar ao banco de dados.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { width: 300px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        input { width: 93%; padding: 8px; margin: 10px 0; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
    <h2>Formulário de Cadastro</h2>
    <form method="POST">
        <label>Nome Completo:</label>
        <input type="text" name="nome" required>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <button type="submit" name="btnCadastrar">Cadastrar Agora</button>
    </form>
    <br>
    <a href="index.php">Voltar para a Tabela</a>
</body>
</html>