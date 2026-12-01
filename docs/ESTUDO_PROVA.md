# Estudo para a Prova Final (PHP + MySQL)

Siga a ordem dos pesos da prova. Todos os exemplos usam o projeto da Nekoshinobi.

## 1. PHP: variáveis, condicionais, funções e organização (10 pts)

```php
<?php
$nome = 'Mochi';                 // variável
$vidas = 9;
if ($vidas > 5) { echo 'Saudável'; } elseif ($vidas > 0) { echo 'Cuidado'; } else { echo 'Fim'; }

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

require_once 'config/conexao.php';   // para o script se o arquivo não existir (require) e não carrega duas vezes (_once)
include 'rodape.php';                // só avisa (warning) se o arquivo não existir
```
- `require` interrompe se falhar; `include` continua.
- Organização: separar conexão, funções, páginas e layout, em vez de um arquivo gigante.

## 2. Formulários GET/POST, validação e segurança (15 pts)

| | GET | POST |
|---|---|---|
| Dados | Na URL | No corpo da requisição |
| Uso | Pesquisa, filtros, paginação (pode ser favoritado) | Cadastro, edição, exclusão (altera dados) |
| Leitura | `$_GET['campo']` | `$_POST['campo']` |

Validações comuns:
```php
$nome = trim($_POST['nome'] ?? '');
if ($nome === '') $erros[] = 'Informe o nome.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
if (filter_var($vidas, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>9]]) === false) $erros[] = 'Vidas inválidas.';
```
Segurança: `htmlspecialchars()` na saída (evita XSS), prepared statements (evita SQL Injection), validar sempre no servidor, token CSRF em POST, `ORDER BY` só com lista fechada.

## 3. PDO (20 pts)

```php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=nekoshinobi;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$st = $pdo->prepare('SELECT * FROM gatos WHERE faixa = :faixa AND vidas_restantes >= :min');
$st->bindValue(':faixa', 'preta');                      // string (padrão)
$st->bindValue(':min', 3, PDO::PARAM_INT);              // inteiro
$st->execute();
$um     = $st->fetch();        // uma linha (ou false)
$todos  = $st->fetchAll();     // todas as linhas
$qtd    = $st->fetchColumn();  // primeira coluna da primeira linha (ótimo para COUNT)
$st->rowCount();               // linhas afetadas por INSERT/UPDATE/DELETE
$pdo->lastInsertId();          // último ID gerado
```
- `prepare()` envia o SQL com marcadores; `bindValue()` liga o valor; `execute()` roda.
- `LIMIT` e `OFFSET` precisam de `PDO::PARAM_INT`.
- Marcadores nomeados (`:id`) ou posicionais (`?`). Nunca misture os dois.

## 4. SQL (20 pts)

```sql
INSERT INTO gatos (nome, email, curso_id, data_matricula) VALUES ('Bola', 'bola@x.com', 1, '2026-11-20');
SELECT g.nome, c.nome AS curso FROM gatos g INNER JOIN cursos c ON c.id = g.curso_id WHERE g.nome LIKE '%mo%' ORDER BY g.nome ASC LIMIT 5 OFFSET 10;
UPDATE gatos SET faixa = 'amarela' WHERE id = 1;     -- sem WHERE, atualiza TUDO
DELETE FROM gatos WHERE id = 15;                      -- sem WHERE, apaga TUDO
SELECT COUNT(*) FROM gatos WHERE status = 'ativo';
```
- `LIKE '%mo%'` contém; `'mo%'` começa com; `'%mo'` termina com.
- Paginação: `OFFSET = (pagina - 1) * itens_por_pagina`.
- `ORDER BY nome ASC` (A-Z), `DESC` (Z-A); `WHERE` filtra antes, `ORDER BY` ordena depois.

## 5. Banco de dados: PK, FK, relacionamentos e integridade (15 pts)

- **PK:** identifica cada linha de forma única e nunca é nula.
- **FK:** campo que referencia a PK de outra tabela; garante que o registro "pai" existe.
- **1:N:** um curso tem muitos gatos; o lado "N" recebe a FK (`gatos.curso_id`).
- **N:N:** precisa de tabela intermediária (ex.: `gato_missao`).
- **ON DELETE RESTRICT:** bloqueia a exclusão do pai que tenha filhos. **CASCADE:** apaga os filhos junto. **SET NULL:** zera a FK nos filhos.
- **Integridade:** `UNIQUE`, `NOT NULL`, `CHECK`, `ENUM`, FK.

## 6. Documentação: arquitetura, fluxogramas e regras (10 pts)

Fluxo: formulário (HTML) → POST → PHP lê `$_POST` → valida → `prepare/bindValue/execute` → MySQL grava → redireciona com mensagem. Uma regra de negócio boa tem descrição, justificativa, onde é aplicada e como testar.

---

# Exercícios (tente antes de ver as respostas)

## Interpretação e correção de código

