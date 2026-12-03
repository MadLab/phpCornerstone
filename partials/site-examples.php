<?php
declare(strict_types=1);

use function Cornerstone\escape;

// Website-only helpers. Cornerstone itself needs none of these.
/** @return array<string, array{label: string, file: string, url: string}> */
function exampleFiles(): array
{
    return [
        'hello' => ['label' => 'A first page', 'file' => 'pages/examples/hello.php', 'url' => '/examples/hello'],
        'includes' => ['label' => 'A shared header & footer', 'file' => 'pages/examples/includes.php', 'url' => '/examples/includes'],
        'greeting' => ['label' => 'A little PHP', 'file' => 'pages/examples/greeting.php', 'url' => '/examples/greeting'],
        'header' => ['label' => 'The example header', 'file' => 'partials/example-header.php', 'url' => '/examples/includes'],
        'footer' => ['label' => 'The example footer', 'file' => 'partials/example-footer.php', 'url' => '/examples/includes'],
        'redirects' => ['label' => 'Simple redirects', 'file' => 'redirects.php', 'url' => '/hello'],
    ];
}

function code(string $source): void
{
    echo '<pre tabindex="0"><code>';
    if (!function_exists('token_get_all')) {
        echo escape($source) . '</code></pre>';
        return;
    }
    foreach (token_get_all($source) as $token) {
        if (!is_array($token)) {
            echo escape($token);
            continue;
        }
        [$type, $text] = $token;
        $class = match ($type) {
            T_OPEN_TAG, T_CLOSE_TAG, T_INCLUDE, T_REQUIRE, T_ECHO, T_USE, T_FUNCTION, T_RETURN => 'code-keyword',
            T_CONSTANT_ENCAPSED_STRING => 'code-string',
            T_COMMENT, T_DOC_COMMENT => 'code-comment',
            T_VARIABLE => 'code-variable',
            default => '',
        };
        echo $class ? '<span class="' . $class . '">' . escape($text) . '</span>' : escape($text);
    }
    echo '</code></pre>';
}

function exampleCode(string $name): void
{
    $example = exampleFiles()[$name] ?? throw new InvalidArgumentException('Unknown example.');
    $source = file_get_contents(dirname(__DIR__) . '/' . $example['file']);
    if ($source === false) {
        throw new RuntimeException('Could not read example: ' . $name);
    }
    code($source);
}
