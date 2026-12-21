<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts;

use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * A domain module of the platform runtime. The kernel creates one object of the class that the Composer
 * package of the module names in "extra.oxid-nova.module", without constructor arguments, when it builds
 * the service container.
 *
 * A module that is named in the runtime "composer.json" and has no such class stops the boot.
 *
 * @api The callers are in other packages: the kernel calls the methods, a domain module implements them.
 */
interface Module
{
    /**
     * Adds the services of the module to the container of the runtime. The module interface of the module,
     * through which other modules call it, is one of these services.
     * The container has the database connection of the runtime as the service "Doctrine\DBAL\Connection"
     * and the event recorder as the service "OxidNova\KernelContracts\EventRecorder".
     */
    public function registerServices(ContainerBuilder $container): void;

    /**
     * The operations of the public API that the module implements. Each service is an Api\ApiOperation that
     * "registerServices" added to the container. An operation that no module names answers 501.
     *
     * @return array<string, string> operationId of the OpenAPI file => ID of the service
     */
    public function apiOperations(): array;

    /**
     * The database migrations of the module. Each migration class extends Migration. The runtime runs the
     * migrations at container start.
     *
     * @return array<string, string> PHP namespace of the migration classes => directory that holds them
     */
    public function migrationPaths(): array;
}
