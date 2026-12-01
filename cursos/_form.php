<?php
/** Formulário compartilhado de cursos. Variáveis: $dados, $erros, $editando, $acao. */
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

    <label for="nome">Nome do curso</label>
    <input type="text" id="nome" name="nome" maxlength="80" value="<?= e($dados['nome']) ?>" required>

    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="3" maxlength="255" required><?= e($dados['descricao']) ?></textarea>

    <label for="mestre">Mestre responsável</label>
    <input type="text" id="mestre" name="mestre" maxlength="80" value="<?= e($dados['mestre']) ?>" required>

    <div class="linha">
        <div>
            <label for="nivel_perigo">Nível de perigo (1 a 5)</label>
            <input type="number" id="nivel_perigo" name="nivel_perigo" min="1" max="5" value="<?= e($dados['nivel_perigo']) ?>" required>
        </div>
        <div>
            <label for="vagas">Vagas (1 a 50)</label>
            <input type="number" id="vagas" name="vagas" min="1" max="50" value="<?= e($dados['vagas']) ?>" required>
        </div>
    </div>

    <div class="acoes">
        <button type="submit" class="botao"><?= $editando ? 'Salvar alterações' : 'Criar curso' ?></button>
        <a class="botao botao-claro" href="listar.php">Cancelar</a>
    </div>
</form>
