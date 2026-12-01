# Universidade Nekoshinobi (My Crazy University)

> Nove vidas, zero barulho.

Projeto Final da disciplina de PHP e MySQL: um site completo para uma universidade fictícia de **gatos ninjas**, com dois CRUDs ligados a um banco MySQL.

## Integrantes

| Nome | RA / Matrícula |
|------|----------------|
| [Preencha com o seu nome] | [RA] |

## Tema

**Universidade dos Gatos Ninjas.** Os gatos se matriculam em cursos como Furtividade Felina, Escalada de Cortinas e Defesa Contra Aspiradores, sobem de faixa (branca até preta) e têm no máximo nove vidas.

## O que o sistema faz

- Página inicial (`index.php`) com nome, slogan, tema, principais cursos, diferenciais e links.
- Página institucional (`sobre.php`) com história, missão, visão, valores, estrutura, professores e curiosidades.
- **CRUD de Gatos:** cadastrar, consultar, editar e excluir (com tela de confirmação), com pesquisa parcial por nome ou e-mail (`LIKE`), filtros por curso e status, quatro ordenações e paginação (`LIMIT`/`OFFSET`) que preserva pesquisa, filtros e ordem.
- **CRUD de Cursos:** cadastrar, consultar (com pesquisa, ordenação e paginação), editar e excluir.
- **Dashboard** (`dashboard.php`): indicadores (gatos, cursos, vagas ocupadas, média de vidas), barras por faixa, por status e por curso, e as 5 últimas matrículas, tudo calculado ao vivo no MySQL.
- Mensagens claras de sucesso e de erro em todas as operações; dados inválidos não são gravados.
- Cinco regras de negócio próprias da universidade (veja `docs/DOCUMENTACAO.md`).

## Tecnologias

PHP 8.1 ou superior (extensões `pdo_mysql` e `mbstring`), MySQL 8 / MariaDB 10.5 ou superior, HTML5 e CSS3 (sem frameworks).

## Telas do sistema (evidências)

Os prints abaixo ficam em `docs/evidencias/` e correspondem aos testes descritos na seção 4 de `docs/DOCUMENTACAO.md`.

### Cadastro de gato
Toda matrícula começa na faixa branca. O gato "tung tung tung sahur" foi gravado e aparece na listagem de gatos (página 3 de 3). O print da listagem foi tirado depois de edições posteriores, por isso curso, data e faixa já aparecem diferentes dos do cadastro.

![Gato cadastrado na listagem](docs/evidencias/cadastro_gato_resultado.png)

### Validação de dados inválidos
Ao enviar um e-mail inválido, o sistema recusa o cadastro, mostra a mensagem de erro e mantém os dados digitados. Nada é gravado no banco.

![Mensagem "E-mail inválido" no formulário de matrícula](docs/evidencias/matricula_invalida.png)

### Cadastro de curso
O curso "Treinar o Six Seven" foi criado e aparece na listagem de cursos (ordenada de A a Z, página 2 de 2), com mestre, nível de perigo e vagas ocupadas.

![Curso novo na listagem de cursos](docs/evidencias/cadastro_curso_resultado.png)

### Edição
O formulário de edição abre já preenchido com os dados do registro, e a faixa só pode subir uma por vez (regra de negócio R4). Depois de salvar, a listagem mostra o gato com a faixa Roxa (antes era Verde).

![Gato com faixa Roxa na listagem](docs/evidencias/edicao_resultado.png)

### Pesquisa
A busca é parcial: digitar apenas "tungtung" encontra o gato pelo e-mail, sem precisar do texto completo.

![Pesquisa por "tungtung" com 1 resultado](docs/evidencias/pesquisa.png)

### Listagem, filtros e paginação
Listagem com filtros por curso e status, ordenação e paginação (página 1 de 3). A faixa verde no topo é a mensagem exibida depois de uma exclusão.

![Listagem de gatos com paginação](docs/evidencias/matriculas_ativas.png)

### Dashboard
Painel do sensei, acessível pelo menu **Dashboard** (`/dashboard.php`). Mostra os indicadores da universidade e a ocupação de cada curso, que fica vermelha quando o curso está lotado.

<!-- Depois de tirar um print do dashboard, salve em docs/evidencias/dashboard.png e remova as marcas de comentário da linha abaixo: -->
<!-- ![Dashboard da universidade](docs/evidencias/dashboard.png) -->

### Exclusão com confirmação
Antes de apagar, o sistema pede confirmação. Depois, volta para a lista com uma mensagem de sucesso e o total de gatos atualizado (14).

![Tela de confirmação de exclusão](docs/evidencias/exclusao1.png)

![Lista após a exclusão, com mensagem de sucesso](docs/evidencias/exclusao2.png)

## Como executar

### 1. Pré-requisitos
Instale um ambiente com PHP e MySQL, por exemplo o [XAMPP](https://www.apachefriends.org/) ou o Laragon. Inicie o Apache e o MySQL.

### 2. Baixe o projeto
```bash
git clone <URL-DO-SEU-REPOSITORIO>
```
Coloque a pasta dentro de `htdocs` (XAMPP) ou `www` (Laragon).

### 3. Crie o banco de dados
Pelo terminal:
```bash
mysql -u root -p < sql/schema.sql
mysql -u root -p < sql/dados.sql
```
Ou abra o phpMyAdmin, aba **Importar**, e importe `sql/schema.sql` e depois `sql/dados.sql`.

> Atenção: o `schema.sql` começa com `DROP DATABASE IF EXISTS nekoshinobi`, então ele apaga e recria o banco.

### 4. Configure a conexão
Abra `config/conexao.php` e ajuste, se necessário:
```php
const DB_HOST = '127.0.0.1';
const DB_NOME = 'nekoshinobi';
const DB_USER = 'root';
const DB_PASS = '';        // no XAMPP o padrão é vazio
```

### 5. Rode
- Com Apache: acesse `http://localhost/my-crazy-university/`.
- Sem Apache, usando o servidor embutido do PHP, dentro da pasta do projeto:
```bash
php -S localhost:8000
```
e acesse `http://localhost:8000`.

## Estrutura de pastas

```
my-crazy-university/
├── index.php              Página inicial
├── sobre.php              Página institucional
├── dashboard.php          Painel com indicadores e gráficos
├── config/conexao.php     Conexão PDO
├── includes/              cabecalho, rodape, funcoes (helpers) e validacao (regras)
├── gatos/                 CRUD de gatos (listar, cadastrar, editar, excluir, _form)
├── cursos/                CRUD de cursos
├── assets/css, assets/img Estilos (estilo.css e dashboard.css) e mascote
├── sql/                   schema.sql e dados.sql
└── docs/                  Documentação, estudo para a prova, script de testes e evidencias/
```

## Documentação

- [`docs/DOCUMENTACAO.md`](docs/DOCUMENTACAO.md): documentação sistêmica, modelagem, regras de negócio, testes e análise crítica (Parte 2).
- [`docs/ESTUDO_PROVA.md`](docs/ESTUDO_PROVA.md): resumo e exercícios resolvidos para a prova final.

## Segurança

PDO com prepared statements, `htmlspecialchars()` em toda saída, validação no servidor, token CSRF nos formulários POST, exclusão só por POST com confirmação e `ORDER BY` por lista fechada (whitelist).
