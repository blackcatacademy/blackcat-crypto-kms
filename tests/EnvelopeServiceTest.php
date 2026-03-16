<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Tests;

use BlackCat\CryptoKms\Key\KeyStore;
use BlackCat\CryptoKms\Service\EnvelopeService;
use PHPUnit\Framework\TestCase;

final class EnvelopeServiceTest extends TestCase
{
    public function testWrapAndUnwrapRoundTrip(): void
    {
        $key = random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
        $store = new KeyStore(['alpha' => ['id' => 'alpha-v1', 'material' => $key]]);
        $svc = new EnvelopeService($store);

        $sealed = $svc->wrap('alpha', 'hello-world');
        $this->assertSame('alpha-v1', $sealed['keyId']);
        $this->assertNotEmpty($sealed['ciphertext']);
        $this->assertSame(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES, strlen($sealed['nonce']));

        $opened = $svc->unwrap('alpha', $sealed['ciphertext'], $sealed['nonce'], 'alpha-v1');
        $this->assertSame('hello-world', $opened);
    }

    public function testUnwrapFailsWithWrongKey(): void
    {
        $store = new KeyStore([
            'alpha' => ['id' => 'alpha-v1', 'material' => random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES)],
            'beta' => ['id' => 'beta-v1', 'material' => random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES)],
        ]);
        $svc = new EnvelopeService($store);

        $sealed = $svc->wrap('alpha', 'secret');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Key mismatch');
        $svc->unwrap('beta', $sealed['ciphertext'], $sealed['nonce'], 'beta-v1');
    }
}
