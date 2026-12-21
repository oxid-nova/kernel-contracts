<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Tests\Unit\Api;

use OxidNova\KernelContracts\Api\ApiResult;
use PHPUnit\Framework\TestCase;

final class ApiResultTest extends TestCase
{
    public function testFoundResourceHasStatus200AndTheBody(): void
    {
        $result = ApiResult::found(['sku' => 'A-1']);

        self::assertSame(200, $result->status);
        self::assertSame(['sku' => 'A-1'], $result->body);
        self::assertNull($result->detail);
    }

    public function testMissingResourceHasStatus404AndNoBody(): void
    {
        $result = ApiResult::notFound();

        self::assertSame(404, $result->status);
        self::assertSame([], $result->body);
    }

    public function testRequestThatTheModuleCannotReadHasStatus400AndTheCause(): void
    {
        $result = ApiResult::badRequest('The cursor is not valid.');

        self::assertSame(400, $result->status);
        self::assertSame('The cursor is not valid.', $result->detail);
    }
}
