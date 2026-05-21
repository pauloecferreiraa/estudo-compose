<?php
// Criação das variáveis com as notas informadas
$nota1 = 7.5;
$nota2 = 8.0;
$nota3 = 6.5;

$media = ($nota1 + $nota2 + $nota3) / 3;

echo "Média do aluno: " . round($media, 2) . "<br>";
$situacao = ($media >= 7) ? "Aprovado" : (($media >= 5) ? "Recuperação" : "Reprovado");
echo "Situação: <strong>$situacao</strong>";
