<?php
include 'conexao.php';

$usuario = $_POST['usuario'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    die("Usuário já existe!");
}

$conn->query("INSERT INTO usuarios (usuario, senha) VALUES ('$usuario','$senha')");

header("Location: login.php");
?>