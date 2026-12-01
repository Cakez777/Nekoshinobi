<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$raiz   = '../';
$titulo = 'Excluir curso';

$id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    flash('erro', 'Curso não identificado.');
    redirecionar('listar.php');
}

$st = $pdo->prepare('SELECT c.id, c.nome, (SELECT COUNT(*) FROM gatos g WHERE g.curso_id = c.id) AS matriculados
                       FROM cursos c WHERE c.id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$curso = $st->fetch();
if (!$curso) {
    flash('erro', 'Curso não encontrado.');
    redirecionar('listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        flash('erro', 'Sessão expirada. Tente novamente.');
        redirecionar('listar.php');
    }
    // R1: curso com gatos matriculados não pode ser excluído
    if ((int) $curso['matriculados'] > 0) {
        flash('erro', 'O curso "' . $curso['nome'] . '" ainda tem ' . $curso['matriculados'] . ' gato(s) matriculado(s). Transfira ou exclua esses gatos primeiro.');
        redirecionar('listar.php');
    }
    try {
        $st = $pdo->prepare('DELETE FROM cursos WHERE id = :id');
        $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        flash('sucesso', 'Curso "' . $curso['nome'] . '" excluído.');
    } catch (PDOException $ex) {
        // A FOREIGN KEY (ON DELETE RESTRICT) é a segunda barreira, caso alguém se matricule neste instante
        flash('erro', 'Não foi possível excluir: o curso está em uso.');
        error_log($ex->getMessage());
    }
    redirecionar('listar.php');
}

require __DIR__ . '/../includes/cabecalho.php';
?>
<h1>Excluir curso</h1>
<div class="confirmacao">
    <p>Você está prestes a excluir o curso <strong><?= e($curso['nome']) ?></strong>.</p>
    <?php if ((int) $curso['matriculados'] > 0): ?>
        <p class="aviso aviso-erro">Este curso tem <?= (int) $curso['matriculados'] ?> gato(s) matriculado(s) e não poderá ser excluído até que eles sejam transferidos ou removidos.</p>
    <?php else: ?>
        <p>Esta ação não pode ser desfeita.</p>
    <?php endif; ?>
    <form method="post" action="excluir.php">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">
        <div class="acoes">
            <button type="submit" class="botao botao-perigo">Sim, excluir</button>
            <a class="botao botao-claro" href="listar.php">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
