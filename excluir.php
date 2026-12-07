<?php

require_once "conexao.php";

$id = $_POST['id'];

$sql = "DELETE FROM alunos
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

echo "Aluno excluído com sucesso!<br><br>";
echo '<a href="index.html">Voltar ao menu</a>';

?>