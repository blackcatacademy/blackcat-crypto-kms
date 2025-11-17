<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Http;

use BlackCat\CryptoKms\Controller\WrapController;
use BlackCat\CryptoKms\Controller\HealthController;
use BlackCat\CryptoKms\Key\KeyStore;
use BlackCat\CryptoKms\Auth\TokenValidator;
use Psr\Log\LoggerInterface;

final class HttpServer
{
    public function __construct(
        private readonly KeyStore $keys,
        private readonly TokenValidator $auth,
        private readonly LoggerInterface $logger,
    ) {}

    public function handle(array $request): array
    {
        $path = $request['path'] ?? '/';
        return match ($path) {
            '/wrap' => (new WrapController($this->keys, $this->auth))->wrap($request),
            '/unwrap' => (new WrapController($this->keys, $this->auth))->unwrap($request),
            '/healthz' => (new HealthController())->check(),
            default => ['status' => 404, 'body' => ['error' => 'not-found']],
        };
    }
}
