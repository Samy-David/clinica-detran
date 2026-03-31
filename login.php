<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<form action="verifica_login.php" method="POST">
<input type="text" name="usuario" placeholder="Usuário" required>
<input type="password" name="senha" placeholder="Senha" required>

<button>Entrar</button>
</form>

<a href="cadastro.php">Criar conta</a>

</div>

</body>
</html>