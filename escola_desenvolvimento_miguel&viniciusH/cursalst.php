<html>

<head>
<title>Relatório</title>

<?php include ('config.php'); ?>

</head>

<body>

<h2>Relatório de Alunos</h2>

<table border="1" width="100%">

<tr>

<th>Aluno</th>
<th>Disciplina</th>
<th>Turma</th>
<th>Total Aulas</th>
<th>Faltas</th>
<th>% Faltas</th>
<th>Nota 1</th>
<th>Nota 2</th>
<th>Média</th>
<th>Status</th>

</tr>

<?php

$query = "

SELECT

nomea,
nomed,
turma,
total_aulas,
total_faltas,
nota1,
nota2

FROM aluno

INNER JOIN cursa
ON aluno.matricula = cursa.matricula

INNER JOIN disciplina
ON disciplina.codigo = cursa.codigo

";

$result = mysqli_query($mysqli, $query);

while($dados = mysqli_fetch_array($result))
{

    $media =
    ($dados['nota1'] + $dados['nota2']) / 2;

    $percentual =
    ($dados['total_faltas'] * 100)
    / $dados['total_aulas'];

    if($percentual > 25)
    {
        $status = "Reprovado por Falta";
    }
    else if($media >= 7)
    {
        $status = "Aprovado";
    }
    else if($media >= 4)
    {
        $status = "Recuperação";
    }
    else
    {
        $status = "Reprovado";
    }

?>

<tr>

<td><?php echo $dados['nomea']; ?></td>

<td><?php echo $dados['nomed']; ?></td>

<td><?php echo $dados['turma']; ?></td>

<td><?php echo $dados['total_aulas']; ?></td>

<td><?php echo $dados['total_faltas']; ?></td>

<td><?php echo number_format($percentual,0); ?>%</td>

<td><?php echo $dados['nota1']; ?></td>

<td><?php echo $dados['nota2']; ?></td>

<td><?php echo number_format($media,1); ?></td>

<td><?php echo $status; ?></td>

</tr>

<?php
}
?>

</table>

<br>

<a href="index.html">Home</a>

</body>
</html>