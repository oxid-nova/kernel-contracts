<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts;

/**
 * The only way for a module to send an event (architecture document, section 17.2 and hard rule A.6-5).
 *
 * The kernel writes the event to the outbox on the database connection of the runtime. Call "record"
 * inside the database transaction that saves the state change: the event is then saved if, and only if,
 * the state change is saved. The event reaches the event bus later, at least one time.
 *
 * There is no method that publishes directly to the broker.
 *
 * @api The callers are in other packages: a domain module calls the method, the kernel implements it.
 */
interface EventRecorder
{
    /**
     * The kernel adds the envelope: the event ID, the time and the source (schema "common/event-envelope.json").
     *
     * @param string $type the event name "<domain>.<action>", for example "order.placed"
     * @param int $version the version of the event contract, 1 or more
     * @param array<string, mixed> $payload the payload that the schema of the event version describes
     */
    public function record(string $type, int $version, array $payload): void;
}
