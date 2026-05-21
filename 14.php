<?php
function verificarVariavel($nome, $var) {
    echo "var$nome (" . (is_string($var) ? "'$var'" : $var) . "): ";
    echo "is_int? " . (is_int($var) ? "Sim" : "Não") . " | ";
    echo "is_numeric? " . (is_numeric($var) ? "Sim" : "Não") . " | ";
    echo "is_string? " . (is_string($var) ? "Sim" : "Não") . "<br>";
}

$var1 = 42;
$var2 = "42";

verificarVariavel(1, $var1);
verificarVariavel(2, $var2);
