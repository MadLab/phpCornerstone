<?php
declare(strict_types=1);

namespace Cornerstone;

/** Escape text for HTML content or a quoted HTML attribute, not JS or CSS. */
function escape(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
