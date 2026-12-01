<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';

$raiz   = '../';
$titulo = 'Excluir gato';

// Identifica o registro (GET para mostrar a confirmação, POST para executar)
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    flash('erro', 'Gato não identificado.');
    redirecionar('listar.php');
}

$st = $pdo->prepare('SELECT g.id, g.nome, g.email, c.nome AS curso
                       FROM gatos g INNER JOIN cursos c ON c.id = g.curso_id
                      WHERE g.id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$gato = $st->fetch();
if (!$gato) {
    flash('erro', 'Gato não encontrado.');
    redirecionar('listar.php');
}

// Só exclui depois da confirmação (POST com token válido)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        flash('erro', 'Sessão expirada. Tente novamente.');
        redirecionar('listar.php');
    }
    $st = $pdo->prepare('DELETE FROM gatos WHERE id = :id');
    $st->bindValue(':id', $id, PDO::PARAM_INT);
    $st->execute();

    flash('sucesso', 'Gato "' . $gato['nome'] . '" removido da universidade.');
    redirecionar('listar.php');
}

require __DIR__ . '/../includes/cabecalho.php';
?>
<h1>Excluir gato</h1>
<div class="confirmacao">
    <p>Você está prestes a remover <strong><?= e($gato['nome']) ?></strong> (<?= e($gato['email']) ?>), matriculado em <?= e($gato['curso']) ?>.</p>
    <p>Esta ação não pode ser desfeita.</p>
    <form method="post" action="excluir.php">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= (int) $gato['id'] ?>">
        <div class="acoes">
            <button type="submit" class="botao botao-perigo">Sim, excluir</button>
            <a class="botao botao-claro" href="listar.php">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
