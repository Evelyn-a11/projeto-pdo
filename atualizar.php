<?php

require_once "conexao.php";

$id = $_POST['id'];
$novoEmail = $_POST['email'];

$sql = "UPDATE alunos
        SET email = :email
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':email' => $novoEmail,
    ':id'    => $id
]);

echo "Cadastro atualizado com sucesso!<br><br>";
echo '<a href="index.html">Voltar ao menu</a>';

?>