# 🎯 Desafio — Controle de Notas da Turma

Desafio prático para consolidar os temas do curso **PHP: Manipulação de Coleções com Arrays** ([Alura](https://www.alura.com.br)).

---

## 📌 Enunciado

Você ficou responsável pelo **controle de notas da turma** de PHP da escola. A coordenação te passou os seguintes dados:

```php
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
```

---

## ✅ O que você precisa fazer

| # | Requisito | Conceito / Aula |
|---|-----------|-----------------|
| 1 | Unir `$alunos2021` e `$novosAlunos` em uma única lista da turma de 2022, **sem perder nenhum aluno** | `array_merge()` + spread operator (`...`) — `matriculas.php` |
| 2 | Descobrir **quem faltou ao 2º bimestre** (fez o 1º, mas não fez o 2º) | `array_diff_key()` + `array_keys()` — `bimestres.php` |
| 3 | Montar o boletim do 2º bimestre: quem fez com a nota, **quem faltou com `null`** | `array_values()`, `array_flip()`, `array_combine()` — `bimestres.php` |
| 4 | Exibir o boletim ordenado **da maior para a menor nota** | `usort()` + operador nave espacial (`<=>`) — `ordem.php` |
| 5 | Exibir o boletim em **ordem alfabética** de alunos, mantendo a nota atrelada a cada nome | `ksort()` / `krsort()` — `notas.php` |
| 6 | Responder: "Alguém tirou 10?", "Quem tirou 10?" e "O aluno X fez a prova?" (chave existe **e** não é nula?) | `in_array()`, `array_search()`, `isset()` vs `array_key_exists()` — `notas.php` |
| 7 | Transformar `$dadosAluno` em variáveis `$nome`, `$nota`, `$idade` — e depois reconstruir o array a partir delas | `extract()` / `compact()` — `compact&Extract.php` |
| 8 | Desestruturar `$dadosAluno` em variáveis **sem** usar `extract()` | `list()` com chaves string — `funcaoList.php` |
| 9 | Antes de processar, validar que a variável recebida **é um array** e identificar se é uma **lista** (chaves `0, 1, 2...`) ou um **mapa** (chaves string) | `is_array()`, `array_is_list()` — `arrays.php`, `notas.php` |
| 10 | Simular o ano letivo: matricular aluno novo no **fim** da lista, receber aluno por transferência no **início** e remover o último aluno da fila (evasão) | `array_push()`, `$array[]`, `array_unshift()`, `array_pop()` — `manipulandoArray.php` |

---

## 🖥️ Saída esperada (exemplo)

```text
Boletim do 2º bimestre (da maior para a menor nota):
1º Ana -> 10
2º João -> 8
3º Roberto -> 7
4º Vinicius -> NULL (não fez a prova)

Boletim em ordem alfabética:
Ana -> 10
João -> 8
Roberto -> 7
Vinicius -> NULL

Alguém tirou 10? bool(true)
Quem tirou 10? string(3) "Ana"
O Vinicius fez a prova? bool(false)   // chave existe, mas o valor é null
```

> A formatação exata é livre — o importante é que as respostas estejam corretas.

---

## 💡 Bônus (opcional)

- Criar uma função `somaNotas(int $n1, int $n2, int $n3)` e chamá-la passando as notas em **um único argumento** com spread: `somaNotas(...[8, 9, 10]);`
- Tentar unir as turmas com o operador `+` (`$alunos2021 + $novosAlunos`) e explicar, em comentário, por que o resultado é diferente do `array_merge()`.

---

## 📂 Estrutura sugerida

- Crie sua solução dentro desta pasta (ex.: `desafio/boletim.php`) — em um único arquivo ou em vários, como preferir.
- Use `var_dump()` / `echo` para demonstrar cada requisito funcionando.

---

> ⚠️ Desafio gerado com auxílio de IA (OpenClaude) com base nos temas do curso.
