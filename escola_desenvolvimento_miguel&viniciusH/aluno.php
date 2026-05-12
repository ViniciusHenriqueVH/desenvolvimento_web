<html>

<head>
<title>Cadastro de Alunos</title>

<?php include ('config.php'); ?>

</head>

<body>

<form action="aluno.php" method="post">

<table border="1">

<tr>
<td colspan="2">Cadastro de Alunos</td>
</tr>

<tr>
<td>Nome:</td>
<td><input type="text" name="nome"></td>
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

    $sql = "INSERT INTO aluno(nomea)
            VALUES ('$nome')";

    mysqli_query($mysqli, $sql);
}

?>

<br>

<a href="index.html">Home</a>

</body>
</html>