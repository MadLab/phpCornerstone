<?php
use function Cornerstone\escape;
$title = 'Clean URLs. Clear rules.';
$docPath = '/docs/urls';
require __DIR__ . '/../../partials/docs-header.php';
?>
<p class="lede">The file structure is the route map. There’s no second list to keep up to date.</p>
<table><thead><tr><th>File</th><th>URL</th></tr></thead><tbody>
<tr><td><code>pages/index.php</code></td><td><code>/</code></td></tr>
<tr><td><code>pages/about.php</code></td><td><code>/about</code></td></tr>
<tr><td><code>pages/docs/index.php</code></td><td><code>/docs</code></td></tr>
<tr><td><code>pages/docs/urls.php</code></td><td><code>/docs/urls</code></td></tr>
</tbody></table>
<h2>One preferred path.</h2>
<p>Page URLs have no trailing slash, except the homepage. For an existing page, <code>/about/</code> and <code>/about.php</code> redirect to <code>/about</code>. A folder’s <code>/docs/index.php</code> and <code>/docs/index</code> redirect to <code>/docs</code>.</p>
<p>These automatic redirects use 308, preserving the request method and query string. Explicit redirects run first. Missing paths return 404 without a speculative redirect.</p>
<h2>Queries don’t choose the page.</h2>
<p><code>/examples/greeting?name=Sam</code> loads the same page as <code>/examples/greeting</code>. PHP makes the value available in <code>$_GET['name']</code>.</p>
<h2>Names are literal and case-sensitive.</h2>
<p>Prefer lowercase words and hyphens. Unicode filenames work with UTF-8 URLs. Spaces, control characters, percent signs, backslashes, and hidden path segments are not supported. Malformed encoding, encoded slashes, and ambiguous paths are rejected with 400.</p>
<p>Two files cannot claim the same URL. Don’t create both <code>pages/about.php</code> and <code>pages/about/index.php</code>. Cornerstone reports the conflict in the server log and returns a 500 rather than silently picking one.</p>
<h2>A page that isn’t there.</h2>
<p>Edit <code>errors/404.php</code> to change the missing-page screen. It receives the same <code>$site</code> helper as other pages and returns a real HTTP 404. <a href="<?= escape($site->url('/this-page-is-not-here')) ?>">See this site’s 404 page</a>.</p>
<h2>Links that work in a subdirectory.</h2>
<p>At a domain root, <code>href="/about"</code> is fine. If the site lives under <code>/my-site</code>, set <code>base_path</code> in <code>config.php</code> and use the helper available in every page:</p>
<?php code(<<<'EXAMPLE'
<a href="<?= Cornerstone\escape($site->url('/about')) ?>">About</a>
EXAMPLE); ?>
<p>The helper adds the configured prefix. It doesn’t infer a host from request headers. Configure HTTPS and your preferred hostname on your web server; see <a href="<?= escape($site->url('/docs/hosting')) ?>">hosting</a>.</p>
<p class="next-link"><a href="<?= escape($site->url('/docs/redirects')) ?>">Next: move an address</a></p>
<?php require __DIR__ . '/../../partials/docs-footer.php'; ?>
