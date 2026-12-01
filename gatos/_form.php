<?php
/**
 * Formulário compartilhado entre cadastrar.php e editar.php.
 * Variáveis esperadas: $dados, $erros, $cursos, $editando (bool), $acao (URL do POST).
 */
?>
<?php if ($erros): ?>
    <div class="aviso aviso-erro" role="alert">
        <strong>Corrija os pontos abaixo:</strong>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($acao) ?>" class="formulario" novalidate>
    <?= csrf_campo() ?>

    <label for="nome">Nome do gato</label>
    <input type="text" id="nome" name="nome" maxlength="80" value="<?= e($dados['nome']) ?>" required>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="120" value="<?= e($dados['email']) ?>" required>

    <div class="linha">
        <div>
            <label for="vidas_restantes">Vidas restantes (1 a 9)</label>
            <input type="number" id="vidas_restantes" name="vidas_restantes" min="1" max="9" value="<?= e($dados['vidas_restantes']) ?>" required>
        </div>
        <div>
            <label for="data_matricula">Data da matrícula</label>
            <input type="date" id="data_matricula" name="data_matricula" max="<?= e(date('Y-m-d')) ?>" value="<?= e($dados['data_matricula']) ?>" required>
        </div>
    </div>

    <label for="curso_id">Curso</label>
    <select id="curso_id" name="curso_id" required>
        <option value="">Selecione um curso</option>
        <?php foreach ($cursos as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (string) $dados['curso_id'] === (string) $c['id'] ? 'selected' : '' ?>>
                <?= e($c['nome']) ?> (perigo <?= (int) $c['nivel_perigo'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <div class="linha">
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (STATUS as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= $dados['status'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <?php if ($editando): ?>
                <label for="faixa">Faixa</label>
                <select id="faixa" name="faixa">
                    <?php foreach (FAIXAS as $valor => $rotulo): ?>
                        <option value="<?= e($valor) ?>" <?= $dados['faixa'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php else: ?>
                <label>Faixa</label>
                <p class="dica">Toda matrícula começa na faixa branca.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="acoes">
        <button type="submit" class="botao"><?= $editando ? 'Salvar alterações' : 'Matricular gato' ?></button>
        <a class="botao botao-claro" href="listar.php">Cancelar</a>
    </div>
</form>
