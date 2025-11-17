<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Controller;

final class HealthController
{
    public function check(): array
    {
        return ['status' => 200, 'body' => ['status' => 'ok', 'timestamp' => time()]];
    }
}
