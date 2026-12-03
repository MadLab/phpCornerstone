<?php
use function Cornerstone\escape;
$title = 'An old address. A new home.';
$docPath = '/docs/redirects';
require __DIR__ . '/../../partials/docs-header.php';
?>
<p class="lede">Sometimes a page moves. An exact-path redirect is usually all you need.</p>
<p>Put your old and new addresses in <code>redirects.php</code>. Here is this site’s actual file:</p>
<div class="code-block"><?php exampleCode('redirects'); ?></div>
<p><a href="<?= escape($site->url('/hello')) ?>">Try /hello</a>. Your browser will land on <code>/examples/hello</code>. <a href="<?= escape($site->url('/temporary-hello')) ?>">Try the temporary redirect</a> for the same destination with a 302 response.</p>
<h2>Just a few rules.</h2>
<ul>
<li>A string destination means a permanent <strong>301</strong> redirect. Use <code>['to' =&gt; '/new', 'status' =&gt; 302]</code> for a temporary move.</li>
<li>Sources match the complete decoded path, exactly and case-sensitively. <code>/old</code> and <code>/old/</code> are different sources.</li>
<li>Query strings don’t affect matching. Incoming query parameters are discarded; include a fixed query in the destination if needed.</li>
<li>Destinations can be local paths or complete <code>https://</code> or <code>http://</code> URLs. Local paths use the configured base path.</li>
<li>A redirect takes precedence over a page at the same address.</li>
<li>301 and 302 can change POST into GET in browsers. Use them for moved page addresses, not form submission forwarding.</li>
</ul>
<h2>Small on purpose.</h2>
<p>No patterns, regex, wildcard domains, or rewrite language. Keep this file empty if you don’t need it. Cornerstone detects local cycles, including cycles through its page aliases. It doesn’t follow external destinations to check them.</p>
<p>Browsers can cache permanent redirects. Use 302 while trying a destination, then switch to 301 once it’s right.</p>
<p class="next-link"><a href="<?= escape($site->url('/docs/hosting')) ?>">Next: put your site online</a></p>
<?php require __DIR__ . '/../../partials/docs-footer.php'; ?>
