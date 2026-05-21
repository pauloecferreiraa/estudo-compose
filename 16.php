<?php
$valorTotal = 1000.00;
$numParcelas = 6;

$valorParcelaBruto = $valorTotal / $numParcelas;

$parcelaFloor = floor($valorParcelaBruto);  
$parcelaCeil = ceil($valorParcelaBruto);     
$parcelaRound = round($valorParcelaBruto, 2); 

echo "Valor original da parcela: $valorParcelaBruto<br>";
echo "Com floor(): R$ $parcelaFloor<br>";
echo "Com ceil(): R$ $parcelaCeil<br>";
echo "Com round(): R$ $parcelaRound<br><br>";

$somaDasParcelas = $parcelaRound * $numParcelas;
$centavoPerdido = $valorTotal - $somaDasParcelas;

echo "Soma das parcelas arredondadas: R$ $somaDasParcelas<br>";
echo "Diferença (centavo perdido): R$ " . round($centavoPerdido, 2);
