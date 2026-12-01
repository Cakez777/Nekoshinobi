# Documentação Sistêmica: Universidade Nekoshinobi

**Tema:** Universidade dos Gatos Ninjas
**Tecnologias:** PHP 8.1+, PDO, MySQL/MariaDB, HTML5, CSS3
**Autor(es):** [preencha com seu nome e RA]

---

## 1. Documentação da aplicação

### 1.1 Objetivo e funcionalidades

A Nekoshinobi é uma universidade fictícia de gatos ninjas. O sistema resolve o problema de **controlar quem está matriculado em qual curso**, quantas vagas restam e em que faixa (nível) cada gato está, sem permitir dados inconsistentes (e-mail repetido, curso lotado, faixa pulada).

Funcionalidades principais:

- Página inicial e página institucional.
- CRUD de **gatos** (cadastrar, consultar, editar, excluir).
- CRUD de **cursos** (cadastrar, consultar, editar, excluir).
- Pesquisa com `LIKE`, filtros (curso e status), ordenação e paginação na listagem de gatos; pesquisa, ordenação e paginação na listagem de cursos.
- **Dashboard** (`dashboard.php`) com indicadores e gráficos de barras calculados ao vivo no banco.
- Regras de negócio específicas (seção 3) e mensagens claras de erro.

### 1.2 Organização e responsabilidade dos arquivos

| Arquivo | Responsabilidade |
|---|---|
| `config/conexao.php` | Cria o objeto `$pdo` (conexão com o MySQL). |
| `includes/funcoes.php` | Sessão, `e()` (htmlspecialchars), mensagens flash, token CSRF, `url_com()` e `paginacao()`. |
| `includes/validacao.php` | `validar_gato()` e `validar_curso()`: validações e regras de negócio. |
| `includes/cabecalho.php` / `rodape.php` | Layout comum (menu, CSS, rodapé). |
| `index.php` / `sobre.php` | Páginas institucionais (leem cursos do banco). |
| `gatos/listar.php` | Consulta com pesquisa, filtros, ordenação e paginação. |
| `gatos/cadastrar.php` | Recebe o POST, valida e executa `INSERT`. |
| `gatos/editar.php` | Busca por ID, preenche o formulário, valida e executa `UPDATE`. |
| `gatos/excluir.php` | Mostra confirmação e executa `DELETE` (somente por POST). |
| `gatos/_form.php` | Formulário compartilhado entre cadastrar e editar. |
| `cursos/*` | Mesma estrutura, para o CRUD de cursos. |
| `dashboard.php` | Painel com indicadores (`COUNT`, `SUM`, `AVG`), agrupamentos (`GROUP BY`) e barras de ocupação. |
| `assets/css/dashboard.css` | Estilos exclusivos do dashboard (cards e barras). |
| `sql/schema.sql`, `sql/dados.sql` | Criação do banco e dados de exemplo. |
| `assets/` | CSS e imagem do mascote. |

### 1.3 Funcionamento dos CRUDs

- **Create:** `cadastrar.php` exibe o formulário (GET). No envio (POST), valida os dados e, se não houver erros, executa `INSERT` com prepared statement e redireciona para a listagem com mensagem de sucesso.
- **Read:** `listar.php` monta um `SELECT` com `JOIN`, `WHERE` dinâmico, `ORDER BY` e `LIMIT/OFFSET`.
- **Update:** `editar.php?id=N` identifica o registro pelo ID, busca no banco, preenche o formulário, valida e executa `UPDATE ... WHERE id = :id`.
- **Delete:** `excluir.php?id=N` mostra uma tela de confirmação; só o POST com token válido executa o `DELETE`.

### 1.4 Como os formulários enviam dados ao PHP

Os formulários usam `method="post"` e cada campo tem `name` (por exemplo `name="email"`). Ao clicar em enviar, o navegador manda os campos no corpo da requisição e o PHP os lê em `$_POST['email']`. As buscas e filtros usam `method="get"`: os valores aparecem na URL (`?busca=mo&ordem=nome_desc`) e o PHP os lê em `$_GET`, o que permite compartilhar e preservar a consulta na paginação.

