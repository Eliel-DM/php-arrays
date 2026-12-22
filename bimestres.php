<?php


$notasBimestre1 = [
    'Ana' => 10,
    'Jão' => 8,
    'Maria' => 7,
    'Roberto' => 7,
    'Vinicius' => 9,
];

$notasBimestre2 = [
    'Vinicius' => 7,
    'Ana' => 10,
    'Jão' => 8,
    'Maria' => 7,
];

var_dump(array_diff_assoc($notasBimestre1, $notasBimestre2));
