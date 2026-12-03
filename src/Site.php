<?php
declare(strict_types=1);

namespace Cornerstone;

use FilesystemIterator;
use InvalidArgumentException;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;

final class Site
{
    /** @var array<string, string> Clean routes mapped to page filenames. */
    private array $pages = [];

    /** @var array<string, string> Alternate paths mapped to clean routes. */
    private array $aliases = [];

    /** @var array<string, array{to: string, status: int}> */
    private array $redirects = [];

    private readonly string $root;
    private readonly string $basePath;

    /** @param array<string, string|array{to: string, status?: int}> $redirects */
    public function __construct(string $root, array $redirects = [], string $basePath = '')
    {
        $this->root = realpath($root) ?: throw new InvalidArgumentException('Site directory does not exist.');
        if ($basePath !== '' && (Path::decode($basePath) !== $basePath || str_ends_with($basePath, '/'))) {
            throw new InvalidArgumentException('base_path must be empty or a path such as /my-site, without a trailing slash.');
        }
        $this->basePath = $basePath;
        $this->indexPages();
        $this->loadRedirects($redirects);
    }

    /** Prefix a site-relative URL for installations under a subdirectory. */
    public function url(string $path = '/'): string
    {
        if (!str_starts_with($path, '/') || str_starts_with($path, '//') || preg_match('/[\x00-\x20\x7f\\\\]/', $path)) {
            throw new InvalidArgumentException('Use a site-relative URL beginning with one slash.');
        }
        return $this->basePath . $path;
    }

