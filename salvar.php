<?php
include 'conexao.php';

$nome = $_POST['nome_candidato'];
$medico = $_POST['nome_medico'];
$cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
$tel = $_POST['telefone'];
$data = $_POST['data_exame'];

if(strlen($cpf) != 11){
    die("CPF inválido!");
}

$sql = "INSERT INTO remarcacoes 
(nome_candidato, nome_medico, cpf, telefone, data_exame)
VALUES ('$nome','$medico','$cpf','$tel','$data')";

$conn->query($sql);

header("Location: index.php");