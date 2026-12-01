<?php
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$raiz   = '';
$titulo = 'Dashboard';

// ---- Indicadores gerais (consultas sem entrada do usuário) ----
$totalGatos  = (int) $pdo->query('SELECT COUNT(*) FROM gatos')->fetchColumn();
$totalCursos = (int) $pdo->query('SELECT COUNT(*) FROM cursos')->fetchColumn();
$vagasTotais = (int) $pdo->query('SELECT COALESCE(SUM(vagas), 0) FROM cursos')->fetchColumn();
$ocupadas    = (int) $pdo->query("SELECT COUNT(*) FROM gatos WHERE status <> 'aposentado'")->fetchColumn();
$mediaVidas  = $pdo->query('SELECT AVG(vidas_restantes) FROM gatos')->fetchColumn();
$mediaVidas  = $mediaVidas === null ? '0,0' : number_format((float) $mediaVidas, 1, ',', '');

// ---- Gatos por faixa e por status (GROUP BY) ----
$porFaixa = array_fill_keys(array_keys(FAIXAS), 0);
foreach ($pdo->query('SELECT faixa, COUNT(*) AS total FROM gatos GROUP BY faixa') as $l) {
    $porFaixa[$l['faixa']] = (int) $l['total'];
}
$porStatus = array_fill_keys(array_keys(STATUS), 0);
foreach ($pdo->query('SELECT status, COUNT(*) AS total FROM gatos GROUP BY status') as $l) {
    $porStatus[$l['status']] = (int) $l['total'];
}

// ---- Ocupação de cada curso (LEFT JOIN conta só gatos não aposentados) ----
$cursos = $pdo->query("SELECT c.nome, c.vagas, c.nivel_perigo, COUNT(g.id) AS ocupadas
                         FROM cursos c
                         LEFT JOIN gatos g ON g.curso_id = c.id AND g.status <> 'aposentado'
                        GROUP BY c.id, c.nome, c.vagas, c.nivel_perigo
                        ORDER BY c.nome")->fetchAll();

// ---- Últimas matrículas ----
$recentes = $pdo->query('SELECT g.nome, g.faixa, g.data_matricula, c.nome AS curso
                           FROM gatos g INNER JOIN cursos c ON c.id = g.curso_id
                          ORDER BY g.data_matricula DESC, g.id DESC
                          LIMIT 5')->fetchAll();

/** Percentual inteiro entre 0 e 100 (evita divisão por zero). */
function pct(int $parte, int $todo): int
{
    return $todo > 0 ? min(100, (int) round($parte * 100 / $todo)) : 0;
}

require __DIR__ . '/includes/cabecalho.php';
?>
<link rel="stylesheet" href="assets/css/dashboard.css">

<h1>Painel do sensei</h1>
<p class="resumo">Visão geral da universidade, calculada ao vivo a partir do banco de dados.</p>

<section class="kpis" aria-label="Indicadores gerais">
    <div class="kpi"><span class="kpi-num"><?= $totalGatos ?></span><span class="kpi-rotulo">Gatos matriculados</span></div>
    <div class="kpi"><span class="kpi-num"><?= $totalCursos ?></span><span class="kpi-rotulo">Cursos</span></div>
    <div class="kpi"><span class="kpi-num"><?= $ocupadas ?> de <?= $vagasTotais ?></span><span class="kpi-rotulo">Vagas ocupadas (<?= pct($ocupadas, $vagasTotais) ?>%)</span></div>
    <div class="kpi"><span class="kpi-num"><?= e($mediaVidas) ?></span><span class="kpi-rotulo">Vidas restantes (média)</span></div>
</section>

<div class="duas-colunas">
    <section class="bloco" aria-labelledby="t-faixa">
        <h2 id="t-faixa">Gatos por faixa</h2>
        <?php foreach (FAIXAS as $chave => $rotulo): ?>
            <div class="barra-linha">
                <span class="barra-nome"><?= e($rotulo) ?></span>
                <div class="barra" role="img" aria-label="<?= e($rotulo) ?>: <?= $porFaixa[$chave] ?> gato(s)"><span class="b-<?= e($chave) ?>" style="width: <?= pct($porFaixa[$chave], $totalGatos) ?>%"></span></div>
                <span class="barra-valor"><?= $porFaixa[$chave] ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="bloco" aria-labelledby="t-status">
        <h2 id="t-status">Gatos por status</h2>
        <?php foreach (STATUS as $chave => $rotulo): ?>
            <div class="barra-linha">
                <span class="barra-nome"><?= e($rotulo) ?></span>
                <div class="barra" role="img" aria-label="<?= e($rotulo) ?>: <?= $porStatus[$chave] ?> gato(s)"><span class="b-status" style="width: <?= pct($porStatus[$chave], $totalGatos) ?>%"></span></div>
                <span class="barra-valor"><?= $porStatus[$chave] ?></span>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<section class="bloco largo" aria-labelledby="t-cursos">
    <h2 id="t-cursos">Ocupação dos cursos</h2>
    <?php foreach ($cursos as $c): $p = pct((int) $c['ocupadas'], (int) $c['vagas']); ?>
        <div class="barra-linha">
            <span class="barra-nome larga"><?= e($c['nome']) ?> <small>(perigo <?= (int) $c['nivel_perigo'] ?>)</small></span>
            <div class="barra" role="img" aria-label="<?= e($c['nome']) ?>: <?= (int) $c['ocupadas'] ?> de <?= (int) $c['vagas'] ?> vagas"><span class="<?= $p >= 100 ? 'b-lotado' : 'b-curso' ?>" style="width: <?= $p ?>%"></span></div>
            <span class="barra-valor"><?= (int) $c['ocupadas'] ?>/<?= (int) $c['vagas'] ?><?= $p >= 100 ? ' (lotado)' : '' ?></span>
        </div>
    <?php endforeach; ?>
</section>

<section class="bloco" aria-labelledby="t-recentes">
    <h2 id="t-recentes">Últimas matrículas</h2>
    <div class="tabela-rolagem">
        <table class="tabela">
            <thead><tr><th>Gato</th><th>Curso</th><th>Faixa</th><th>Matrícula</th></tr></thead>
            <tbody>
            <?php foreach ($recentes as $r): ?>
                <tr>
                    <td><?= e($r['nome']) ?></td>
                    <td><?= e($r['curso']) ?></td>
                    <td><span class="faixa faixa-<?= e($r['faixa']) ?>"><?= e(FAIXAS[$r['faixa']]) ?></span></td>
                    <td><?= e(date('d/m/Y', strtotime($r['data_matricula']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