### 1.5 Como são feitas as validações

Toda validação acontece **no servidor**, em `includes/validacao.php` (o HTML tem `required`, `min` e `max` apenas por conveniência, e pode ser burlado). Cada função devolve a lista de erros e os dados tratados (`trim`). Exemplos:

- Campos obrigatórios: `trim($valor) === ''` gera erro.
- Números: `filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 9]])`.
- E-mail: `filter_var($v, FILTER_VALIDATE_EMAIL)` e consulta para garantir que é único.
- Data: `DateTime::createFromFormat('Y-m-d', $v)` e conferência para não aceitar datas futuras.
- Listas fechadas (status, faixa): `array_key_exists($v, STATUS)`.

Se houver qualquer erro, **nada é gravado**; o formulário volta preenchido com a lista de problemas.

### 1.6 Como o PDO se conecta e executa operações

`config/conexao.php` cria `new PDO('mysql:host=...;dbname=...;charset=utf8mb4', usuario, senha, opções)` com três opções importantes: `ERRMODE_EXCEPTION` (erros viram exceções que podemos capturar), `FETCH_ASSOC` (linhas como arrays associativos) e `EMULATE_PREPARES = false` (o banco prepara a consulta de verdade). Cada operação segue o mesmo padrão:

```php
$st = $pdo->prepare('SELECT * FROM gatos WHERE id = :id'); // 1. prepara (SQL com marcador)
$st->bindValue(':id', $id, PDO::PARAM_INT);                // 2. liga o valor ao marcador
$st->execute();                                            // 3. executa
$gato = $st->fetch();                                      // 4. lê o resultado
```

O valor do usuário nunca é concatenado ao SQL, o que impede SQL Injection.

### 1.7 Pesquisa, filtros, ordenação e paginação (`gatos/listar.php`)

1. **Pesquisa:** `WHERE (g.nome LIKE :busca_nome OR g.email LIKE :busca_email)` com o valor `%texto%`; assim, "mo" encontra "Mochi". Os caracteres `%` e `_` digitados pelo usuário são escapados com `addcslashes`.
2. **Filtros:** curso (`g.curso_id = :curso`) e status (`g.status = :status`), adicionados ao `WHERE` somente se escolhidos.
3. **Ordenação:** o usuário escolhe uma *chave* (`nome_asc`, `nome_desc`, `antigos`, `recentes`); o PHP traduz para um trecho de SQL a partir de uma lista fechada. Texto do usuário nunca vai direto para o `ORDER BY`.
4. **Paginação:** primeiro `SELECT COUNT(*)` com os mesmos filtros; depois `LIMIT :limite OFFSET :offset`, com `offset = (pagina - 1) * 5`. Os links de página são gerados por `url_com()`, que mantém busca, filtros e ordem.

### 1.8 Fluxograma: do formulário ao banco

```mermaid
flowchart TD
    A([Usuário preenche o formulário]) --> B[Navegador envia POST para cadastrar.php]
    B --> C{Token CSRF válido?}
    C -- Não --> X[Mostra 'Sessão expirada' e não grava]
    C -- Sim --> D[validar_gato: campos, e-mail, números, data]
    D --> E{Há erros de validação?}
    E -- Sim --> F[Reexibe o formulário com a lista de erros e os dados digitados]
    E -- Não --> G[Regras de negócio: vagas, faixa x perigo, e-mail único]
    G --> H{Alguma regra violada?}
    H -- Sim --> F
    H -- Não --> I[PDO prepare + bindValue + execute: INSERT]
    I --> J{MySQL aceitou?}
    J -- Não, 23000 --> F
    J -- Sim --> K[Mensagem flash de sucesso]
    K --> L[Redireciona para listar.php]
    L --> M[SELECT com JOIN e paginação, saída com htmlspecialchars]
    M --> N([Usuário vê a lista atualizada])
```

### 1.9 Dashboard (`dashboard.php`)

O dashboard resume a situação da universidade em uma página. Todos os números são calculados na hora, a cada acesso, por consultas SQL sobre as tabelas `gatos` e `cursos`:

