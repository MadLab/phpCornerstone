<?php
use function Cornerstone\escape;
require __DIR__ . '/../partials/header.php';
?>
<main id="main">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">A small foundation for your next website</p>
            <h1>Clean URLs for<br><span>simple PHP sites.</span></h1>
            <p class="hero-description">Write your pages in PHP and HTML. Cornerstone gives them clean URLs automatically.</p>
            <p class="hero-detail">For when you know PHP and just want to make a website.</p>
            <div class="actions">
                <a class="button" href="#a-page">See how it works</a>
                <a class="text-link" href="<?= escape($site->url('/docs')) ?>">Read the guide</a>
            </div>
        </div>
    </section>
    <section class="first-example" id="a-page" aria-labelledby="page-title">
        <div class="how-it-works">
            <div>
                <h2 id="page-title">Add a file. It has a URL.</h2>
                <p>Put a PHP file in <code>pages/</code> and Cornerstone makes it a page. Folders become part of the address. There’s no route list to maintain.</p>
                <p>The <code>.php</code> stays in the filename, out of the URL.</p>
            </div>
            <div class="route-demo" aria-label="Files and their live URLs">
                <div class="route-demo-label"><span>Your file</span><span>Its URL</span></div>
                <dl class="mapping">
                    <div><dt>pages/index.php</dt><dd><a href="<?= escape($site->url('/')) ?>">/</a></dd></div>
                    <div><dt>pages/docs/index.php</dt><dd><a href="<?= escape($site->url('/docs')) ?>">/docs</a></dd></div>
                    <div><dt>pages/docs/urls.php</dt><dd><a href="<?= escape($site->url('/docs/urls')) ?>">/docs/urls</a></dd></div>
                </dl>
                <p>These are real pages on this site. Follow a URL to see one.</p>
            </div>
        </div>
        <div class="section-heading"><h3>A whole page, from file to browser.</h3></div>
        <div class="example-window">
            <div class="window-bar"><span>pages/examples/hello.php</span><a href="<?= escape($site->url('/examples/hello')) ?>">Open the page</a></div>
            <?php exampleCode('hello'); ?>
            <div class="window-foot"><span>Its address</span><a href="<?= escape($site->url('/examples/hello')) ?>">/examples/hello</a><span class="quiet">No route to register.</span></div>
        </div>
        <p class="caption">That’s the complete file. Open the page to see what it produces—nothing to download first.</p>
    </section>
    <section class="explanation" aria-labelledby="ordinary-title">
        <div><p class="eyebrow">Your pages, your PHP</p><h2 id="ordinary-title">Use what you already know.</h2></div>
        <div class="explanation-copy">
            <p>Write HTML, add PHP where you need it, and use includes for shared headers and footers. There’s no template language to learn.</p>
            <p>Organize your code however it makes sense to you. Bring in a library or connect to a database when you need one.</p>
            <a class="text-link" href="<?= escape($site->url('/examples')) ?>">See shared layouts and a little PHP</a>
        </div>
    </section>
    <section class="routing-details" aria-labelledby="routing-title">
        <div><p class="eyebrow">The useful basics</p><h2 id="routing-title">Small site. Proper URL handling.</h2></div>
        <div class="routing-list">
            <p><strong>One clean address.</strong> A page’s <code>.php</code> and trailing-slash addresses redirect to its clean URL.</p>
            <p><strong>Keep old links working.</strong> When a page moves, add its old and new addresses to the redirect file.</p>
            <p><strong>A helpful 404.</strong> Show your own page when an address doesn’t exist, with the correct 404 status.</p>
            <a class="text-link" href="<?= escape($site->url('/docs/urls')) ?>">Exactly how the URLs work</a>
        </div>
    </section>
    <section class="closing" aria-labelledby="closing-title">
        <p class="eyebrow">Ready to make something?</p>
        <h2 id="closing-title">This site is your starting point.</h2>
        <p>The download includes this website, the routing code, and every example you’ve seen. Change a page, keep what you need, and make it yours.</p>
        <a class="button" href="<?= escape($site->url('/download')) ?>">Get the starter</a>
        <p class="small-note">PHP 8.3 or newer. No database needed. No frontend build step required.</p>
        <p class="small-note"><a href="https://madlab.com/open-source">Explore more open-source software from MadLab</a>.</p>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