    /** Resolve a request URI without sending the response. Page PHP still executes. */
    public function handle(string $uri, string $method = 'GET'): Response
    {
        [$rawPath, $query] = array_pad(explode('?', $uri, 2), 2, '');
        $path = Path::decode($rawPath);
        if ($path === null || preg_match('/[\x00-\x20\x7f#]/', $query)) {
            return $this->error(400);
        }
        if ($this->basePath !== '') {
            if ($path !== $this->basePath && !str_starts_with($path, $this->basePath . '/')) {
                return $this->error(404);
            }
            $path = substr($path, strlen($this->basePath)) ?: '/';
        }
        if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
            return new Response(405, 'Method not allowed.', ['Allow' => 'GET, HEAD, POST']);
        }
        if (isset($this->redirects[$path])) {
            $rule = $this->redirects[$path];
            $to = str_starts_with($rule['to'], '/') ? $this->url($rule['to']) : $rule['to'];
            return new Response($rule['status'], '', ['Location' => $to]);
        }
        $route = $this->pageRoute($path);
        if (!isset($this->pages[$route])) {
            return $this->error(404);
        }
        $canonical = $this->url(Path::encode($route));
        if ($rawPath !== $canonical) {
            return new Response(308, '', ['Location' => $canonical . ($query !== '' ? '?' . $query : '')]);
        }
        return $this->render($this->pages[$route]);
    }

    /** Keep construction and application failures off the public error page. */
    public static function run(string $root, array $config = [], array $redirects = []): void
    {
        ini_set('display_errors', '0');
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        try {
            $site = new self($root, $redirects, $config['base_path'] ?? '');
            $response = $site->handle($_SERVER['REQUEST_URI'] ?? '/', $method);
        } catch (Throwable $error) {
            error_log((string) $error);
            header_remove();
            $body = ($config['debug'] ?? false)
                ? '<h1>Something needs fixing.</h1><pre>' . escape((string) $error) . '</pre>'
                : '<h1>Something went wrong.</h1><p>Please try again later.</p>';
            $response = new Response(500, $body);
        }
        // A page can choose its own content type (for example a download).
        $hasContentType = false;
        foreach (headers_list() as $header) {
            $hasContentType = $hasContentType || str_starts_with(strtolower($header), 'content-type:');
        }
        if (!$hasContentType) {
            header('Content-Type: text/html; charset=UTF-8');
        }
        header('X-Content-Type-Options: nosniff');
        $response->send($method);
    }

    /** Resolve page aliases only; exact redirect rules are checked separately. */
    private function pageRoute(string $path): string
    {
        $route = rtrim($path, '/') ?: '/';
        return $this->aliases[$route] ?? $route;
    }

    private function indexPages(): void
    {
        $directory = $this->root . '/pages';
        if (!is_dir($directory) || is_link($directory)) {
            throw new RuntimeException('Create a real pages/ directory.');
        }
        // Skip private directories before descending into them, not just their files.
        $visible = new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
            static fn($file): bool => !in_array($file->getFilename()[0], ['.', '_'], true),
        );
        $files = new RecursiveIteratorIterator($visible);
        foreach ($files as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($directory) + 1));
            if ($file->isLink() || !str_starts_with($file->getRealPath(), $directory . DIRECTORY_SEPARATOR)) {
                throw new RuntimeException('Page symlinks are not supported: ' . $relative);
            }
            $route = '/' . substr($relative, 0, -4);
            $route = preg_replace('~/index$~', '', $route) ?: '/';
            if (Path::decode($route) !== $route) {
                throw new RuntimeException('Unsupported page filename: ' . $relative);
            }
            if (isset($this->pages[$route])) {
                throw new RuntimeException('Two pages map to ' . $route . '. Keep either the file or its index.php, not both.');
            }
            $this->pages[$route] = $file->getPathname();
            $this->aliases['/' . $relative] = $route;
            if (str_ends_with($relative, '/index.php') || $relative === 'index.php') {
                $this->aliases['/' . substr($relative, 0, -4)] = $route;
            }
        }
        foreach ($this->aliases as $alias => $route) {
            if (isset($this->pages[$alias]) && $alias !== $route) {
                throw new RuntimeException('Page conflicts with an index or .php alias: ' . $alias);
            }
        }
    }

    private function loadRedirects(array $redirects): void
    {
        foreach ($redirects as $from => $rule) {
            if (!is_string($from) || Path::decode($from) !== $from) {
                throw new InvalidArgumentException('Redirect sources must be literal paths, with no query string.');
            }
            $rule = is_string($rule) ? ['to' => $rule, 'status' => 301] : $rule;
            if (!is_array($rule) || !is_string($rule['to'] ?? null)
                || !in_array($rule['status'] ?? 301, [301, 302], true)) {
                throw new InvalidArgumentException('A redirect needs a destination and a 301 or 302 status.');
            }
            $to = $rule['to'];
            $this->validateDestination($to);
            $this->redirects[$from] = ['to' => $to, 'status' => $rule['status'] ?? 301];
        }
        $this->assertNoRedirectLoops();
    }

    private function validateDestination(string $to): void
    {
        if ($to === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $to) || preg_match('/%(0[ad]|00)/i', $to)) {
            throw new InvalidArgumentException('Invalid redirect destination: ' . $to);
        }
        if (str_starts_with($to, '/')) {
            if (Path::fromUrl($to) === null) {
                throw new InvalidArgumentException('Invalid local redirect destination: ' . $to);
            }
        } else {
            $parts = parse_url($to);
            if (!$parts || !in_array($parts['scheme'] ?? '', ['http', 'https'], true)
                || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
                || !filter_var($to, FILTER_VALIDATE_URL)) {
                throw new InvalidArgumentException('Use a local path or a complete HTTP(S) destination.');
            }
        }
    }

    /** Follow local rules and generated aliases; never fetch external URLs. */
    private function assertNoRedirectLoops(): void
    {
        foreach (array_keys($this->redirects) as $start) {
            $seen = [];
            $path = $start;
            while (isset($this->redirects[$path])) {
                if (isset($seen[$path])) {
                    throw new InvalidArgumentException('Local redirect loop involving ' . $start);
                }
                $seen[$path] = true;
                $to = $this->redirects[$path]['to'];
                if (!str_starts_with($to, '/')) {
                    break;
                }
                $path = Path::fromUrl($to);
                if (!isset($this->redirects[$path])) {
                    $normal = $this->pageRoute($path);
                    if (isset($this->pages[$normal])) {
                        $path = $normal;
                    }
                }
            }
        }
    }

    private function render(string $file, int $status = 200): Response
    {
        $level = ob_get_level();
        http_response_code($status);
        ob_start();
        try {
            // Page variables must not overwrite the renderer's status or buffer level.
            (static function (string $file, Site $site): void {
                require $file;
            })($file, $this);
            if (ob_get_level() !== $level + 1) {
                throw new RuntimeException('A page left its output buffers unbalanced.');
            }
            return new Response(http_response_code() ?: $status, (string) ob_get_clean());
        } catch (Throwable $error) {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            throw $error;
        }
    }

    private function error(int $status): Response
    {
        if ($status === 404 && is_file($this->root . '/errors/404.php')) {
            return $this->render($this->root . '/errors/404.php', 404);
        }
        return new Response($status, $status === 404 ? 'Page not found.' : 'Bad request.');
    }
}
