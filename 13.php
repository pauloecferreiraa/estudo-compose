<?php
$precoOriginal = 250.00;
$desconto = 15;

$valorDesconto = $precoOriginal * ($desconto / 100);
$precoFinal = $precoOriginal - $valorDesconto;

echo "Preço final: R$ " . $precoFinal . "<br>";
$mensagem = ($precoFinal < 200) ? "Compra barata!" : "Compra cara!";
echo $mensagem;
