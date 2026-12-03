<?php
declare(strict_types=1);

require dirname(__DIR__) . '/autoload.php';
use Cornerstone\Site;
use function Cornerstone\escape;

$root = sys_get_temp_dir() . '/cornerstone-' . bin2hex(random_bytes(6));
mkdir($root . '/pages/docs', 0777, true);
mkdir($root . '/errors');
mkdir($root . '/pages/_private');
file_put_contents($root . '/pages/index.php', 'home');
file_put_contents($root . '/pages/about.php', 'about');
file_put_contents($root . '/pages/docs/index.php', 'docs');
file_put_contents($root . '/pages/café.php', 'coffee');
file_put_contents($root . '/pages/_private/secret.php', 'SECRET');
file_put_contents($root . '/pages/_helper.php', 'SECRET');
file_put_contents($root . '/pages/plain.txt', 'SECRET');
file_put_contents($root . '/errors/404.php', 'custom missing');
file_put_contents($root . '/secret.php', 'SECRET');
file_put_contents($root . '/pages/status.php', '<?php http_response_code(201); echo "created";');
file_put_contents($root . '/pages/fail.php', '<?php echo "partial secret"; throw new RuntimeException("boom");');
file_put_contents($root . '/pages/locals.php', '<?php $level = -1; $status = 418; echo $site->url("/about");');
file_put_contents($root . '/pages/local-failure.php', '<?php $level = -1; echo "private"; throw new RuntimeException("boom");');
file_put_contents($root . '/pages/unbalanced.php', '<?php echo "private"; ob_start(); echo "nested";');
file_put_contents($root . '/pages/balanced.php', '<?php ob_start(); echo "inner"; $part = ob_get_clean(); echo "outer:" . $part;');
$checks = 0;
$failures = [];
function check(bool $condition, string $message): void
{
    global $checks, $failures;
    $checks++;
    if (!$condition) {
        $failures[] = $message;
    }
}
function rejects(callable $action, string $message): void
{
    try {
        $action();
        check(false, $message);
    } catch (InvalidArgumentException|RuntimeException) {
        check(true, $message);
    }
}
try {
    $site = new Site($root, ['/old' => '/about', '/temporary' => ['to' => '/docs', 'status' => 302], '/external' => 'https://example.org/new?q=1#part']);
    foreach (['/' => 'home', '/about' => 'about', '/docs' => 'docs', '/caf%C3%A9' => 'coffee'] as $url => $body) {
        $response = $site->handle($url);
        check($response->status === 200 && $response->body === $body, 'render ' . $url);
    }
    foreach (['/about/' => '/about', '/about.php' => '/about', '/docs/index.php' => '/docs', '/docs/index' => '/docs', '/index.php' => '/', '/index' => '/', '/%61bout' => '/about', '/café' => '/caf%C3%A9'] as $url => $target) {
        $response = $site->handle($url . '?a=1&a=2&flag', 'POST');
        check($response->status === 308 && $response->headers['Location'] === $target . '?a=1&a=2&flag', 'canonical preserves query/method ' . $url);
    }
    check($site->handle('/about?q=1')->body === 'about', 'query does not route');
    check($site->handle('/about', 'POST')->body === 'about', 'POST supported');
    foreach (['/missing', '/missing/', '/ABOUT', '/plain.txt', '/secret', '/public/index.php', '/config.php', '/about/more'] as $url) {
        check($site->handle($url)->status === 404, 'missing/private ' . $url);
    }
    foreach (['/../secret', '/%2e%2e/secret', '/%252e%252e/secret', '/a%2fb', '/a%5cb', '/a\\b', '//evil.org', '/about//', '/a%00', '/a%0d%0a', '/a b', '/bad%', '/bad%GG', '/%ff', '/.git/config', '/_private/secret', '/_helper', 'https://evil.org/about', '/a#b', "/about?x=\r\nLocation:test"] as $url) {
        check($site->handle($url)->status === 400, 'reject ambiguous URL ' . json_encode($url));
    }
    $redirect = $site->handle('/old?tracking=1');
    check($redirect->status === 301 && $redirect->headers['Location'] === '/about', 'exact redirect drops query');
    check($site->handle('/old/')->status === 404, 'redirect source exact');
    check($site->handle('/temporary')->status === 302, 'temporary redirect');
    check($site->handle('/external')->headers['Location'] === 'https://example.org/new?q=1#part', 'external fixed query and fragment');
    check((new Site($root, ['/about' => '/docs']))->handle('/about')->headers['Location'] === '/docs', 'explicit redirect overrides page');
    check($site->handle('/about', 'DELETE')->status === 405, 'unsupported method');
    check($site->handle('/about', 'OPTIONS')->headers['Allow'] === 'GET, HEAD, POST', 'Allow header');
    check($site->handle('/missing')->body === 'custom missing', 'custom 404');
    check($site->handle('/status')->status === 201, 'page status retained');
    $buffer = ob_get_level();
    rejects(fn() => $site->handle('/fail'), 'page exception propagates');
    check(ob_get_level() === $buffer, 'failed page cleans output buffer');
    check($site->handle('/')->status === 200, 'status resets for next page');
    $response = $site->handle('/locals');
    check($response->status === 200 && $response->body === '/about', 'page variables isolated from renderer');
    rejects(fn() => $site->handle('/local-failure'), 'page variables cannot break exception cleanup');
    check(ob_get_level() === $buffer, 'local-variable exception restores caller buffer');
    rejects(fn() => $site->handle('/unbalanced'), 'unbalanced page buffers fail explicitly');
    check(ob_get_level() === $buffer, 'unbalanced page buffers cleaned');
    check($site->handle('/balanced')->body === 'outer:inner', 'balanced nested buffers supported');
    $sub = new Site($root, ['/old' => '/about'], '/demo');
    check($sub->handle('/demo/about')->body === 'about', 'base path page');
    check($sub->handle('/demo')->headers['Location'] === '/demo/', 'base root canonical');
    check($sub->handle('/demo/old')->headers['Location'] === '/demo/about', 'base local redirect');
    check($sub->handle('/demolition/about')->status === 404, 'base path boundary');
    check($sub->url('/about?q=1') === '/demo/about?q=1', 'URL helper prefix');
    foreach (['/', 'demo', '/demo/', '//demo', '/a/../b', '/a?b'] as $base) {
        rejects(fn() => new Site($root, [], $base), 'reject invalid base ' . $base);
    }
    foreach (['//evil', 'https://evil', "/bad\r\n", '/bad\\path'] as $url) {
        rejects(fn() => $sub->url($url), 'reject unsafe helper URL');
    }
    foreach ([
        ['/a' => '/a'], ['/a' => '/b', '/b' => '/a'], ['/about' => '/about.php'], ['/docs' => '/docs/index.php'],
        ['/about' => '/about/'], ['/a' => '/%61'], ['/a' => 'javascript:alert(1)'], ['/a' => '//evil.com'],
        ['/a' => "https://example.org/\r\nX:bad"], ['/a' => '/x%0d%0a'], ['/a' => 'https://user:pass@example.org'],
        ['/a?b' => '/about'], ['/a' => ['to' => '/about', 'status' => 307]], ['/a' => ['to' => 123]],
    ] as $rules) {
        rejects(fn() => new Site($root, $rules), 'reject invalid rules ' . json_encode($rules));
    }
    // A long valid chain remains legal; the engine must not guess or collapse semantics.
    $rules = [];
    for ($i = 0; $i < 100; $i++) $rules['/r' . $i] = '/r' . ($i + 1);
    check((new Site($root, $rules))->handle('/r0')->headers['Location'] === '/r1', 'finite redirect chain');
    check(escape('<"&\'>') === '&lt;&quot;&amp;&#039;&gt;', 'HTML escape');
    check(str_contains(escape("\xff"), "\xef\xbf\xbd"), 'malformed UTF-8 replaced');
    file_put_contents($root . '/pages/docs.php', 'collision');
    rejects(fn() => new Site($root), 'duplicate page route rejected');
    unlink($root . '/pages/docs.php');
    mkdir($root . '/pages/docs/index');
    file_put_contents($root . '/pages/docs/index/index.php', 'collision');
    rejects(fn() => new Site($root), 'index alias collision rejected');
    unlink($root . '/pages/docs/index/index.php');
    rmdir($root . '/pages/docs/index');
    symlink($root . '/secret.php', $root . '/pages/leak.php');
    rejects(fn() => new Site($root), 'page symlink rejected');
    unlink($root . '/pages/leak.php');
} finally {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $file) {
        if ($file->isDir() && !$file->isLink()) rmdir($file->getPathname());
        else unlink($file->getPathname());
    }
    rmdir($root);
}
if ($failures) {
    fwrite(STDERR, implode("\n", $failures) . "\n");
    exit(1);
}
echo "$checks core checks passed.\n";
