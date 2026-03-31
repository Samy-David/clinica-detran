<?php
include 'conexao.php';

$id = $_POST['id'];
$nome = $_POST['nome_candidato'];
$medico = $_POST['nome_medico'];
$cpf = $_POST['cpf'];
$data = $_POST['data_exame'];

$conn->query("UPDATE remarcacoes SET 
nome_candidato='$nome',
nome_medico='$medico',
cpf='$cpf',
data_exame='$data'
WHERE id=$id");

header("Location: index.php");