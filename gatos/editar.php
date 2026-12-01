<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/validacao.php';

$raiz     = '../';
$titulo   = 'Editar gato';
$editando = true;
$erros    = [];

// 1) Identifica o registro pelo ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    flash('erro', 'Gato não identificado.');
    redirecionar('listar.php');
}

// 2) Busca os dados no banco
$st = $pdo->prepare('SELECT * FROM gatos WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$gato = $st->fetch();
if (!$gato) {
    flash('erro', 'Gato não encontrado.');
    redirecionar('listar.php');
}

$acao   = 'editar.php?id=' . $id;
$dados  = $gato;                       // 3) Preenche o formulário
$cursos = $pdo->query('SELECT id, nome, nivel_perigo FROM cursos ORDER BY nome')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        // 4) Valida os novos dados
        [$erros, $dados] = validar_gato($pdo, $_POST, $id, $gato['faixa']);

        if (!$erros) {
            try {
                // 5) Executa o UPDATE
                $sql = 'UPDATE gatos
                           SET nome = :nome, email = :email, vidas_restantes = :vidas, faixa = :faixa,
                               status = :status, curso_id = :curso, data_matricula = :data
                         WHERE id = :id';
                $st = $pdo->prepare($sql);
                $st->bindValue(':nome', $dados['nome']);
                $st->bindValue(':email', $dados['email']);
                $st->bindValue(':vidas', (int) $dados['vidas_restantes'], PDO::PARAM_INT);
                $st->bindValue(':faixa', $dados['faixa']);
                $st->bindValue(':status', $dados['status']);
                $st->bindValue(':curso', (int) $dados['curso_id'], PDO::PARAM_INT);
                $st->bindValue(':data', $dados['data_matricula']);
                $st->bindValue(':id', $id, PDO::PARAM_INT);
                $st->execute();

                flash('sucesso', 'Dados de "' . $dados['nome'] . '" atualizados.');
                redirecionar('listar.php');
            } catch (PDOException $ex) {
                $erros[] = $ex->getCode() === '23000'
                    ? 'Já existe um gato cadastrado com este e-mail.'
                    : 'Não foi possível salvar. Tente novamente.';
                error_log($ex->getMessage());
            }
        }
    }
}

require __DIR__ . '/../includes/cabecalho.php';
?>
<h1>Editar <?= e($gato['nome']) ?></h1>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
