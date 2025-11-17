<?php
declare(strict_types=1);

namespace BlackCat\CryptoKms\Key;

final class KeyStore
{
    /** @var array<string,array{id:string,material:string}> */
    private array $keys = [];

    public function __construct(array $initial = [])
    {
        foreach ($initial as $context => $material) {
            $this->keys[$context] = ['id' => $material['id'] ?? $context, 'material' => $material['material'] ?? random_bytes(32)];
        }
    }

    public function forContext(string $context): object
    {
        $entry = $this->keys[$context] ??= ['id' => $context . '-v1', 'material' => random_bytes(32)];
        return (object)$entry;
    }
}
