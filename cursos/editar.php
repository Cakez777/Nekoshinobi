<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/validacao.php';

$raiz     = '../';
$titulo   = 'Editar curso';
$editando = true;
$erros    = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    flash('erro', 'Curso não identificado.');
    redirecionar('listar.php');
}

$st = $pdo->prepare('SELECT * FROM cursos WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$curso = $st->fetch();
if (!$curso) {
    flash('erro', 'Curso não encontrado.');
    redirecionar('listar.php');
}

$acao  = 'editar.php?id=' . $id;
$dados = $curso;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        [$erros, $dados] = validar_curso($pdo, $_POST, $id);
        if (!$erros) {
            try {
                $st = $pdo->prepare('UPDATE cursos
                                        SET nome = :nome, descricao = :descricao, mestre = :mestre,
                                            nivel_perigo = :perigo, vagas = :vagas
                                      WHERE id = :id');
                $st->bindValue(':nome', $dados['nome']);
                $st->bindValue(':descricao', $dados['descricao']);
                $st->bindValue(':mestre', $dados['mestre']);
                $st->bindValue(':perigo', (int) $dados['nivel_perigo'], PDO::PARAM_INT);
                $st->bindValue(':vagas', (int) $dados['vagas'], PDO::PARAM_INT);
                $st->bindValue(':id', $id, PDO::PARAM_INT);
                $st->execute();
                flash('sucesso', 'Curso "' . $dados['nome'] . '" atualizado.');
                redirecionar('listar.php');
            } catch (PDOException $ex) {
                $erros[] = $ex->getCode() === '23000' ? 'Já existe um curso com este nome.' : 'Não foi possível salvar. Tente novamente.';
                error_log($ex->getMessage());
            }
        }
    }
}

require __DIR__ . '/../includes/cabecalho.php';
?>
<h1>Editar curso</h1>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
