<?php
require_once "conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Menu - Sistema Escola</title>
</head>
<body>
    <h2>Menu Principal</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Operação</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Cadastrar aluno</td>
                <td><a href="cadastrar.html">Abrir formulário</a></td>
            </tr>
            <tr>
                <td>Listar alunos</td>
                <td><a href="listar.php">Ver tabela</a></td>
            </tr>
            <tr>
                <td>Atualizar aluno</td>
                <td><a href="atualizar.html">Abrir formulário</a></td>
            </tr>
            <tr>
                <td>Excluir aluno</td>
                <td><a href="excluir.html">Abrir formulário</a></td>
            </tr>
        </tbody>
    </table>
</body>
</html>