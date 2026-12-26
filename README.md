<img width="100%" src="https://capsule-render.vercel.app/api?type=waving&height=220&color=0:777BB4,100:5A4FCF&section=header&text=php-arrays&fontSize=68&fontColor=ffffff&desc=Manipula%C3%A7%C3%A3o%20de%20cole%C3%A7%C3%B5es%20com%20arrays%20em%20PHP&descSize=19&descAlignY=66&descAlign=50&animation=fadeIn" alt="php-arrays">

<div align="center">
  <a href="https://cursos.alura.com.br/course/php-arrays"><img src="https://img.shields.io/badge/Alura-PHP%3A%20Arrays-1E90FF?style=flat-square&logo=alura&logoColor=white" alt="Curso Alura"></a>
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.x">
  <img src="https://img.shields.io/badge/Status-Conclu%C3%ADdo-2EA44F?style=flat-square" alt="Status: concluído">
  <img src="https://img.shields.io/github/last-commit/Eliel-DM/php-arrays?style=flat-square&logo=git&logoColor=white&label=%C3%BAltimo%20commit&color=5A4FCF" alt="Último commit">
</div>

<div align="center">
  <a href="#-sobre-o-curso">Sobre</a> ·
  <a href="#-estrutura-do-repositório">Estrutura</a> ·
  <a href="#-detalhes-dos-exemplos">Exemplos</a> ·
  <a href="#-como-executar">Executar</a> ·
  <a href="#-desafio">Desafio</a> ·
  <a href="#-certificado">Certificado</a>
</div>

---

## 🎓 Sobre o curso

