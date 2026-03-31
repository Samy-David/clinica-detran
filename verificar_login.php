<?php
session_start();

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

if($usuario == "admin" && $senha == "123"){
    $_SESSION['logado'] = true;
    $_SESSION['usuario'] = $usuario;
    header("Location: index.php");
}else{
    echo "Login inválido";
}