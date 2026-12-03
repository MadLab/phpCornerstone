<?php
use function Cornerstone\escape;
$current = 'docs';
require __DIR__ . '/header.php';
$sections = [
    '/docs' => 'Start here',
    '/docs/pages' => 'Pages & includes',
    '/docs/urls' => 'URLs',
    '/docs/redirects' => 'Redirects',
    '/docs/hosting' => 'Put it online',
];
?>
<main id="main" class="docs-layout">
    <aside class="docs-nav"><p class="eyebrow">The short guide</p><nav aria-label="Documentation">
    <?php foreach ($sections as $path => $label): ?>
        <a href="<?= escape($site->url($path)) ?>" <?= ($docPath ?? '') === $path ? 'aria-current="page"' : '' ?>><?= escape($label) ?></a>
    <?php endforeach; ?>
    </nav><a class="docs-examples" href="<?= escape($site->url('/examples')) ?>">Working examples</a></aside>
    <article class="prose">
    <p class="eyebrow">Documentation</p>
    <h1><?= escape($title) ?></h1>
