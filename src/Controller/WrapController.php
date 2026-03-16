<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Controller;

use BlackCat\CryptoKms\Service\EnvelopeService;
use BlackCat\CryptoKms\Auth\TokenValidator;

final class WrapController
{
    public function __construct(
        private readonly EnvelopeService $envelope,
        private readonly TokenValidator $auth,
    ) {}

    public function wrap(array $request): array
    {
        $this->auth->assert($request);
        $context = $request['body']['context'] ?? '';
        $payload = base64_decode((string)($request['body']['payload'] ?? ''), true) ?: '';
        $sealed = $this->envelope->wrap($context, $payload);
        return ['status' => 200, 'body' => [
            'ciphertext' => base64_encode($sealed['ciphertext']),
            'nonce' => base64_encode($sealed['nonce']),
            'keyId' => $sealed['keyId'],
        ]];
    }

    public function unwrap(array $request): array
    {
        $this->auth->assert($request);
        $context = $request['body']['context'] ?? '';
        $cipher = base64_decode((string)($request['body']['payload'] ?? ''), true) ?: '';
        $nonce = base64_decode((string)($request['body']['nonce'] ?? ''), true) ?: '';
        $keyId = $request['body']['keyId'] ?? null;
        $plaintext = $this->envelope->unwrap($context, $cipher, $nonce, $keyId);
        return ['status' => 200, 'body' => [
            'payload' => base64_encode($plaintext),
            'nonce' => $request['body']['nonce'] ?? '',
            'keyId' => $keyId ?? '',
        ]];
    }
}
