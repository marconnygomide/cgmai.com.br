<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($tituloPagina ?? 'CGM AI — Inteligência artificial para empresas') ?></title>
<meta name="description" content="Agentes de IA, MCP, RAG e atendimento automático no WhatsApp e no Instagram. A CGM AI coloca a inteligência artificial para trabalhar pela sua empresa.">
<meta property="og:type" content="website">
<meta property="og:title" content="CGM AI — Inteligência artificial para empresas">
<meta property="og:description" content="Agentes de IA, MCP, RAG e atendimento automático no WhatsApp e no Instagram.">
<meta property="og:url" content="https://cgmai.com.br/">
<meta property="og:locale" content="pt_BR">
<meta name="theme-color" content="#090d16">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css?v=<?= e((string) @filemtime(__DIR__ . '/../public/assets/css/site.css')) ?>">
<script src="/assets/js/site.js" defer></script>
</head>
<body>
<div id="fade" aria-hidden="true"></div>
