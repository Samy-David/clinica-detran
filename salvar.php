<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conexao.php';

function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);

    if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

$nome_candidato = $_POST['nome_candidato'];
$nome_medico = $_POST['nome_medico'];
$cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
$telefone = $_POST['telefone'];
$data = $_POST['data_exame'];

if(empty($nome_candidato) || empty($nome_medico) || empty($cpf) || empty($data)){
    die("Preencha os campos obrigatórios!");
}

if(strlen($cpf) != 11){
    die("CPF deve ter 11 dígitos!");
}

if(!validarCPF($cpf)){
    die("CPF inválido!");
}

$sql = "INSERT INTO remarcacoes 
(nome_medico, nome_candidato, cpf, telefone, data_exame)
VALUES ('$nome_medico','$nome_candidato','$cpf','$telefone','$data')";

if(!$conn->query($sql)){
    die("Erro no banco: " . $conn->error);
}

header("Location: index.php");
exit();
?>