<?php
function testarCasting($valor) 
{
    echo "<h3>Testando com o valor: '$valor'</h3>";
    
    $inteiro = (int)$valor;
    echo "Casting para (int): " . $inteiro . " | Tipo: " . gettype($inteiro) . "<br>";
    
    $flutuante = (float)$valor;
    echo "Casting para (float): " . $flutuante . " | Tipo: " . gettype($flutuante) . "<br>";
    
    $booleano = (bool)$valor;
    echo "Casting para (bool): " . ($booleano ? 'true' : 'false') . " | Tipo: " . gettype($booleano) . "<br>";
}

testarCasting("123abc");
testarCasting("");
testarCasting("0");
