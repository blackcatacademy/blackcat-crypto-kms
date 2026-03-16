<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Tests;

use BlackCat\CryptoKms\Auth\TokenValidator;
use BlackCat\CryptoKms\Controller\WrapController;
use BlackCat\CryptoKms\Key\KeyStore;
use BlackCat\CryptoKms\Service\EnvelopeService;
use PHPUnit\Framework\TestCase;

final class WrapControllerTest extends TestCase
{
    public function testWrapAndUnwrapController(): void
    {
        $key = random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
        $controller = new WrapController(
            new EnvelopeService(new KeyStore(['ctx' => ['id' => 'ctx-v1', 'material' => $key]])),
            new TokenValidator(['tok'])
        );

        $wrapResp = $controller->wrap([
            'headers' => ['authorization' => 'Bearer tok'],
            'body' => ['context' => 'ctx', 'payload' => base64_encode('payload')],
        ]);

        $this->assertSame(200, $wrapResp['status']);
        $this->assertArrayHasKey('ciphertext', $wrapResp['body']);
        $this->assertSame('ctx-v1', $wrapResp['body']['keyId']);

        $unwrapResp = $controller->unwrap([
            'headers' => ['authorization' => 'Bearer tok'],
            'body' => [
                'context' => 'ctx',
                'payload' => $wrapResp['body']['ciphertext'],
                'nonce' => $wrapResp['body']['nonce'],
                'keyId' => $wrapResp['body']['keyId'],
            ],
        ]);

        $this->assertSame(200, $unwrapResp['status']);
        $this->assertSame('payload', base64_decode((string)$unwrapResp['body']['payload'], true));
    }
}
