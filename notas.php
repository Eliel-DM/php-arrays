<?php

$notas = [
    'Ana' => 10,
    'Jão' => 8,
    'Maria' => 7,
    'Roberto' => 6,
    'Vinicius' => null,
];

krsort($notas);
var_dump($notas);

if (is_array($notas)) {
    echo 'Sim é um array' . PHP_EOL;
}

var_dump(array_is_list($notas));

echo "O Vinicius fez a prova: " . PHP_EOL;
var_dump(isset($notas['Ana']));
