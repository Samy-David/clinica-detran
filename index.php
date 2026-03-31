<?php
session_start();

if(!isset($_SESSION['logado'])){
    header("Location: login.php");
    exit();
}

include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clínica Detran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Clínica Detran</h1>
    <div>
        <?php echo $_SESSION['usuario']; ?> | 
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container-flex">

    <div class="form-box">
        <h2>Cadastro de Remarcação</h2>

        <form action="salvar.php" method="POST">
            <input type="text" name="nome_candidato" placeholder="Nome do Candidato" required>

            <input type="text" name="nome_medico" placeholder="Nome do Médico" required>

            <input type="text" name="cpf" id="cpf" maxlength="14" inputmode="numeric" placeholder="CPF" required>

            <input type="text" name="telefone" placeholder="Telefone">

            <input type="date" name="data_exame" required>

            <button type="submit">Salvar</button>
        </form>
    </div>

    <div class="list-box">
        <h2>Registros</h2>

        <?php
        $result = $conn->query("SELECT * FROM remarcacoes ORDER BY data_exame ASC");

        while($row = $result->fetch_assoc()){
            echo "<div class='card'>";
            echo "<strong>".$row['nome_candidato']."</strong><br>";
            echo "Médico: ".$row['nome_medico']."<br>";
            echo "CPF: ".$row['cpf']."<br>";
            echo "Data: ".$row['data_exame']."<br><br>";

            echo "<a href='editar.php?id=".$row['id']."'>Editar</a> | ";
            echo "<a href='excluir.php?id=".$row['id']."' class='delete'>Excluir</a>";

            echo "</div>";
        }
        ?>
    </div>

</div>

<script src="script.js"></script>

</body>
</html>