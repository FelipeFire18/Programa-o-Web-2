<?php


function soma($valor1,$valor2){
    return $valor1 + $valor2;
}

function pi_(){
    return 3.14;
}

function multi($a,$b=5){
    return $a * $b;
}

echo "Funções com parametros: ".soma(10,10)."<br>";
echo "Funções sem parametros: ".pi_()."<br>";
echo "Funções com parametro com valor padrão: ".multi(10,10)."<br>";

?>