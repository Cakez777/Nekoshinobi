<?php
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../includes/validacao.php';

$raiz     = '../';
$titulo   = 'Matricular gato';
$editando = false;
$acao     = 'cadastrar.php';
$erros    = [];
$dados    = [
    'nome' => '', 'email' => '', 'vidas_restantes' => '9', 'status' => 'ativo',
    'curso_id' => '', 'data_matricula' => date('Y-m-d'), 'faixa' => 'branca',
];

$cursos = $pdo->query('SELECT id, nome, nivel_perigo FROM cursos ORDER BY nome')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erros[] = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        [$erros, $dados] = validar_gato($pdo, $_POST);

        if (!$erros) {
            try {
                $sql = 'INSERT INTO gatos (nome, email, vidas_restantes, faixa, status, curso_id, data_matricula)
                        VALUES (:nome, :email, :vidas, :faixa, :status, :curso, :data)';
                $st = $pdo->prepare($sql);
                $st->bindValue(':nome', $dados['nome']);
                $st->bindValue(':email', $dados['email']);
                $st->bindValue(':vidas', (int) $dados['vidas_restantes'], PDO::PARAM_INT);
                $st->bindValue(':faixa', $dados['faixa']);
                $st->bindValue(':status', $dados['status']);
                $st->bindValue(':curso', (int) $dados['curso_id'], PDO::PARAM_INT);
                $st->bindValue(':data', $dados['data_matricula']);
                $st->execute();

                flash('sucesso', 'Gato "' . $dados['nome'] . '" matriculado com sucesso!');
                redirecionar('listar.php');
            } catch (PDOException $ex) {
                // 23000 = violação de integridade (ex.: e-mail duplicado numa corrida entre dois cadastros)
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
<h1>Matricular novo gato</h1>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../includes/rodape.php'; ?>
