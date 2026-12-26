<?php

$dados = [
    'nome' => 'Eliel',
    'nota' => 10,
    'idade' => 21,
];

extract($dados);
var_dump($nome, $nota, $idade);

var_dump(compact('nome', 'nota', 'idade'));
