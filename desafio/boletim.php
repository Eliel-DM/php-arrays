<?php

function gerarListaAtualizadaDeAlunos(array $listaAtual, array $listaDosNovosAlunos): array {
    return $listaAtualizadaDosAlunos = array_merge([...$listaAtual, ...$listaDosNovosAlunos]);
}

// Retorna somente o nome dos alunos que não vieram no segundo bimestre. (Sem notas atreladas).
function validarAlunosFaltantesP2(array $listaP1, array $listaP2) {
    return $listaDosAlunosFaltantesP2 = array_keys(array_diff_key($listaP1, $listaP2));
}