| Elemento da tela | Consulta usada |
|---|---|
| Gatos matriculados | `SELECT COUNT(*) FROM gatos` |
| Cursos | `SELECT COUNT(*) FROM cursos` |
| Vagas ocupadas (X de Y) | `SUM(vagas)` em `cursos` e `COUNT(*)` em `gatos` com `status <> 'aposentado'` |
| Vidas restantes (média) | `SELECT AVG(vidas_restantes) FROM gatos` |
| Gatos por faixa e por status | `SELECT faixa, COUNT(*) ... GROUP BY faixa` (e o mesmo para `status`) |
| Ocupação de cada curso | `cursos LEFT JOIN gatos ... GROUP BY` (a barra fica vermelha quando o curso está lotado) |
| Últimas matrículas | `INNER JOIN` com `ORDER BY data_matricula DESC LIMIT 5` |

Pontos importantes:

- Como as consultas **não recebem nenhum dado digitado pelo usuário**, não há valor para ligar com `bindValue()`. Por isso usam `$pdo->query()`; qualquer consulta com entrada do usuário continua usando prepared statements.
- Todo texto vindo do banco (nomes de gatos e de cursos) passa por `e()` (`htmlspecialchars`) antes de aparecer na tela.
- A função `pct()` calcula a largura das barras e evita divisão por zero quando não há registros.
- O `LEFT JOIN` garante que um curso sem gatos também apareça, com 0 vagas ocupadas.
- O dashboard é somente leitura: não altera nenhum dado.

---

## 2. Modelagem do banco de dados

### 2.1 Modelo lógico

```mermaid
erDiagram
    CURSOS ||--o{ GATOS : "tem matriculados"
    CURSOS {
        int id PK
        varchar nome UK
        varchar descricao
        varchar mestre
        tinyint nivel_perigo
        smallint vagas
        timestamp criado_em
    }
    GATOS {
        int id PK
        varchar nome
        varchar email UK
        tinyint vidas_restantes
        enum faixa
        enum status
        int curso_id FK
        date data_matricula
        timestamp criado_em
    }
```

