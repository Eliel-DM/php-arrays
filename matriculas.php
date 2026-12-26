<?php


$alunos2021 = [
    'Vinicius',
    'João',
    'Ana',
    'Roberto',
    'Maria',
];

$novosAlunos = [
    'Patricia',
    'Nico',
    'Kilderson',
    'Daiane',
];

//$alunos2022 = $alunos2021 + $novosAlunos; Outro resultado.

$alunos2022 = array_merge([...$alunos2021, 'Aluno Randon'], [...$novosAlunos]); // UNPAKKING OPERATOR(capaz que não é assim que escreve)

var_dump($alunos2022);

funcao(...[1, 2, 3]); // SPREAD OPERATOR 

function funcao(int $a, int $b, int $c) {
}
