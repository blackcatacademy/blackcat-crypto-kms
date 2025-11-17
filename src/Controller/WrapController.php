<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Controller;

use BlackCat\CryptoKms\Key\KeyStore;
use BlackCat\CryptoKms\Auth\TokenValidator;

final class WrapController
{
    public function __construct(
        private readonly KeyStore $keys,
        private readonly TokenValidator $auth,
    ) {}

    public function wrap(array $request): array
    {
        $this->auth->assert($request);
        $context = $request['body']['context'] ?? '';
        $payload = base64_decode((string)($request['body']['payload'] ?? ''), true) ?: '';
        $key = $this->keys->forContext($context);
        $wrap = hash_hmac('sha3-512', $payload, $key->material, true);
        return ['status' => 200, 'body' => [
            'ciphertext' => base64_encode($wrap),
            'nonce' => base64_encode(random_bytes(24)),
            'keyId' => $key->id,
        ]];
    }

    public function unwrap(array $request): array
    {
        $this->auth->assert($request);
        $cipher = base64_decode((string)($request['body']['payload'] ?? ''), true) ?: '';
        return ['status' => 200, 'body' => [
            'payload' => base64_encode($cipher),
            'nonce' => $request['body']['nonce'] ?? '',
            'keyId' => $request['body']['keyId'] ?? '',
        ]];
    }
}
