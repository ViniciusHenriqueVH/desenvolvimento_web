<html>

<head>
<title>Matrícula</title>

<?php include ('config.php'); ?>

</head>

<body>

<form action="cursa.php" method="post">

<table border="1">

<tr>
<td colspan="2">Matrícula de Alunos</td>
</tr>

<tr>
<td>Data:</td>
<td><input type="date" name="data"></td>
</tr>

<tr>
<td>Nota 1:</td>
<td><input type="text" name="nota1"></td>
</tr>

<tr>
<td>Nota 2:</td>
<td><input type="text" name="nota2"></td>
</tr>

<tr>
<td>Turma:</td>
<td><input type="text" name="turma"></td>
</tr>

<tr>
<td>Total Faltas:</td>
<td><input type="text" name="faltas"></td>
</tr>

<tr>
<td>Matrícula Aluno:</td>
<td><input type="text" name="matricula"></td>
</tr>

<tr>
<td>Código Disciplina:</td>
<td><input type="text" name="codigo"></td>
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
    $data = $_POST['data'];
    $nota1 = $_POST['nota1'];
    $nota2 = $_POST['nota2'];

    $turma = $_POST['turma'];
    $faltas = $_POST['faltas'];

    $matricula = $_POST['matricula'];
    $codigo = $_POST['codigo'];

    $verifica = mysqli_query($mysqli,

    "SELECT * FROM cursa
     WHERE turma='$turma'
     AND codigo='$codigo'");

    if(mysqli_num_rows($verifica) >= 9)
    {
        echo "Turma lotada!";
    }
    else
    {

        $sql = "INSERT INTO cursa
        (data_matricula,nota1,nota2,
        turma,total_faltas,
        matricula,codigo)

        VALUES

        ('$data','$nota1','$nota2',
        '$turma','$faltas',
        '$matricula','$codigo')";

        mysqli_query($mysqli, $sql);

        echo "Matrícula realizada!";
    }
}

?>

<br>

<a href="index.html">Home</a>

</body>
</html>