<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Tests\Unit\Api;

use LogicException;
use OxidNova\KernelContracts\Api\ApiRequest;
use PHPUnit\Framework\TestCase;

final class ApiRequestTest extends TestCase
{
    public function testGivesThePathParameterOfTheOperation(): void
    {
        $request = new ApiRequest(['sku' => 'A-1'], []);

        self::assertSame('A-1', $request->path('sku'));
    }

    /**
     * The contract names the path parameters of an operation: a missing one is an error of the code.
     */
    public function testPathParameterThatTheOperationDoesNotHaveIsAnErrorOfTheCode(): void
    {
        $this->expectException(LogicException::class);

        (new ApiRequest([], []))->path('sku');
    }

    public function testGivesAQueryParameterOrNull(): void
    {
        $request = new ApiRequest([], ['limit' => '20']);

        self::assertSame('20', $request->query('limit'));
        self::assertNull($request->query('cursor'));
    }
}
