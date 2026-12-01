<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/validacao.php';

$raiz     = '../';
$titulo   = 'Novo curso';
$editando = false;
$acao     = 'cadastrar.php';
$erros    = [];
$dados    = ['nome' => '', 'descricao' => '', 'mestre' => '', 'nivel_perigo' => '1', 'vagas' => '10'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        [$erros, $dados] = validar_curso($pdo, $_POST);
        if (!$erros) {
            try {
                $st = $pdo->prepare('INSERT INTO cursos (nome, descricao, mestre, nivel_perigo, vagas)
                                     VALUES (:nome, :descricao, :mestre, :perigo, :vagas)');
                $st->bindValue(':nome', $dados['nome']);
                $st->bindValue(':descricao', $dados['descricao']);
                $st->bindValue(':mestre', $dados['mestre']);
                $st->bindValue(':perigo', (int) $dados['nivel_perigo'], PDO::PARAM_INT);
                $st->bindValue(':vagas', (int) $dados['vagas'], PDO::PARAM_INT);
                $st->execute();
                flash('sucesso', 'Curso "' . $dados['nome'] . '" criado.');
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
<h1>Novo curso</h1>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