Repositório criado durante o curso **PHP: Manipulação de coleções com arrays** da [Alura](https://www.alura.com.br), com os exemplos de código de cada aula.

Cada arquivo demonstra uma aula específica, explorando as funções nativas de arrays do PHP: união de coleções, ordenação, verificação de chaves/valores, empacotamento e desempacotamento (`...`) e conversões com `compact()` / `extract()` / `list()`.

---

## 📂 Estrutura do repositório

```sh
php-arrays/
├── arrays.php              # Criação e iteração de arrays
├── bimestres.php           # Comparação entre dois bimestres
├── manipulandoArray.php    # push / unshift / pop / spread
├── matriculas.php          # Spread operator e array_merge()
├── notas.php               # Chaves, valores e busca
├── ordem.php               # usort() + operador nave espacial
├── compact&Extract.php     # extract() / compact()
├── funcaoList.php          # list() com chaves string
├── teste.php               # Anotação de aula (sort())
└── desafio/
    └── DESAFIO.md          # Desafio prático do curso
```

---

## 🔍 Detalhes dos exemplos

<details open>
<summary><b>🧩 arrays.php</b> — Fundamentos</summary>
<br>

Define um array com índices `0, 1, 3` (note o pulo do índice `2`) e demonstra:

- Iteração com `foreach` exibindo índice e valor
- `count()` para total de elementos
- `array_is_list()` retornando `false` — mesmo com chaves numéricas, o gap na sequência faz o array **não** ser uma lista

</details>

<details>
<summary><b>🧩 bimestres.php</b> — Comparação de arrays</summary>
<br>

Cruzamento das notas do 1º e 2º bimestres:

- `array_diff_key($b1, $b2)` → alunos presentes no 1º que **faltaram** ao 2º
- `array_keys()` / `array_values()` separam nomes e notas desses alunos
- `array_combine($nomes, $notas)` recria um array — o exemplo inverte os parâmetros de propósito, resultando em **notas como chaves** e nomes como valores
- `array_flip($alunosFaltantes)` → inverte chave/valor

</details>

<details>
<summary><b>🧩 manipulandoArray.php</b> — Manipulação</summary>
<br>

Operações básicas de manipulação da turma de 2022:

- União de turmas com spread: `[...$alunos2021, 'Usuário Teste', ...$novosAlunos]`
- `array_push()` (adiciona no **fim**, aceita vários) e `$array[]` (equivalente mais curto)
- `array_unshift()` (adiciona no **início** e **retorna o novo tamanho**) e `array_pop()` (remove e **retorna o último**)

</details>

<details>
<summary><b>🧩 matriculas.php</b> — Spread operator</summary>
<br>

Duas formas de unir arrays — com pegadinha:

- Operador `+` **não** sobrescreve: as chaves repetidas do segundo array são descartadas (comentado no código)
- `array_merge()` + spread/unpacking operator: `[...$alunos2021, 'Aluno Randon', ...$novosAlunos]` reindexa e mantém **todos** os elementos
- Spread em chamadas: `funcao(...[1, 2, 3])` desempacota o array nos 3 parâmetros da função

</details>

<details>
<summary><b>🧩 notas.php</b> — Chaves e valores</summary>
<br>

Verificações sobre um array de notas associativo (com um valor `null`):

- `krsort()` ordena **pela chave** em ordem decrescente, mantendo as associações
- `is_array()` confirma o tipo · `array_is_list()` → `false` (chaves string)
- `isset($notas['Ana'])` → `true`, mas para `Vinicius` (valor `null`) seria `false` — **isset retorna false para valores nulos**
- `in_array(10, $notas, true)` busca **valores**; `array_search(10, $notas, true)` retorna a **chave** correspondente
- Resumo em comentário: `array_key_exists` = chave existe · `in_array` = valor existe · `isset` = chave existe **e** não é nula

</details>

<details>
<summary><b>🧩 ordem.php</b> — Ordenação</summary>
<br>

Ordenação customizada de uma matriz de alunos/notas:

- `usort($notas, 'ordenaNotas')` recebe o nome da função como string
- A callback compara as notas com o operador nave espacial: `$nota1['nota'] <=> $nota2['nota']` (retorna `-1`, `0` ou `1`)
- Resultado: array ordenado da **menor para a maior** nota

</details>

<details>
<summary><b>🧩 compact&Extract.php</b> — Conversões</summary>
<br>

Conversão bidirecional entre array e variáveis:

- `extract($dados)` cria as variáveis `$nome`, `$nota`, `$idade` a partir das chaves
- `compact('nome', 'nota', 'idade')` faz o caminho inverso, montando o array a partir dos nomes das variáveis

</details>

<details>
<summary><b>🧩 funcaoList.php</b> — Conversões</summary>
<br>

Desestruturação sem `extract()`:

- `list('nome' => $nome, 'nota' => $nota, 'idade' => $idade) = $dados` extrai por **chaves string** (PHP 7.1+)
- O comentário mostra o "jeito antigo" de atribuir índice por índice, que não funciona para chaves string

</details>

<details>
<summary><b>🧩 teste.php</b> — Anotação de aula</summary>
<br>

Arquivo de anotação da aula — contém apenas um comentário sobre a função `sort()`.

</details>

---

## 🚀 Como executar

> [!TIP]
> Sem dependências — cada arquivo é um script independente. Basta ter **PHP 8.0+** instalado.

```sh
❯ git clone https://github.com/Eliel-DM/php-arrays
❯ cd php-arrays
❯ php matriculas.php   # ou qualquer outro exemplo
```

---

## 🎯 Desafio

> [!IMPORTANT]
> A pasta [`desafio/`](desafio/) traz um desafio prático que resume os aprendizados do curso: **um sistema de controle de notas da turma**, unindo união de arrays, comparação, ordenação, busca e conversões.
> Enunciado completo: [`desafio/DESAFIO.md`](desafio/DESAFIO.md)

---

## 🏆 Certificado

<div align="center">
  <a href="https://cursos.alura.com.br/certificate/1ff6369e-0187-4b50-abd0-0720bfcfc52a"><img src="https://img.shields.io/badge/Ver_certificado_no_Alura-1E90FF?style=for-the-badge&logo=alura&logoColor=white" alt="Ver certificado"></a>
</div>

| Curso | Plataforma |
|---|---|
| PHP: Manipulação de coleções com arrays | Alura |

---

<img width="100%" src="https://capsule-render.vercel.app/api?type=waving&height=110&color=0:5A4FCF,100:777BB4&section=footer" alt="">

<div align="center">

*README gerado com auxílio de IA — **[GLM, pela Z.ai](https://z.ai)** (modelo `z-ai/glm-5.3-flash`, via [OpenClaude](https://github.com/Gitlawb/openclaude)) — com base no conteúdo do repositório.*

</div>
