<?php

$dados = [
    'nome' => 'Eliel',
    'nota' => 10,
    'idade' => 21,
];

/* 
$nome = $dados[0];
$nota = $dados[1];
$idade = $dados[2];
*/

list('nome' => $nome, 'nota' => $nota, 'idade' => $idade) = $dados;

var_dump($nome, $nota, $idade);
