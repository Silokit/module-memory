# Instructions for agents

- Contracts first: `Silokit/contracts` at `contracts.lock.json`, then `silokit/module-core-contracts`.
  This module depends on Core only as a dev dependency (tests).
- Stay inside what this module owns (Governed memory with provenance, retention and deletion). It never takes on: Business records.
- Widen `silokit-module.json` permissions only with the code and tests that need them.
- Never Raw: no raw database, HTTP, shell or environment access outside approved adapters.
