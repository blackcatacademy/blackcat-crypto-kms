<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Service;

use BlackCat\CryptoKms\Contract\KmsAdapter;
use BlackCat\CryptoKms\Key\KeyStore;

final class EnvelopeService implements KmsAdapter
{
    public function __construct(private readonly KeyStore $keys)
    {
    }

    public function wrap(string $context, string $plaintext): array
    {
        $key = $this->keys->forContext($context);
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox($plaintext, $nonce, $key->material);

        return [
            'ciphertext' => $cipher,
            'nonce' => $nonce,
            'keyId' => $key->id,
        ];
    }

    public function unwrap(string $context, string $ciphertext, string $nonce, ?string $expectedKeyId = null): string
    {
        $key = $this->keys->forContext($context);
        if ($expectedKeyId !== null && $expectedKeyId !== $key->id) {
            throw new \RuntimeException('Key mismatch');
        }

        $plaintext = sodium_crypto_secretbox_open($ciphertext, $nonce, $key->material);
        if ($plaintext === false) {
            throw new \RuntimeException('Decryption failed');
        }

        return $plaintext;
    }
}
