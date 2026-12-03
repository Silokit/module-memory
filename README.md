# silokit/module-memory: Memory

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `memory` (`$kit->extension('memory')`) |
| **Composer** | `silokit/module-memory` |
| **Platform** | Application Platform |
| **Scheduled** | Application Platform milestone ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-memory`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.3; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Manage governed, durable memory tied to approved Person, Persona, Silo or application scopes, so agents and apps can remember useful facts with provenance and can forget them on request.

## 2. What this module must achieve

- Memory records, provenance and lifecycle
- Scope-aware retrieval and update
- Retention, correction and deletion workflows
- Memory access audit and Policy enforcement
- Memory classification and source references

## 3. Scope and ownership

Memory records, their provenance, classification and retention state.

## 4. Non-responsibilities

- Authoritative business records: memory never replaces an order, ledger entry or profile
- Reading across Silo or authorization boundaries

## 5. Consumers

`module-context`, `module-agent`, applications. Applications never import this module's classes: they reach it through Core
(`$kit->extension('memory')`), and `silokit module install memory` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- Core Policy, Audit and Silo context

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `memory.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `MemoryExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `memory.recorded`, `memory.corrected`, `memory.deleted`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Every read and write is Policy-checked and audited. Sensitive data follows POPIA retention and deletion rules.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Memory records in the Silo database; deletion must reach backups within the retention policy. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Scope isolation (Person vs Persona vs Silo); deletion and correction; no cross-Silo retrieval.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Memory/MemoryExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §8.3.
2. Draft the memory record schema with provenance and classification
3. Write scope-isolation contract tests first
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Which scopes are allowed at first
- How deletion interacts with backups and evidence
- Every interface below is proposed until it is approved in `Silokit/contracts`.
