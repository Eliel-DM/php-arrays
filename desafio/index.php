<?php

include_once __DIR__ . "/boletim.php";

// Notas do 1º bimestre (aluno => nota)
$notasBimestre1 = [
    'Vinicius' => 6,
    'João' => 8,
    'Ana' => 10,
    'Roberto' => 7,
    'Maria' => 9,
];

// Notas do 2º bimestre — atenção: nem todos fizeram!
$notasBimestre2 = [
    'João' => 8,
    'Ana' => 9,
    'Roberto' => 7,
];

// Turma de 2021 e alunos novos matriculados em 2022
$alunos2021  = ['Vinicius', 'João', 'Ana', 'Roberto', 'Maria'];
$novosAlunos = ['Patricia', 'Nico', 'Kilderson', 'Daiane'];

// Dados de um aluno qualquer, vindos do sistema da escola
$dadosAluno = [
    'nome'  => 'Eliel',
    'nota'  => 10,
    'idade' => 21,
];

function boletimDoSegundoBimestre(array $notasBimestre1, array $notasBimestre2): array {
    $alunosFaltantesSegundoBimestre =  array_diff_key($notasBimestre1, $notasBimestre2);
    $alunosFaltantesSegundoBimestreSemNotasAtribuidas = array_fill_keys(array_keys($alunosFaltantesSegundoBimestre), null);
    $boletimConsolidadoSegundoBimestre = array_merge($alunosFaltantesSegundoBimestreSemNotasAtribuidas, $notasBimestre2);
    arsort($boletimConsolidadoSegundoBimestre);
    return $boletimConsolidadoSegundoBimestre;
}


print_r(boletimDoSegundoBimestre($notasBimestre1, $notasBimestre2));
