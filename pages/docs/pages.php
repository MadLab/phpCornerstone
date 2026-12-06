<?php
use function Cornerstone\escape;
$title = 'Ordinary PHP. Shared pieces.';
$docPath = '/docs/pages';
require __DIR__ . '/../../partials/docs-header.php';
?>
<p class="lede">A page can be a complete HTML document. Or it can include a header and footer. It’s your PHP.</p>
<h2>Include what you want to reuse.</h2>
<p>This example shares its document structure with other pages. Edit the footer once and every page that includes it gets the change.</p>
<div class="code-block"><?php exampleCode('includes'); ?></div>
<p><a href="<?= escape($site->url('/examples/includes')) ?>">Open the resulting page</a> · <a href="<?= escape($site->url('/examples/source?example=header')) ?>">Read the header</a> · <a href="<?= escape($site->url('/examples/source?example=footer')) ?>">Read the footer</a></p>
<p><code>__DIR__</code> makes the include relative to the file containing it. No special layout syntax is involved. Variables set before an include are available inside it.</p>
<h2>Add a little behavior.</h2>
<p>Read a query parameter, loop over an array, call a service, or load your own code. You can connect to a database using PDO or your preferred PHP library; Cornerstone doesn’t require one or choose one for you. This example reads a name and safely puts it into HTML.</p>
<div class="code-block"><?php exampleCode('greeting'); ?></div>
<p><a href="<?= escape($site->url('/examples/greeting?name=friend')) ?>">Try the greeting</a>. You can change the name using its form.</p>
<h2>Escape text when it becomes HTML.</h2>
<p><code>Cornerstone\escape()</code> wraps PHP’s <code>htmlspecialchars()</code>. Use it for text and quoted HTML attributes. It does not make a URL safe to redirect to, or escape JavaScript, CSS, or SQL. Validate input for the place you use it.</p>
<h2 id="composer">Use Composer packages.</h2>
<p>The starter works without Composer. If you add packages with <code>composer require</code>, it loads Composer’s autoloader automatically.</p>
<h3>Add Cornerstone to an existing project.</h3>
<p>Install the package with Composer:</p>
<pre tabindex="0"><code>composer require madlab/phpcornerstone</code></pre>
<p>Create your own <code>pages/</code> directory and <code>public/index.php</code>:</p>
<?php code(<<<'BOOTSTRAP'
<?php
require dirname(__DIR__) . '/vendor/autoload.php';
Cornerstone\Site::run(dirname(__DIR__));
BOOTSTRAP); ?>
<p>Your page files belong in your own project, outside <code>vendor/</code>. The package supplies the router without replacing your site. Point your web server at <code>public/</code> and route page requests through its index file, using the <a href="<?= escape($site->url('/docs/hosting')) ?>">Apache or Nginx configuration</a>.</p>
<p>Follow the <a href="https://github.com/MadLab/phpCornerstone/blob/v1.0.2/docs/add-clean-urls.md">existing-site routing example</a> to try two pages, an old URL redirect, and a custom 404.</p>
<h2>Keep private code private.</h2>
<p>Put helpers and data outside <code>pages/</code> and <code>public/</code>. Inside <code>pages/</code>, files or folders beginning with <code>_</code> or <code>.</code> are never pages. Only lowercase <code>.php</code> extensions are recognized. Page symlinks are unsupported.</p>
<h2>Forms and responses.</h2>
<p>Pages accept GET, HEAD, and POST. Read <code>$_GET</code> or <code>$_POST</code> as usual. HEAD runs the page but sends no body, so don’t make changes on GET or HEAD. Other methods receive a 405 response.</p>
<p>For a form that changes data, add server-side validation and CSRF protection. Cornerstone doesn’t supply authentication, sessions, or a form-processing system. The greeting example is a read-only GET form.</p>
<p>You can use PHP’s <code>header()</code> and <code>http_response_code()</code> before output. Pages are buffered until they finish. Avoid <code>exit</code>, flushing output buffers, or streaming responses if you want Cornerstone’s normal response handling.</p>
<p class="next-link"><a href="<?= escape($site->url('/docs/urls')) ?>">Next: exactly how URLs work</a></p>
<?php require __DIR__ . '/../../partials/docs-footer.php'; ?>
