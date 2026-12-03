<?php
use function Cornerstone\escape;
$title ??= 'Clean URLs for simple PHP sites.';
$description ??= 'Write your pages in PHP and HTML. Cornerstone gives them clean URLs automatically. A small foundation for simple PHP websites.';
$current ??= '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= escape($description) ?>">
    <title>PHP Cornerstone - <?= escape(str_replace('. ', ': ', rtrim($title, '.'))) ?></title>
    <link rel="icon" href="<?= escape($site->url('/assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= escape($site->url('/assets/site.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="shell">
<header class="site-header">
    <a class="wordmark" href="<?= escape($site->url('/')) ?>" aria-label="PHP Cornerstone home"><img class="wordmark-cube" src="<?= escape($site->url('/assets/favicon.svg')) ?>" width="30" height="33" alt=""><span><span class="wordmark-php">php</span><span class="wordmark-name">Cornerstone</span></span></a>
    <nav aria-label="Main navigation">
        <a href="<?= escape($site->url('/docs')) ?>" <?= $current === 'docs' ? 'aria-current="page"' : '' ?>>Docs</a>
        <a href="<?= escape($site->url('/examples')) ?>" <?= $current === 'examples' ? 'aria-current="page"' : '' ?>>Examples</a>
        <a class="nav-download" href="<?= escape($site->url('/download')) ?>">Get Cornerstone</a>
    </nav>
</header>
