<?php
require_once "Usuario.class.php";
$u = new Usuario();

if($u->conecta()){
    $lista = $u->listarUsuarios(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuários</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Código</th>
            <th>Nome</th>
            <th>Email</th>
            <th colspan="2">Ações</th>
        </tr>
        <?php foreach($lista as $item): ?>
        <tr>
            <td><?php echo $item['id']; ?></td>
            <td><?php echo $item['nome']; ?></td>
            <td><?php echo $item['email']; ?></td>
            <td><a href="editar.php?id=<?php echo $item['id']; ?>">Editar</a></td>
            <td><a href="excluir.php?id=<?php echo $item['id']; ?>">Excluir</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

<?php 
} else {
    echo "Erro ao conectar ao banco.";
}
?>