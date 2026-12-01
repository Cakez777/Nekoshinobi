<?php
/**
 * Validações e regras de negócio da Universidade Nekoshinobi.
 * Cada função devolve [array de erros, array de dados tratados].
 */

/** Valida os dados de um gato. $id = null no cadastro; $faixaAtual só na edição. */
function validar_gato(PDO $pdo, array $in, ?int $id = null, ?string $faixaAtual = null): array
{
    $dados = [
        'nome'            => trim((string) ($in['nome'] ?? '')),
        'email'           => trim((string) ($in['email'] ?? '')),
        'vidas_restantes' => trim((string) ($in['vidas_restantes'] ?? '')),
        'status'          => (string) ($in['status'] ?? ''),
        'curso_id'        => trim((string) ($in['curso_id'] ?? '')),
        'data_matricula'  => trim((string) ($in['data_matricula'] ?? '')),
        // R4: todo gato novo começa na faixa branca
        'faixa'           => $id === null ? 'branca' : (string) ($in['faixa'] ?? ''),
    ];
    $erros = [];

    // Nome
    if ($dados['nome'] === '') {
        $erros[] = 'Informe o nome do gato.';
    } elseif (mb_strlen($dados['nome']) < 3 || mb_strlen($dados['nome']) > 80) {
        $erros[] = 'O nome deve ter entre 3 e 80 caracteres.';
    }

    // E-mail (formato + unicidade)
    if ($dados['email'] === '') {
        $erros[] = 'Informe o e-mail.';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($dados['email']) > 120) {
        $erros[] = 'E-mail inválido.';
    } else {
        $st = $pdo->prepare('SELECT id FROM gatos WHERE email = :email AND id <> :id');
        $st->bindValue(':email', $dados['email']);
        $st->bindValue(':id', $id ?? 0, PDO::PARAM_INT);
        $st->execute();
        if ($st->fetch()) {
            $erros[] = 'Já existe um gato cadastrado com este e-mail.';
        }
    }

    // R3: gatos têm de 1 a 9 vidas
    $vidas = filter_var($dados['vidas_restantes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 9]]);
    if ($vidas === false) {
        $erros[] = 'As vidas restantes devem ser um número inteiro de 1 a 9.';
    }

    // Status
    if (!array_key_exists($dados['status'], STATUS)) {
        $erros[] = 'Status inválido.';
    }

    // Faixa (R4: na edição só pode manter ou subir uma faixa por vez)
    if (!array_key_exists($dados['faixa'], FAIXAS)) {
        $erros[] = 'Faixa inválida.';
    } elseif ($id !== null && $faixaAtual !== null) {
        $salto = indice_faixa($dados['faixa']) - indice_faixa($faixaAtual);
        if ($salto < 0 || $salto > 1) {
            $erros[] = 'A faixa só pode ser mantida ou promovida uma de cada vez (não é permitido rebaixar nem pular faixas).';
        }
    }

    // Data de matrícula (formato real e não pode estar no futuro)
    $data = DateTime::createFromFormat('Y-m-d', $dados['data_matricula']);
    if (!$data || $data->format('Y-m-d') !== $dados['data_matricula']) {
        $erros[] = 'Data de matrícula inválida.';
    } elseif ($dados['data_matricula'] > date('Y-m-d')) {
        $erros[] = 'A data de matrícula não pode estar no futuro.';
    }

    // Curso (existência + R2 vagas + R5 perigo x faixa)
    $cursoId = filter_var($dados['curso_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($cursoId === false) {
        $erros[] = 'Escolha um curso.';
    } else {
        $st = $pdo->prepare('SELECT id, nome, vagas, nivel_perigo FROM cursos WHERE id = :id');
        $st->bindValue(':id', $cursoId, PDO::PARAM_INT);
        $st->execute();
        $curso = $st->fetch();
        if (!$curso) {
            $erros[] = 'O curso escolhido não existe.';
        } else {
            // R5: cursos de perigo 4 ou 5 exigem faixa roxa ou preta
            if ((int) $curso['nivel_perigo'] >= 4 && indice_faixa($dados['faixa']) < 3) {
                $erros[] = 'O curso "' . $curso['nome'] . '" é perigoso (nível ' . $curso['nivel_perigo'] . ') e exige faixa roxa ou preta.';
            }
            // R2: não pode matricular em curso lotado (aposentados não ocupam vaga)
            if ($dados['status'] !== 'aposentado') {
                $st = $pdo->prepare("SELECT COUNT(*) FROM gatos WHERE curso_id = :curso AND status <> 'aposentado' AND id <> :id");
                $st->bindValue(':curso', $cursoId, PDO::PARAM_INT);
                $st->bindValue(':id', $id ?? 0, PDO::PARAM_INT);
                $st->execute();
                if ((int) $st->fetchColumn() >= (int) $curso['vagas']) {
                    $erros[] = 'O curso "' . $curso['nome'] . '" está lotado (' . $curso['vagas'] . ' vaga(s) ocupada(s)).';
                }
            }
        }
    }

    return [$erros, $dados];
}

/** Valida os dados de um curso. */
function validar_curso(PDO $pdo, array $in, ?int $id = null): array
{
    $dados = [
        'nome'         => trim((string) ($in['nome'] ?? '')),
        'descricao'    => trim((string) ($in['descricao'] ?? '')),
        'mestre'       => trim((string) ($in['mestre'] ?? '')),
        'nivel_perigo' => trim((string) ($in['nivel_perigo'] ?? '')),
        'vagas'        => trim((string) ($in['vagas'] ?? '')),
    ];
    $erros = [];

    if ($dados['nome'] === '' || mb_strlen($dados['nome']) < 3 || mb_strlen($dados['nome']) > 80) {
        $erros[] = 'O nome do curso é obrigatório e deve ter entre 3 e 80 caracteres.';
    } else {
        $st = $pdo->prepare('SELECT id FROM cursos WHERE nome = :nome AND id <> :id');
        $st->bindValue(':nome', $dados['nome']);
        $st->bindValue(':id', $id ?? 0, PDO::PARAM_INT);
        $st->execute();
        if ($st->fetch()) {
            $erros[] = 'Já existe um curso com este nome.';
        }
    }
    if ($dados['descricao'] === '' || mb_strlen($dados['descricao']) > 255) {
        $erros[] = 'A descrição é obrigatória (máximo de 255 caracteres).';
    }
    if ($dados['mestre'] === '' || mb_strlen($dados['mestre']) > 80) {
        $erros[] = 'Informe o mestre responsável (máximo de 80 caracteres).';
    }
    if (filter_var($dados['nivel_perigo'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]) === false) {
        $erros[] = 'O nível de perigo deve ser um número inteiro de 1 a 5.';
    }
    $vagas = filter_var($dados['vagas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
    if ($vagas === false) {
        $erros[] = 'As vagas devem ser um número inteiro de 1 a 50.';
    } elseif ($id !== null) {
        // Não permite reduzir vagas abaixo do número de gatos já matriculados (não aposentados)
        $st = $pdo->prepare("SELECT COUNT(*) FROM gatos WHERE curso_id = :id AND status <> 'aposentado'");
        $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        $ocupadas = (int) $st->fetchColumn();
        if ($vagas < $ocupadas) {
            $erros[] = "Não é possível reduzir para $vagas vagas: já existem $ocupadas gatos ativos neste curso.";
        }
    }

    return [$erros, $dados];
}