- **Chaves primárias:** `cursos.id` e `gatos.id`.
- **Chave estrangeira:** `gatos.curso_id` referencia `cursos.id` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`).
- **Chaves únicas:** `cursos.nome` e `gatos.email`.
- **Relacionamento:** **1:N**. Um curso tem zero ou muitos gatos (`0..N`); cada gato pertence a exatamente um curso (`1..1`).

### 2.2 Dicionário de dados

**Tabela `cursos`**

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Identificador do curso. |
| nome | VARCHAR(80) | NOT NULL, UNIQUE | Nome do curso. |
| descricao | VARCHAR(255) | NOT NULL | Resumo do que se aprende. |
| mestre | VARCHAR(80) | NOT NULL | Professor responsável. |
| nivel_perigo | TINYINT UNSIGNED | NOT NULL, 1 a 5 (CHECK) | Quão arriscado é o curso. |
| vagas | SMALLINT UNSIGNED | NOT NULL, 1 a 50 (CHECK) | Número máximo de gatos ativos. |
| criado_em | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Data de criação do registro. |

**Tabela `gatos`**

| Campo | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Identificador do gato. |
| nome | VARCHAR(80) | NOT NULL | Nome do gato. |
| email | VARCHAR(120) | NOT NULL, UNIQUE | Contato do gato (único). |
| vidas_restantes | TINYINT UNSIGNED | NOT NULL, 1 a 9 (CHECK), DEFAULT 9 | Vidas que ainda restam. |
| faixa | ENUM(branca, amarela, verde, roxa, preta) | NOT NULL, DEFAULT 'branca' | Nível do gato. |
| status | ENUM(ativo, em_missao, aposentado) | NOT NULL, DEFAULT 'ativo' | Situação atual. |
| curso_id | INT UNSIGNED | NOT NULL, FK para cursos(id) | Curso em que está matriculado. |
| data_matricula | DATE | NOT NULL | Quando entrou na universidade. |
| criado_em | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Data de criação do registro. |

### 2.3 Perguntas sobre a modelagem

**Por que as tabelas foram estruturadas dessa maneira?**
Cada tabela representa uma entidade do mundo real (curso e gato). Os dados do curso (mestre, vagas, perigo) ficam em um só lugar e o gato guarda apenas o `curso_id`. Assim não repetimos o nome do mestre em cada gato (normalização, 3FN) e, se o mestre mudar, atualizamos uma única linha.

**Como o banco evita informações inconsistentes?**
Com `PRIMARY KEY` (sem duplicatas de identificador), `UNIQUE` (e-mail e nome de curso não repetem), `FOREIGN KEY` (todo gato aponta para um curso que existe), `NOT NULL`, `ENUM` (só faixas e status válidos) e `CHECK` (vidas de 1 a 9, perigo de 1 a 5). O PHP valida antes, mas o banco é a última barreira.

**O que acontece quando um registro relacionado é excluído?**
Com `ON DELETE RESTRICT`, o MySQL **recusa** excluir um curso que tenha gatos. O PHP também verifica antes e mostra uma mensagem amigável. Para excluir o curso é preciso transferir ou remover os gatos. Já excluir um gato não afeta o curso. No `ON UPDATE CASCADE`, se o `id` de um curso mudasse, os gatos seriam atualizados automaticamente.

**Quais melhorias poderiam ser realizadas?**
Criar uma tabela `faixas` em vez do `ENUM` (permitiria novas faixas sem alterar a estrutura); uma tabela `matriculas` (relação N:N, para um gato cursar vários cursos e guardar histórico); uma tabela `mestres` separada de `cursos`; uma tabela `usuarios` para login; e `ON DELETE SET NULL` ou exclusão lógica (coluna `ativo`) para preservar histórico.

---

## 3. Regras de negócio

### R1. Curso com gatos matriculados não pode ser excluído
- **Justificativa:** apagar um curso deixaria gatos "sem dojo" e destruiria o histórico.
- **Arquivos/tabelas:** `cursos/excluir.php`, `cursos`, `gatos`, FK `fk_gatos_curso`.
- **Como é aplicada:** o PHP conta os gatos do curso e bloqueia; se alguém burlar, a FK com `ON DELETE RESTRICT` recusa o `DELETE`.
- **Como verificar:** tente excluir "Furtividade Felina" (tem gatos). Aparece a mensagem de bloqueio e o curso continua na lista.

### R2. Curso lotado não aceita novas matrículas
- **Justificativa:** cada dojo tem espaço limitado; gatos aposentados não ocupam vaga.
- **Arquivos/tabelas:** `includes/validacao.php` (`validar_gato`), `cursos.vagas`, `gatos.status`.
- **Como é aplicada:** conta os gatos do curso com `status <> 'aposentado'` (ignorando o próprio gato na edição) e compara com `vagas`.
- **Como verificar:** crie um curso com 1 vaga, matricule um gato e tente matricular um segundo: erro "está lotado".

### R3. Todo gato tem entre 1 e 9 vidas
- **Justificativa:** gatos têm nove vidas; com zero, o gato deixaria de existir.
- **Arquivos/tabelas:** `includes/validacao.php`, `_form.php`, `gatos.vidas_restantes` (CHECK).
- **Como é aplicada:** `FILTER_VALIDATE_INT` com `min_range 1` e `max_range 9`, mais `CHECK` no banco.
- **Como verificar:** cadastre um gato com 12 vidas (ou 0). O sistema recusa e nada é gravado.

### R4. A matrícula começa na faixa branca e a faixa só sobe uma por vez
- **Justificativa:** ninguém vira faixa preta num dia; a evolução é gradual.
- **Arquivos/tabelas:** `gatos/cadastrar.php`, `gatos/editar.php`, `includes/validacao.php`, `gatos.faixa`.
- **Como é aplicada:** no cadastro a faixa é fixada em "branca" no servidor (ignora o que vier do navegador); na edição, calcula-se a diferença entre as posições da faixa nova e da antiga, aceitando apenas 0 ou +1.
- **Como verificar:** edite um gato faixa branca e tente colocá-lo em verde: erro. Colocar em amarela funciona.

### R5. Cursos de perigo 4 ou 5 exigem faixa roxa ou preta
- **Justificativa:** Defesa Contra Aspiradores e Infiltração em Cozinhas são arriscados demais para iniciantes.
- **Arquivos/tabelas:** `includes/validacao.php`, `cursos.nivel_perigo`, `gatos.faixa`.
- **Como é aplicada:** se `nivel_perigo >= 4` e o índice da faixa for menor que 3 (roxa), gera erro.
- **Como verificar:** cadastre um gato (faixa branca) em "Defesa Contra Aspiradores": o sistema recusa e informa o motivo.

---

## 4. Testes e auditoria

Os testes foram executados no navegador, com o sistema rodando no XAMPP (Apache + MySQL) e os dados de exemplo de `sql/dados.sql`. Os prints estão em `docs/evidencias/`. Além disso, o script `docs/teste_automatizado.py` repete os testes simulando o navegador, o que ajudou a conferir também as regras de negócio.

| # | Tipo | Passos | Resultado esperado | Resultado obtido | Evidência |
|---|---|---|---|---|---|
| 1 | Cadastro (gato) | Matricular "tung tung tung sahur", e-mail `tungtungtung@gmail.com`, 9 vidas, status Ativo | Gravar o gato e exibi-lo na listagem | O gato foi gravado e aparece na listagem (página 3 de 3). O print foi tirado depois de edições posteriores, por isso curso, data e faixa já aparecem diferentes dos do cadastro | `evidencias/cadastro_gato_resultado.png` (listagem) |
| 2 | Cadastro (curso) | Criar o curso "Treinar o Six Seven", mestre "Mestre Six Seven", perigo 1, 10 vagas | Gravar o curso e exibi-lo na lista de cursos | O curso aparece na listagem de cursos (página 2 de 2) com perigo 1/5 e "0 de 10" vagas ocupadas | `evidencias/cadastro_curso_resultado.png` |
| 3 | Edição | Editar o gato "tung tung tung sahur", mudando a faixa de Verde para Roxa e ajustando o nome | Atualizar o registro (promoção de uma faixa, permitida pela regra R4) | A listagem mostra "tung tung tung sahurr" com faixa Roxa | `evidencias/edicao_resultado.png` (listagem) |
| 4 | Exclusão | Clicar em Excluir no gato Bolinha e confirmar | Pedir confirmação, remover o registro e mostrar mensagem de sucesso | A tela de confirmação apareceu; depois a mensagem "Gato "Bolinha" removido da universidade." e o total passou para 14 gatos. Antes, o gato Garfield também havia sido removido pelo mesmo caminho | `evidencias/exclusao1.png` e `evidencias/exclusao2.png` |
| 5 | Pesquisa e paginação | Buscar "tungtung" (termo parcial); navegar pela listagem paginada | Encontrar o registro sem digitar o texto completo e dividir a lista em páginas | A busca retornou "1 gato(s) encontrado(s). Página 1 de 1." (achou pelo e-mail). Sem filtro, a listagem tem 3 páginas de 5 gatos | `evidencias/pesquisa.png` e `evidencias/matriculas_ativas.png` |
| 6 | Dados inválidos | Cadastrar com nome "123124" e e-mail "123214" | Recusar o cadastro, mostrar o erro e não gravar | Apareceu "E-mail inválido." e nada foi gravado; o formulário manteve os dados digitados. O nome numérico foi aceito, pois o sistema só valida o tamanho do nome | `evidencias/matricula_invalida.png` |

**Observação sobre o teste 6:** o sistema não impede nomes formados só por números. Uma melhoria seria exigir pelo menos uma letra no nome (por exemplo, com `preg_match('/\p{L}/u', $nome)`).

**Testes extras das regras de negócio (executados pelo script `docs/teste_automatizado.py`):**

| Regra | Resultado obtido |
|---|---|
| R1 | Excluir "Furtividade Felina": "ainda tem 5 gato(s) matriculado(s)...", curso mantido. |
| R2 | Curso com 1 vaga: primeiro gato aceito; segundo recusado ("está lotado"). |
| R4 | Luna (branca) para verde: "só pode ser mantida ou promovida uma de cada vez". |
| R5 | Gato faixa branca em curso de perigo 4: "exige faixa roxa ou preta". |
| CSRF | POST sem token: "Sessão expirada. Tente novamente." e nada excluído. |
| XSS | Curso chamado `<script>alert(1)</script>` aparece como texto na tela, sem executar. |
| Dashboard | Com os dados de exemplo, a página abre sem erro e mostra 15 gatos, 5 cursos, 14 de 41 vagas ocupadas e média de 7,1 vidas. Para conferir manualmente: o total de gatos do dashboard deve ser igual ao "N gato(s) encontrado(s)" da listagem sem filtros. |

### Desafio: uma possível falha e sua solução

**Falha (condição de corrida na regra R2).** A verificação de vagas (`COUNT`) e o `INSERT` são duas etapas separadas. Se dois cadastros chegarem ao mesmo tempo para a última vaga, ambos podem ver "1 vaga livre" e ambos gravar, deixando o curso com mais gatos do que vagas.

**Consequências:** violação da regra de negócio, curso superlotado e relatórios incorretos.

**Solução:** colocar a contagem e o `INSERT` numa transação, travando a linha do curso:

```php
$pdo->beginTransaction();
$st = $pdo->prepare('SELECT vagas FROM cursos WHERE id = :id FOR UPDATE'); // trava o curso
$st->bindValue(':id', $cursoId, PDO::PARAM_INT);
$st->execute();
$vagas = (int) $st->fetchColumn();

