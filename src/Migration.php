<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts;

use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\Migrations\AbstractMigration;

/**
 * The base class of each database migration of the kernel and of a domain module. The runtime refuses a
 * migration that does not extend it.
 *
 * A migration runs in one transaction where the engine can roll back a schema statement. PostgreSQL can.
 * MySQL commits each schema statement at once, so there a migration that fails after its first statement
 * stays half applied, and the boot stops.
 *
 * A migration must be backward compatible for one minor version of its package, and its SQL must be valid
 * on MySQL and on PostgreSQL: use the schema object, or one statement for each engine.
 *
 * @api The callers are in other packages: the kernel runs the migrations, a domain module writes them.
 */
abstract class Migration extends AbstractMigration
{
    final public function isTransactional(): bool
    {
        return $this->connection->getDatabasePlatform() instanceof PostgreSQLPlatform;
    }
}
