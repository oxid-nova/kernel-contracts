<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Api;

use LogicException;

/**
 * The request of an API operation, as the kernel gives it to the adapter of a module.
 *
 * @api The callers are in other packages: the kernel creates the object, a domain module reads it.
 */
final readonly class ApiRequest
{
    /**
     * @param array<string, string> $pathParameters parameter name of the contract => value
     * @param array<string, string> $queryParameters parameter name of the contract => value as it was sent
     */
    public function __construct(private array $pathParameters, private array $queryParameters)
    {
    }

    public function path(string $name): string
    {
        return $this->pathParameters[$name]
            ?? throw new LogicException(sprintf('The operation has no path parameter "%s".', $name));
    }

    public function query(string $name): ?string
    {
        return $this->queryParameters[$name] ?? null;
    }
}
