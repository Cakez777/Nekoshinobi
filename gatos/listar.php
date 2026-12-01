<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$raiz   = '../';
$titulo = 'Gatos matriculados';

// ---- Parâmetros recebidos por GET ----
$busca  = trim((string) ($_GET['busca'] ?? ''));
$curso  = filter_input(INPUT_GET, 'curso', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: '';
$status = array_key_exists($_GET['status'] ?? '', STATUS) ? $_GET['status'] : '';
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

// Ordenação: só aceita chaves da lista (nunca coloca texto do usuário no ORDER BY)
$ordens = [
    'nome_asc'  => ['Nome A-Z',      'g.nome ASC'],
    'nome_desc' => ['Nome Z-A',      'g.nome DESC'],
    'antigos'   => ['Mais antigos',  'g.data_matricula ASC, g.id ASC'],
    'recentes'  => ['Mais recentes', 'g.data_matricula DESC, g.id DESC'],
];
$ordem = array_key_exists($_GET['ordem'] ?? '', $ordens) ? $_GET['ordem'] : 'nome_asc';

// ---- Monta WHERE dinâmico com parâmetros nomeados ----
$where  = [];
$params = [];   // nome => [valor, tipo PDO]
if ($busca !== '') {
    $like = '%' . addcslashes($busca, '%_\\') . '%';
    $where[] = '(g.nome LIKE :busca_nome OR g.email LIKE :busca_email)';
    $params[':busca_nome']  = [$like, PDO::PARAM_STR];
    $params[':busca_email'] = [$like, PDO::PARAM_STR];
}
if ($curso !== '') {
    $where[] = 'g.curso_id = :curso';
    $params[':curso'] = [$curso, PDO::PARAM_INT];
}
if ($status !== '') {
    $where[] = 'g.status = :status';
    $params[':status'] = [$status, PDO::PARAM_STR];
}
$clausula = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// ---- Total de registros (para calcular as páginas) ----
$st = $pdo->prepare("SELECT COUNT(*) FROM gatos g $clausula");
foreach ($params as $nome => [$valor, $tipo]) {
    $st->bindValue($nome, $valor, $tipo);
}
$st->execute();
$total   = (int) $st->fetchColumn();
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($pagina, $paginas);
$offset  = ($pagina - 1) * POR_PAGINA;

// ---- Consulta paginada com LIMIT e OFFSET ----
$sql = "SELECT g.id, g.nome, g.email, g.vidas_restantes, g.faixa, g.status, g.data_matricula, c.nome AS curso
          FROM gatos g
          INNER JOIN cursos c ON c.id = g.curso_id
          $clausula
          ORDER BY {$ordens[$ordem][1]}
          LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
foreach ($params as $nome => [$valor, $tipo]) {
    $st->bindValue($nome, $valor, $tipo);
}
$st->bindValue(':limite', POR_PAGINA, PDO::PARAM_INT);
$st->bindValue(':offset', $offset, PDO::PARAM_INT);
$st->execute();
$gatos = $st->fetchAll();

$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();
$mantem = ['busca' => $busca, 'curso' => $curso, 'status' => $status, 'ordem' => $ordem];

require __DIR__ . '/../includes/cabecalho.php';
?>
<div class="titulo-acao">
    <h1>Gatos matriculados</h1>
    <a class="botao" href="cadastrar.php">Matricular gato</a>
</div>

<form method="get" class="filtros" role="search">
    <div>
        <label for="busca">Buscar por nome ou e-mail</label>
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="ex.: mo">
    </div>
    <div>
        <label for="curso">Curso</label>
        <select id="curso" name="curso">
            <option value="">Todos</option>
            <?php foreach ($cursos as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (string) $curso === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            <?php foreach (STATUS as $valor => $rotulo): ?>
                <option value="<?= e($valor) ?>" <?= $status === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <?php foreach ($ordens as $chave => [$rotulo]): ?>
                <option value="<?= e($chave) ?>" <?= $ordem === $chave ? 'selected' : '' ?>><?= e($rotulo) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="acoes">
        <button type="submit" class="botao">Filtrar</button>
        <a class="botao botao-claro" href="listar.php">Limpar</a>
    </div>
</form>

<p class="resumo"><?= $total ?> gato(s) encontrado(s). Página <?= $pagina ?> de <?= $paginas ?>.</p>

<?php if (!$gatos): ?>
    <p class="vazio">Nenhum gato encontrado com esses filtros. Tente outro nome ou clique em Limpar.</p>
<?php else: ?>
    <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Nome</th><th>E-mail</th><th>Curso</th><th>Faixa</th><th>Vidas</th><th>Status</th><th>Matrícula</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($gatos as $g): ?>
                <tr>
                    <td><?= e($g['nome']) ?></td>
                    <td><?= e($g['email']) ?></td>
                    <td><?= e($g['curso']) ?></td>
                    <td><span class="faixa faixa-<?= e($g['faixa']) ?>"><?= e(FAIXAS[$g['faixa']]) ?></span></td>
                    <td><?= (int) $g['vidas_restantes'] ?></td>
                    <td><?= e(STATUS[$g['status']]) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($g['data_matricula']))) ?></td>
                    <td class="celula-acoes">
                        <a href="editar.php?id=<?= (int) $g['id'] ?>">Editar</a>
                        <a class="perigo" href="excluir.php?id=<?= (int) $g['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= paginacao($total, $pagina, POR_PAGINA, $mantem) ?>
<?php endif; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
