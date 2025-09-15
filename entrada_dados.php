<?php

$palavra = $_POST["palavra"];
$dimensão = strlen($palavra);
print "variável = {$palavra} <br>\n";
print "tamanho da variável = {$dimensão} <br>\n";

$inteiro = (int) $_POST['inteiro'];
print "inteiro = {$inteiro} <br>\n";
if (($inteiro >= 0) and ($inteiro <=100))
	print "o número inteiro entre zero e cem <br>\n" ;
else
	print "o número inteiro está fora da faixa entre zero e cem <br>\n";
	
$flutuante = (float) $_POST['flutuante'];
print "flutuante = {$flutuante} <br>\n";
$operação_aritmética = (($flutuante - 198.65)/10) * (-1000);
print "operação aritmética (({$flutuante} -198.65)/10) * (-1000) = {$operação_aritmética} <br>\n";

?>