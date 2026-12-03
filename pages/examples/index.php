<?php
use function Cornerstone\escape;
$title = 'Read the code. Open the page.';
$current = 'examples';
require __DIR__ . '/../../partials/header.php';
?>
<main id="main" class="examples-main">
    <header class="page-intro"><p class="eyebrow">Working examples</p><h1>Read the code.<br><em>Open the page.</em></h1><p>Each example shows a complete file included in the starter. Read it, then open the page it makes.</p></header>
    <?php foreach (['hello', 'includes', 'greeting', 'redirects'] as $key): $example = exampleFiles()[$key]; ?>
    <section class="example-section" id="<?= escape($key) ?>">
        <div class="section-heading"><h2><?= escape($example['label']) ?></h2><a class="text-link" href="<?= escape($site->url($example['url'])) ?>"><?= $key === 'redirects' ? 'Try the redirect' : 'Open the page' ?></a></div>
        <div class="example-window"><div class="window-bar"><span><?= escape($example['file']) ?></span><a href="<?= escape($site->url('/examples/source?example=' . $key)) ?>">View source</a></div><?php exampleCode($key); ?></div>
        <?php if ($key === 'hello'): ?><p class="caption">No layout or styling required. Just a complete HTML document in a PHP file.</p><?php endif; ?>
        <?php if ($key === 'includes'): ?><p class="caption">The two shared files: <a href="<?= escape($site->url('/examples/source?example=header')) ?>">header</a> and <a href="<?= escape($site->url('/examples/source?example=footer')) ?>">footer</a>. Both are ordinary PHP.</p><?php endif; ?>
        <?php if ($key === 'greeting'): ?><p class="caption">Try a name in the form. The value is escaped before it becomes HTML.</p><?php endif; ?>
        <?php if ($key === 'redirects'): ?><p class="caption">An exact old-to-new mapping. <a href="<?= escape($site->url('/docs/redirects')) ?>">Read the few rules</a>.</p><?php endif; ?>
    </section>
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
