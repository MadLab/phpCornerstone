<?php
use function Cornerstone\escape;
$title = 'This site is your starting point.';
require __DIR__ . '/../partials/header.php';
?>
<main id="main" class="download-main prose">
    <p class="eyebrow">Make it yours</p>
    <h1>This site is your<br><em>starting point.</em></h1>
    <p class="lede">The pages, the styles, the examples, and the small core underneath. All in one folder.</p>
    <?php if (is_file(__DIR__ . '/../public/assets/phpcornerstone.zip')): ?>
        <a class="button" href="<?= escape($site->url('/assets/phpcornerstone.zip')) ?>" download>Download the starter</a>
        <p class="small-note">Version 1.0.1 · PHP 8.3+ · Everything included</p>
    <?php else: ?>
        <p class="note">You’re running a copy of the starter already. Everything you need is in this folder. Start by editing <code>pages/index.php</code>.</p>
    <?php endif; ?>
    <h2>Unzip. Start PHP. Open your browser.</h2>
    <pre tabindex="0"><code>cd phpcornerstone
php -S localhost:3000 -t public tools/server.php</code></pre>
    <p>Visit <code>http://localhost:3000</code>. Edit <code>pages/index.php</code> to change the homepage. Add a PHP file to make another page.</p>
    <p>No Composer install, database setup, or frontend build is needed for the download. You only need a working PHP installation.</p>
    <p><a href="<?= escape($site->url('/docs')) ?>">Read the getting-started guide</a> or <a href="<?= escape($site->url('/examples')) ?>">understand it through the examples</a> before downloading anything.</p>
    <h2>Start a site with Composer.</h2>
    <p>Prefer the command line? Install the starter directly from GitHub:</p>
    <pre tabindex="0"><code>composer create-project --repository='{&quot;type&quot;:&quot;vcs&quot;,&quot;url&quot;:&quot;https://github.com/MadLab/phpCornerstone&quot;}' madlab/phpcornerstone my-site &quot;^1.0.1&quot;
cd my-site
composer start</code></pre>
    <p>Already have a PHP project? <a href="<?= escape($site->url('/docs/pages#composer')) ?>">Add just the routing</a> with Composer.</p>
    <p>Free and open source under the MIT license. <a href="https://github.com/MadLab/phpCornerstone">Browse the code on GitHub</a>.</p>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
