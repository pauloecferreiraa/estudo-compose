<?php
$nomeUsuario = null; 
$temaEscolhido = null; 

$nome = $nomeUsuario ?? "Visitante";
$tema = $temaEscolhido ?? "claro";

echo "Usuário: $nome<br>";
echo "Tema: $tema<br>";

/*
Explicação:
O operador ?? verifica se o valor à esquerda existe e não é nulo.
Se ele for válido, o PHP usa ele. Se for nulo ou não existir,
ele assume o valor padrão definido à direita (como "Visitante" ou "claro").
*/
