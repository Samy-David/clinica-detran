<?php
include 'conexao.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM remarcacoes WHERE id=$id");
$dado = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Editar</h2>

<form action="atualizar.php" method="POST">

<input type="hidden" name="id" value="<?php echo $dado['id']; ?>">

<input type="text" name="nome_candidato" value="<?php echo $dado['nome_candidato']; ?>">
<input type="text" name="nome_medico" value="<?php echo $dado['nome_medico']; ?>">
<input type="text" name="cpf" value="<?php echo $dado['cpf']; ?>">
<input type="date" name="data_exame" value="<?php echo $dado['data_exame']; ?>">

<button>Atualizar</button>

</form>
</div>

</body>
</html>