<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Tests\Unit;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\MySQL84Platform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Schema\Schema;
use OxidNova\KernelContracts\Migration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * Owner decision of 2026-12-16: a migration runs in one transaction where the engine can roll back a
 * schema statement. PostgreSQL can; MySQL commits each schema statement at once.
 */
final class MigrationTest extends TestCase
{
    #[DataProvider('engines')]
    public function testMigrationIsTransactionalWhereTheEngineCanRollBackSchemaStatements(
        AbstractPlatform $platform,
        bool $transactional,
    ): void {
        $connection = self::createStub(Connection::class);
        $connection->method('getDatabasePlatform')->willReturn($platform);

        $migration = new class ($connection, new NullLogger()) extends Migration {
            public function up(Schema $schema): void
            {
            }
        };

        self::assertSame($transactional, $migration->isTransactional());
    }

    /**
     * @return array<string, array{AbstractPlatform, bool}>
     */
    public static function engines(): array
    {
        return [
            'PostgreSQL' => [new PostgreSQLPlatform(), true],
            'MySQL' => [new MySQL84Platform(), false],
        ];
    }
}
