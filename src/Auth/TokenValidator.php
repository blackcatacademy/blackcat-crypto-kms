<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Auth;

final class TokenValidator
{
    public function __construct(private readonly array $tokens)
    {
    }

    public function assert(array $request): void
    {
        if ($this->tokens === []) {
            return;
        }
        $token = $request['headers']['authorization'] ?? '';
        $token = str_starts_with($token, 'Bearer ') ? substr($token, 7) : $token;
        if (!in_array($token, $this->tokens, true)) {
            throw new \RuntimeException('Unauthorized');
        }
    }
}
