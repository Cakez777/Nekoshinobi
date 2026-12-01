<?php
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/includes/funcoes.php';

$raiz   = '';
$titulo = 'Sobre';

$mestres = $pdo->query('SELECT DISTINCT mestre, nome FROM cursos ORDER BY mestre')->fetchAll();

require __DIR__ . '/includes/cabecalho.php';
?>
<h1>Sobre a Nekoshinobi</h1>

<section class="secao">
    <h2>História</h2>
    <p>A universidade nasceu numa noite sem lua, quando o gato Mestre Sombra-da-Lua percebeu que todo mundo sabia cair de pé, mas ninguém sabia chegar em silêncio. Ele reuniu sete gatos de rua num telhado de Curitiba e fundou o primeiro dojo. Hoje são cinco cursos, 15 gatos de exemplo e um respeito enorme por caixas de papelão.</p>
</section>

<section class="secao">
    <h2>Missão, visão e valores</h2>
    <div class="grade">
        <div class="cartao"><h3>Missão</h3><p>Formar gatos ninjas capazes de agir com furtividade, precisão e muita elegância.</p></div>
        <div class="cartao"><h3>Visão</h3><p>Ser a universidade felina mais respeitada de todos os telhados do continente.</p></div>
        <div class="cartao"><h3>Valores</h3><p>Silêncio, paciência, honra e o direito sagrado à soneca depois do treino.</p></div>
    </div>
</section>

<section class="secao">
    <h2>Estrutura</h2>
    <p>O campus tem um dojo principal (o sofá), uma pista de obstáculos (a estante) e a Torre de Cortinas, usada nas provas de escalada. A cozinha só pode ser visitada pelos cursos de nível 5.</p>
</section>

<section class="secao">
    <h2>Professores</h2>
    <ul class="diferenciais">
        <?php foreach ($mestres as $m): ?>
            <li><strong><?= e($m['mestre']) ?></strong>, responsável por <?= e($m['nome']) ?>.</li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="secao">
    <h2>Curiosidades</h2>
    <ul class="diferenciais">
        <li>A faixa preta só é entregue a quem consegue passar por um vaso de cristal sem derrubá-lo.</li>
        <li>Os gatos têm no máximo nove vidas. O sistema não deixa ninguém ter dez.</li>
        <li>O mascote da universidade é um gato com bandana rosa, e ele nunca foi visto entrando na sala.</li>
    </ul>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
