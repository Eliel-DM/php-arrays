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
    'Pedro' => 0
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


$arrayBoletimDoSegundoBimestre = boletimDoSegundoBimestreOrdenadoPorNota($notasBimestre1, $notasBimestre2);


// Saída da maior para menor NOTA.
echo 'Boletim do 2º bimestre (da maior para a menor nota): ' . PHP_EOL;
$count = 0;
foreach ($arrayBoletimDoSegundoBimestre as $aluno => $nota) {
    $count++;
    if ($nota == null) {
        $nota = "NULL";
    }
    echo $count . 'º ' . $aluno . '-> ' . $nota . PHP_EOL;
}


// Saída em ordem alfabética dos nomes.
echo 'Boletim em ordem alfabética: ' . PHP_EOL;
ksort($arrayBoletimDoSegundoBimestre);
foreach ($arrayBoletimDoSegundoBimestre as $aluno => $nota) {
    $count++;
    if ($nota == null) {
        $nota = "NULL";
    }
    echo $aluno . " -> "  . $nota . PHP_EOL;
}

// retorno 
echo 'Alguém tirou 10?' . PHP_EOL;
// Como pode ter vários 10, é preciso utilizar o array_keys ou invés do array_search
$nomeAlunos = array_keys($arrayBoletimDoSegundoBimestre, 10, true);

if (!empty($nomeAlunos)) {
    echo 'true' . PHP_EOL . 'Quem tirou 10 ?' . PHP_EOL;
    foreach ($nomeAlunos as $nome) {
        echo $nome . PHP_EOL;
    }
} else {
    echo 'false' . PHP_EOL;
}
