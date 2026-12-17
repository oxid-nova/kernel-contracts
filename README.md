# oxid-nova/kernel-contracts

PHP interfaces between the kernel and the domain modules.

The PHP interfaces between the kernel (tier 1) and the domain modules (tier 2). A domain module requires this
package and nothing else of the platform.

| Type | Purpose |
| --------- | ------- |
| `OxidNova\KernelContracts\Module` | A domain module registers its services and its migrations with the kernel |
| `OxidNova\KernelContracts\EventRecorder` | A module records an event; the kernel writes it to the outbox in the transaction of the caller |
| `OxidNova\KernelContracts\Migration` | Base class of each migration: transactional on PostgreSQL, not on MySQL |

Each type of this package has the tag `@api`: its callers are in other packages, so the dead-code gate of
this package does not see them. The kernel is the production caller of each type.

## Development

Docker is the only tool that the host needs.

```sh
./bin/pre-commit-check.sh --full          # all gates; must end with "Status: COMMITABLE" before every commit
./bin/pre-commit-check.sh --gate=unit     # one gate: phpcs, phpstan, phpmd, suppressions, dead-code,
                                          # boundaries, gitleaks, unit, integration
```

The engineering rules are in `docs/_engeneering_requirements.md` of the repository `oxid-nova/docs`.
