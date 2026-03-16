<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Tests;

use BlackCat\CryptoKms\Auth\TokenValidator;
use PHPUnit\Framework\TestCase;

final class TokenValidatorTest extends TestCase
{
    public function testPassesWhenNoTokensConfigured(): void
    {
        $validator = new TokenValidator([]);
        $validator->assert(['headers' => []]); // no exception
        $this->assertTrue(true);
    }

    public function testRejectsInvalidToken(): void
    {
        $validator = new TokenValidator(['good']);
        $this->expectException(\RuntimeException::class);
        $validator->assert(['headers' => ['authorization' => 'Bearer bad']]);
    }

    public function testAcceptsValidBearerToken(): void
    {
        $validator = new TokenValidator(['good']);
        $validator->assert(['headers' => ['authorization' => 'Bearer good']]);
        $this->assertTrue(true);
    }
}
