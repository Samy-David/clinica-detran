<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Cadastrar Usuário</h2>

<form action="salvar_usuario.php" method="POST">
<input type="text" name="usuario" placeholder="Usuário" required>
<input type="password" name="senha" placeholder="Senha" required>

<button>Cadastrar</button>
</form>

<a href="login.php">Já tenho conta</a>

</div>

</body>
</html>