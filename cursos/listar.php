<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$raiz   = '../';
$titulo = 'Cursos';

$busca  = trim((string) ($_GET['busca'] ?? ''));
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));
$ordens = [
    'nome_asc'  => ['Nome A-Z',        'c.nome ASC'],
    'nome_desc' => ['Nome Z-A',        'c.nome DESC'],
    'perigo'    => ['Mais perigosos',  'c.nivel_perigo DESC, c.nome ASC'],
    'recentes'  => ['Mais recentes',   'c.id DESC'],
];
$ordem = array_key_exists($_GET['ordem'] ?? '', $ordens) ? $_GET['ordem'] : 'nome_asc';

$clausula = '';
$like     = null;
if ($busca !== '') {
    $clausula = 'WHERE c.nome LIKE :busca';
    $like     = '%' . addcslashes($busca, '%_\\') . '%';
}

$st = $pdo->prepare("SELECT COUNT(*) FROM cursos c $clausula");
if ($like !== null) {
    $st->bindValue(':busca', $like);
}
$st->execute();
$total   = (int) $st->fetchColumn();
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($pagina, $paginas);

$sql = "SELECT c.id, c.nome, c.descricao, c.mestre, c.nivel_perigo, c.vagas,
               (SELECT COUNT(*) FROM gatos g WHERE g.curso_id = c.id AND g.status <> 'aposentado') AS ocupadas
          FROM cursos c
          $clausula
          ORDER BY {$ordens[$ordem][1]}
          LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
if ($like !== null) {
    $st->bindValue(':busca', $like);
}
$st->bindValue(':limite', POR_PAGINA, PDO::PARAM_INT);
$st->bindValue(':offset', ($pagina - 1) * POR_PAGINA, PDO::PARAM_INT);
$st->execute();
$cursos = $st->fetchAll();
$mantem = ['busca' => $busca, 'ordem' => $ordem];

require __DIR__ . '/../includes/cabecalho.php';
?>
<div class="titulo-acao">
    <h1>Cursos</h1>
    <a class="botao" href="cadastrar.php">Novo curso</a>
</div>

<form method="get" class="filtros" role="search">
    <div>
        <label for="busca">Buscar pelo nome do curso</label>
        <input type="search" id="busca" name="busca" value="<?= e($busca) ?>" placeholder="ex.: laser">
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

<p class="resumo"><?= $total ?> curso(s). Página <?= $pagina ?> de <?= $paginas ?>.</p>

<?php if (!$cursos): ?>
    <p class="vazio">Nenhum curso encontrado. Tente outro nome ou clique em Limpar.</p>
<?php else: ?>
    <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Curso</th><th>Mestre</th><th>Perigo</th><th>Vagas ocupadas</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cursos as $c): ?>
                <tr>
                    <td><strong><?= e($c['nome']) ?></strong><br><small><?= e($c['descricao']) ?></small></td>
                    <td><?= e($c['mestre']) ?></td>
                    <td><?= (int) $c['nivel_perigo'] ?>/5</td>
                    <td><?= (int) $c['ocupadas'] ?> de <?= (int) $c['vagas'] ?></td>
                    <td class="celula-acoes">
                        <a href="editar.php?id=<?= (int) $c['id'] ?>">Editar</a>
                        <a class="perigo" href="excluir.php?id=<?= (int) $c['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= paginacao($total, $pagina, POR_PAGINA, $mantem) ?>
<?php endif; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
