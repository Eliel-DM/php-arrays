<?php

$notas = [
    'Ana' => 10,
    'Jão' => 8,
    'Maria' => 7,
    'Roberto' => 6,
    'Vinicius' => 9,
];

krsort($notas);
var_dump($notas);

echo gettype($notas);

if (is_array($notas)) {
    echo 'Sim, é um array' . PHP_EOL;
}

var_dump(array_is_list($notas));
