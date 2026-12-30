<?php

function gerarListaAtualizadaDeAlunos(array $listaAtual, array $listaDosNovosAlunos): array {
    return $listaAtualizadaDosAlunos = array_merge([...$listaAtual, ...$listaDosNovosAlunos]);
}

function boletimDoSegundoBimestreOrdenadoPorNota(array $notasBimestre1, array $notasBimestre2): array {
    $alunosFaltantesSegundoBimestre =  array_diff_key($notasBimestre1, $notasBimestre2);
    $alunosFaltantesSegundoBimestreSemNotasAtribuidas = array_fill_keys(array_keys($alunosFaltantesSegundoBimestre), null);
    $boletimConsolidadoSegundoBimestre = array_merge($alunosFaltantesSegundoBimestreSemNotasAtribuidas, $notasBimestre2);
    arsort($boletimConsolidadoSegundoBimestre);
    return $boletimConsolidadoSegundoBimestre;
}
