<?php
include 'conexao.php';

$id = $_POST['id'];

$conn->query("UPDATE remarcacoes SET 
nome_candidato='{$_POST['nome_candidato']}',
nome_medico='{$_POST['nome_medico']}',
cpf='{$_POST['cpf']}',
data_exame='{$_POST['data_exame']}'
WHERE id=$id");

header("Location: index.php");
?>