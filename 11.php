<?php
$contador = 5;

echo "Pós-incremento (\$contador++): " . $contador++ . "<br>"; 
echo "Pré-incremento (++\$contador): " . ++$contador . "<br>"; 
echo "Pós-decremento (\$contador--): " . $contador-- . "<br>"; 
echo "Pré-decremento (--\$contador): " . --$contador . "<br>"; 

/* 
Explicação da diferença entre pré e pós:
- No PÓS-incremento/decremento ($contador++ / $contador--), o PHP primeiro avalia/retorna 
  o valor atual da variável na expressão e só depois altera o valor dela na memória.
- No PRÉ-incremento/decremento (++$contador / --$contador), o PHP primeiro altera o valor 
  da variável na memória e só depois retorna o valor já modificado para a expressão.
*/
