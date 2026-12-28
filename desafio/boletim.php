<?php

function gerarListaAtualizadaDeAlunos(array $listaAtual, array $listaDosNovosAlunos): array {
    return $listaAtualizadaDosAlunos = array_merge([...$listaAtual, ...$listaDosNovosAlunos]);
}
