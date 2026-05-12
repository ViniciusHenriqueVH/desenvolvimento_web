<html>

<head>
<title>Cadastro de Disciplinas</title>

<?php include ('config.php'); ?>

</head>

<body>

<form action="disciplina.php" method="post">

<table border="1">

<tr>
<td colspan="2">Cadastro de Disciplinas</td>
</tr>

<tr>
<td>Nome:</td>
<td><input type="text" name="nome"></td>
</tr>

<tr>
<td>Total Aulas:</td>
<td><input type="text" name="aulas"></td>
</tr>

<tr>
<td colspan="2">
<input type="submit" value="Gravar" name="botao">
</td>
</tr>

</table>

</form>

<?php

if (@$_POST['botao'] == "Gravar")
{
    $nome = $_POST['nome'];
    $aulas = $_POST['aulas'];

    $sql = "INSERT INTO disciplina(nomed,total_aulas)
            VALUES ('$nome','$aulas')";

    mysqli_query($mysqli, $sql);
}

?>

<br>

<a href="index.html">Home</a>

</body>
</html>