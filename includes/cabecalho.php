<?php
/** Cabeçalho comum. Antes de incluir, defina $titulo e $raiz ('' na raiz, '../' nas subpastas). */
$raiz   = $raiz   ?? '';
$titulo = $titulo ?? 'Início';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Universidade Nekoshinobi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho+B1:wght@700;800&family=Zen+Maru+Gothic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($raiz) ?>assets/css/estilo.css">
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>
<header class="topo">
    <a class="marca" href="<?= e($raiz) ?>index.php">
        <img src="<?= e($raiz) ?>assets/img/gato-ninja.svg" alt="" width="44" height="40">
        <span>Nekoshinobi</span>
    </a>
    <nav class="menu" aria-label="Principal">
        <a href="<?= e($raiz) ?>index.php">Início</a>
        <a href="<?= e($raiz) ?>sobre.php">Sobre</a>
        <a href="<?= e($raiz) ?>gatos/listar.php">Gatos</a>
        <a href="<?= e($raiz) ?>cursos/listar.php">Cursos</a>
        <a href="<?= e($raiz) ?>dashboard.php">Dashboard</a>
    </nav>
</header>
<main id="conteudo" class="pagina">
<?php flash_exibir(); ?>