$st = $pdo->prepare("SELECT COUNT(*) FROM gatos WHERE curso_id = :id AND status <> 'aposentado'");
$st->bindValue(':id', $cursoId, PDO::PARAM_INT);
$st->execute();

if ((int) $st->fetchColumn() < $vagas) {
    // ... INSERT do gato ...
    $pdo->commit();
} else {
    $pdo->rollBack();
}
```

O segundo cadastro espera o primeiro terminar e, ao contar de novo, já enxerga a vaga ocupada.

---

## 5. Análise crítica

**Qual foi a funcionalidade mais complexa de desenvolver?**
A listagem com pesquisa, filtros, ordenação e paginação ao mesmo tempo. O `WHERE` precisa ser montado dinamicamente apenas com os filtros escolhidos, os mesmos parâmetros precisam ser usados no `COUNT` e no `SELECT`, e os links de página têm de preservar todos os parâmetros.

**Qual é o maior risco de inconsistência no seu banco?**
A condição de corrida das vagas (descrita no desafio), porque a regra de lotação é verificada em PHP e não pelo banco. Outro risco é o campo `faixa` como `ENUM`: ele valida os valores, mas não impõe a ordem de progressão.

**Por que utilizar PDO e prepared statements?**
Porque separam o comando SQL dos dados. O banco recebe o SQL já compilado e trata o valor sempre como dado, nunca como código; isso elimina SQL Injection (por exemplo, `' OR '1'='1`). Além disso, o PDO funciona com vários bancos, lança exceções tratáveis e `bindValue` permite informar o tipo (`PARAM_INT`).

**O que você mudaria na arquitetura?**
Separaria acesso a dados e regras de negócio em classes (por exemplo `GatoRepository` e `GatoService`), reduzindo SQL dentro das páginas; adotaria um roteador único (`index.php`) em vez de um arquivo por ação; e adicionaria autenticação para que só administradores alterem dados.

**Qual nova funcionalidade adicionaria e como afetaria o banco?**
Missões: gatos em missão receberiam tarefas com resultado e perda de vidas. Seriam criadas as tabelas `missoes` (id, titulo, dificuldade) e `gato_missao` (gato_id, missao_id, data, resultado, vidas_perdidas), uma relação N:N entre gatos e missões, com chaves estrangeiras para as duas tabelas. A coluna `vidas_restantes` passaria a ser atualizada conforme o resultado.
