<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Contract;

interface KmsAdapter
{
    /**
     * @return array{ciphertext:string,nonce:string,keyId:string}
     */
    public function wrap(string $context, string $plaintext): array;

    /**
     * @param string $ciphertext Raw binary ciphertext.
     * @param string $nonce Raw binary nonce.
     */
    public function unwrap(string $context, string $ciphertext, string $nonce, ?string $expectedKeyId = null): string;
}