**1.** Corrija o problema de segurança:
```php
$busca = $_GET['busca'];
$sql = "SELECT * FROM gatos WHERE nome LIKE '%$busca%'";
$resultado = $pdo->query($sql);
```

**2.** O que há de errado?
```php
echo "<p>Bem-vindo, " . $_GET['nome'] . "</p>";
```

**3.** Este código não pagina corretamente. Por quê?
```php
$st = $pdo->prepare('SELECT * FROM gatos LIMIT :l OFFSET :o');
$st->bindValue(':l', 5);
$st->bindValue(':o', 10);
$st->execute();
```
(Dica: veja o modo de emulação e o tipo dos parâmetros.)

**4.** Encontre o erro lógico:
```php
$st = $pdo->prepare('DELETE FROM gatos');
$st->execute();
```

**5.** Qual é o problema?
```php
$ordem = $_GET['ordem'];
$sql = "SELECT * FROM gatos ORDER BY $ordem";
```

**6.** Escreva o trecho que valida um e-mail e uma idade entre 1 e 20, gerando mensagens de erro.

**7.** Escreva o SQL que lista os 5 gatos mais recentes da faixa "preta", com o nome do curso.

**8.** Escreva em PDO o `UPDATE` do nome de um gato por ID, com prepared statement.

**9.** Dadas as tabelas `autores(id PK)` e `livros(id PK, autor_id)`, qual é o relacionamento, onde fica a FK e o que `ON DELETE RESTRICT` faz?

**10.** Explique, em 4 passos, o caminho dos dados de um cadastro até o MySQL.

---

# Respostas

**1.** Concatenar o valor do usuário permite SQL Injection. Correção:
```php
$busca = trim($_GET['busca'] ?? '');
$st = $pdo->prepare('SELECT * FROM gatos WHERE nome LIKE :busca');
$st->bindValue(':busca', '%' . $busca . '%');
$st->execute();
$resultado = $st->fetchAll();
```
Note que o `%` vai no **valor**, não no SQL.

**2.** XSS: o valor é exibido sem tratamento. Correto: `echo '<p>Bem-vindo, ' . htmlspecialchars($_GET['nome'] ?? '', ENT_QUOTES, 'UTF-8') . '</p>';`

**3.** Sem informar `PDO::PARAM_INT`, os valores vão como string e, com prepares nativos, o MySQL rejeita `LIMIT '5'`. Correção: `bindValue(':l', 5, PDO::PARAM_INT)` e `bindValue(':o', 10, PDO::PARAM_INT)`.

**4.** Falta o `WHERE id = :id`: o comando apaga todos os gatos. Correção: `DELETE FROM gatos WHERE id = :id` com `bindValue(':id', $id, PDO::PARAM_INT)`.

**5.** SQL Injection no `ORDER BY` (marcadores não funcionam para nomes de colunas). Use lista fechada:
```php
$permitidas = ['nome_asc' => 'nome ASC', 'nome_desc' => 'nome DESC'];
$ordem = $permitidas[$_GET['ordem'] ?? ''] ?? 'nome ASC';
$sql = "SELECT * FROM gatos ORDER BY $ordem";   // $ordem vem da lista, nunca do usuário
```

**6.**
```php
$erros = [];
$email = trim($_POST['email'] ?? '');
$idade = trim($_POST['idade'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $erros[] = 'E-mail inválido.'; }
if (filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) === false) {
    $erros[] = 'A idade deve ser um inteiro de 1 a 20.';
}
if (!$erros) { /* pode gravar */ }
```

**7.**
```sql
SELECT g.nome, c.nome AS curso
  FROM gatos g INNER JOIN cursos c ON c.id = g.curso_id
 WHERE g.faixa = 'preta'
 ORDER BY g.data_matricula DESC
 LIMIT 5;
```

**8.**
```php
$st = $pdo->prepare('UPDATE gatos SET nome = :nome WHERE id = :id');
$st->bindValue(':nome', $nome);
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
```

**9.** Relacionamento 1:N (um autor tem vários livros). A FK é `livros.autor_id`, que referencia `autores.id`. `ON DELETE RESTRICT` impede apagar um autor que ainda tenha livros.

**10.** (1) O usuário envia o formulário por POST. (2) O PHP lê `$_POST` e valida (vazios, formato, regras). (3) Se válido, `prepare()` + `bindValue()` + `execute()` mandam o `INSERT` ao MySQL. (4) O MySQL aplica as restrições (PK, FK, UNIQUE) e grava; o PHP redireciona e mostra a mensagem de sucesso.

---

## Checklist final antes da prova

- Sei escrever um CRUD completo com PDO de memória?
- Sei explicar por que `bindValue` evita SQL Injection?
- Sei montar `LIKE`, `ORDER BY`, `LIMIT` e `OFFSET` e calcular o offset?
- Sei dizer onde fica a FK em um 1:N e o que acontece ao excluir o "pai"?
- Sei apontar XSS, SQL Injection e falta de validação num código dado?
