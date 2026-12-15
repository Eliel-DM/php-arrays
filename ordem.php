<?php

$notas = [
    [
        'aluno' => 'Maria',
        'nota' => 10,
    ],
    [
        'aluno' => 'Vinicius',
        'nota' => 6,
    ],
    [
        'aluno' => 'Ana',
        'nota' => 9,
    ]
];


function ordenaNotas(array $nota01, array $nota02): int {
    if ($nota01['nota'] > $nota02['nota']) {
        return -1;
    }
    if ($nota02['nota'] > $nota01['nota']) {
        return 1;
    }
    return 0;
}

usort($notas, 'ordenaNotas');
var_dump($notas);
