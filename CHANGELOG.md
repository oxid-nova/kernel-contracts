# Changelog

All changes of `oxid-nova/kernel-contracts` that ship. Versions follow semantic versioning.

## 0.2.0 — 2026-12-17

- `EventRecorder`: the interface through which a module records an event. The kernel writes the event to the
  outbox in the transaction of the caller. No method publishes directly to the broker.
- The package uses the tools image `tools-3`.

## 0.1.0 — 2026-12-16

- The interface `Module`: services and migrations of a domain module.
- The base class `Migration`: a migration is transactional where the engine can roll back a schema statement.
