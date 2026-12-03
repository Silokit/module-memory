# Memory: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.3.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-memory
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-memory ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Memory records, their provenance, classification and retention state.

**Does not own:**

- Authoritative business records: memory never replaces an order, ledger entry or profile
- Reading across Silo or authorization boundaries

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
