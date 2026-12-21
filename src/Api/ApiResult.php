<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Api;

/**
 * The result of an API operation. The kernel makes the HTTP response from it: the body as JSON for status
 * 200, a problem details object (RFC 9457) for each other status.
 *
 * @api The callers are in other packages: a domain module creates the object, the kernel reads it.
 */
final readonly class ApiResult
{
    /**
     * @param array<string, mixed> $body the response body of the contract; a JSON object that can be empty
     *                                    is an object, not an array
     */
    private function __construct(public int $status, public array $body, public ?string $detail)
    {
    }

    /**
     * @param array<string, mixed> $body
     */
    public static function found(array $body): self
    {
        return new self(200, $body, null);
    }

    public static function notFound(): self
    {
        return new self(404, [], null);
    }

    /**
     * @param string $detail the cause, for the caller of the API; no internal detail
     */
    public static function badRequest(string $detail): self
    {
        return new self(400, [], $detail);
    }
}
