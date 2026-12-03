<?php
use function Cornerstone\escape;
$key = is_string($_GET['example'] ?? null) ? $_GET['example'] : '';
$example = exampleFiles()[$key] ?? null;
if ($example === null) {
    http_response_code(404);
    require __DIR__ . '/../../errors/404.php';
    return;
}
$title = $example['label'] . ' — source';
$current = 'examples';
require __DIR__ . '/../../partials/header.php';
?>
<main id="main" class="source-main">
    <header class="page-intro"><p class="eyebrow">The actual source</p><h1><?= escape($example['label']) ?></h1><p>Read the whole file. This is the code the example uses, not a separately maintained copy.</p></header>
    <div class="example-window"><div class="window-bar"><span><?= escape($example['file']) ?></span><a href="<?= escape($site->url($example['url'])) ?>">Open the example</a></div><?php exampleCode($key); ?></div>
    <p class="source-back"><a href="<?= escape($site->url('/examples')) ?>">Back to all examples</a></p>
</main>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
