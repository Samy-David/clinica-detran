<?php
include 'conexao.php';
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM remarcacoes WHERE id=$id");
$row = $result->fetch_assoc();
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Editar</h2>

<form action="atualizar.php" method="POST">
<input type="hidden" name="id" value="<?=$row['id']?>">

<input type="text" name="nome_candidato" value="<?=$row['nome_candidato']?>" required>
<input type="text" name="nome_medico" value="<?=$row['nome_medico']?>" required>
<input type="text" name="cpf" value="<?=$row['cpf']?>" required>
<input type="date" name="data_exame" value="<?=$row['data_exame']?>" required>

<button>Atualizar</button>
</form>

</div>