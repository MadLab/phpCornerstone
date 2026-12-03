<?php
declare(strict_types=1);

namespace Cornerstone;

final class Path
{
    /** Decode once. Reject ambiguous separators, traversal, and control bytes. */
    public static function decode(string $path): ?string
    {
        if (!str_starts_with($path, '/') || preg_match('/%(?![0-9a-f]{2})/i', $path)
            || preg_match('/%(2f|5c)/i', $path)) {
            return null;
        }
        $path = rawurldecode($path);
        if (!preg_match('//u', $path) || preg_match('/[\x00-\x20\x7f\\\\?#%]/', $path)
            || str_contains($path, '//')) {
            return null;
        }
        foreach (explode('/', $path) as $part) {
            if ($part !== '' && ($part[0] === '.' || $part[0] === '_')) {
                return null;
            }
        }
        return $path;
    }

    /** Extract and validate the path of a local URL, ignoring query and fragment. */
    public static function fromUrl(string $url): ?string
    {
        $withoutFragment = explode('#', $url, 2)[0];
        $path = explode('?', $withoutFragment, 2)[0];
        return self::decode($path);
    }

    public static function encode(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
