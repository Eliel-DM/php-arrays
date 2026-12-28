<?php

function gerarListaAtualizadaDeAlunos(array $listaAtual, array $listaDosNovosAlunos): array {
    $listaAtualizadaDosAlunos = array_merge([...$listaAtual, ...$listaDosNovosAlunos]);
    return $listaAtualizadaDosAlunos;
}
