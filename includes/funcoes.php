<?php
/**
 * Funções auxiliares: sessão, escape de HTML, mensagens, CSRF e paginação.
 * Deve ser incluído ANTES de qualquer saída HTML (usa session_start).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const FAIXAS = ['branca' => 'Branca', 'amarela' => 'Amarela', 'verde' => 'Verde', 'roxa' => 'Roxa', 'preta' => 'Preta'];
const STATUS = ['ativo' => 'Ativo', 'em_missao' => 'Em missão', 'aposentado' => 'Aposentado'];
const POR_PAGINA = 5;

/** Escapa texto antes de exibir no HTML (proteção contra XSS). */
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Guarda uma mensagem para ser mostrada na próxima página. */
function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function flash_exibir(): void
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        echo '<div class="aviso aviso-' . e($f['tipo']) . '" role="status">' . e($f['msg']) . '</div>';
    }
    unset($_SESSION['flash']);
}

function redirecionar(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ---------- CSRF: garante que o POST veio de um formulário do próprio site ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valido(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

/** Posição da faixa na hierarquia (branca = 0 ... preta = 4). */
function indice_faixa(string $faixa): int
{
    $i = array_search($faixa, array_keys(FAIXAS), true);
    return $i === false ? -1 : $i;
}

/** Monta a query string preservando pesquisa, filtros e ordenação. */
function url_com(array $params, array $sobrescrever = []): string
{
    $q = array_merge($params, $sobrescrever);
    $q = array_filter($q, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($q);
}

/** Desenha os links de paginação mantendo os demais parâmetros da URL. */
function paginacao(int $total, int $pagina, int $porPagina, array $params): string
{
    $paginas = max(1, (int) ceil($total / $porPagina));
    if ($paginas === 1) {
        return '';
    }
    $html = '<nav class="paginacao" aria-label="Paginação">';
    if ($pagina > 1) {
        $html .= '<a href="' . e(url_com($params, ['pagina' => $pagina - 1])) . '">Anterior</a>';
    }
    for ($p = 1; $p <= $paginas; $p++) {
        if ($p === $pagina) {
            $html .= '<span class="atual" aria-current="page">' . $p . '</span>';
        } else {
            $html .= '<a href="' . e(url_com($params, ['pagina' => $p])) . '">' . $p . '</a>';
        }
    }
    if ($pagina < $paginas) {
        $html .= '<a href="' . e(url_com($params, ['pagina' => $pagina + 1])) . '">Próxima</a>';
    }
    return $html . '</nav>';
}
