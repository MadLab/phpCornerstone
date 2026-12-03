<?php
use function Cornerstone\escape;
$title = 'A website, one file at a time.';
$docPath = '/docs';
require __DIR__ . '/../../partials/docs-header.php';
?>
<p class="lede">If you know a little PHP, you know enough to get started. You can understand the whole idea right here.</p>
<h2>Put a PHP file in pages/.</h2>
<p>Cornerstone makes a URL from its name. <code>pages/about.php</code> becomes <code>/about</code>. A folder’s <code>index.php</code> becomes the folder’s address.</p>
<div class="code-block"><?php exampleCode('hello'); ?></div>
<p><a href="<?= escape($site->url('/examples/hello')) ?>">Open the page this code makes</a>. That is a real page running on this site, with no controller or template setup.</p>
<h2>Want to try it yourself?</h2>
<ol class="steps">
    <li><strong>Download and unzip this site.</strong><p><a href="<?= escape($site->url('/download')) ?>">Get the starter</a>. It includes the core, these docs, and the examples. You need PHP 8.3 or newer; Composer and Node aren’t required.</p></li>
    <li><strong>Start PHP in the unzipped folder.</strong><pre tabindex="0"><code>php -S localhost:3000 -t public tools/server.php</code></pre><p>Open <code>http://localhost:3000</code> in your browser. This built-in server is for local development only.</p></li>
    <li><strong>Make it yours.</strong><p>Edit <code>pages/index.php</code>, or create <code>pages/about.php</code> and visit <code>/about</code>. Refresh to see your change. There’s nothing to compile.</p></li>
</ol>
<h2>What’s in the folder?</h2>
<pre tabindex="0"><code>pages/        Your PHP pages
partials/     Shared pieces, like a header and footer
public/       The web root; images and CSS go in assets/
errors/       Your 404 page
src/          The small Cornerstone router
config.php    A couple of settings
redirects.php Optional old-to-new addresses</code></pre>
<p>Only <code>public/</code> belongs on the public side of your web server. Cornerstone renders pages from outside it. <a href="<?= escape($site->url('/docs/hosting')) ?>">See the hosting instructions</a>.</p>
<h2>As much organization as you need.</h2>
<p>Keep a small page in one file. Share markup with PHP includes. Move data or logic into separate files when that helps. Cornerstone doesn’t require models, controllers, or a new template language.</p>
<p class="next-link"><a href="<?= escape($site->url('/docs/pages')) ?>">Next: pages, headers, and footers</a></p>
<?php require __DIR__ . '/../../partials/docs-footer.php'; ?>
