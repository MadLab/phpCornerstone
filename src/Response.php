<?php
declare(strict_types=1);

namespace Cornerstone;

final readonly class Response
{
    public function __construct(
        public int $status = 200,
        public string $body = '',
        public array $headers = [],
    ) {}

    public function send(string $method = 'GET'): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }
        if ($method !== 'HEAD') {
            echo $this->body;
        }
    }
}
