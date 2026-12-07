<?php

require_once "conexao.php";

$nome  = $_POST['nome'];
$email = $_POST['email'];
$idade = $_POST['idade'];

$sql = "INSERT INTO alunos (nome, email, idade)
        VALUES (:nome, :email, :idade)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nome'  => $nome,
    ':email' => $email,
    ':idade' => $idade
]);

echo "Aluno cadastrado com sucesso!<br><br>";
echo '<a href="index.html">Voltar ao menu</a>';

?>