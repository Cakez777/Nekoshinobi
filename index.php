<?php
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$raiz   = '';
$titulo = 'Início';

$cursos = $pdo->query('SELECT nome, descricao, mestre, nivel_perigo FROM cursos ORDER BY nivel_perigo DESC, nome LIMIT 3')->fetchAll();

require __DIR__ . '/includes/cabecalho.php';
?>
<section class="heroi">
    <div class="heroi-texto">
        <h1>Universidade dos Gatos Ninjas</h1>
        <p class="slogan">Nove vidas, zero barulho.</p>
        <p>Aqui, gatos aprendem a sumir do sofá, aparecer na geladeira e nunca, jamais, admitir que derrubaram o copo. Tema: <strong>ninjas felinos</strong>.</p>
        <div class="acoes">
            <a class="botao" href="gatos/cadastrar.php">Matricular um gato</a>
            <a class="botao botao-claro-escuro" href="sobre.php">Conhecer a universidade</a>
        </div>
    </div>
    <img class="heroi-gato" src="assets/img/gato-ninja.svg" alt="Gato ninja com bandana rosa: só os olhos verdes aparecem" width="320" height="288">
</section>

<section class="secao">
    <h2>Principais cursos</h2>
    <div class="grade">
        <?php foreach ($cursos as $c): ?>
            <article class="cartao">
                <h3><?= e($c['nome']) ?></h3>
                <p><?= e($c['descricao']) ?></p>
                <p class="meta">Com <?= e($c['mestre']) ?>. Perigo <?= (int) $c['nivel_perigo'] ?> de 5.</p>
            </article>
        <?php endforeach; ?>
    </div>
    <p><a href="cursos/listar.php">Ver todos os cursos</a></p>
</section>

<section class="secao">
    <h2>Por que estudar aqui</h2>
    <ul class="diferenciais">
        <li><strong>Faixas de verdade.</strong> Da branca à preta, ninguém pula etapa.</li>
        <li><strong>Mestres veteranos.</strong> Todos já sobreviveram a pelo menos um banho.</li>
        <li><strong>Cursos para todo nível de coragem.</strong> Do telhado tranquilo à cozinha vigiada.</li>
        <li><strong>Matrícula sem papelada.</strong> Basta um e-mail e uma boa desculpa.</li>
    </ul>
</section>

<section class="secao">
    <h2>Acesse o sistema</h2>
    <div class="grade">
        <a class="cartao cartao-link" href="gatos/listar.php"><h3>Gatos</h3><p>Pesquise, filtre e gerencie os gatos matriculados.</p></a>
        <a class="cartao cartao-link" href="cursos/listar.php"><h3>Cursos</h3><p>Veja vagas, mestres e nível de perigo de cada curso.</p></a>
        <a class="cartao cartao-link" href="dashboard.php"><h3>Dashboard</h3><p>Indicadores e gráficos da universidade.</p></a>
        <a class="cartao cartao-link" href="sobre.php"><h3>Sobre</h3><p>História, missão, valores e curiosidades.</p></a>
    </div>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
