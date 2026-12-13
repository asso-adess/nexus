# ADR 0024: Optimistic Locking of the Entities Changed After Their Creation

- **Status**: Proposed
- **Date**: 2026-12-13
- **Origin**: issue #111; reliability work allowed alongside LOT 01 (ADESS, 9 December 2026);
  audit finding "opérations simultanées : non couvert" (`couverture-situations.md`, A5). ADR 0014
  (point 5) announced this guard; it had not been mapped.

---

## Context

Nothing protected a record against two writes at the same moment. Two administrators deciding on
the same membership application, one accepting and the other rejecting, both read it as pending,
both passed the workflow guard, and the last write won: one decision disappeared without anyone
seeing it, while its side effects (membership, decision record) could stay.

The workflow guards and the unique constraints only stop **sequential** duplicates. A lock
(`symfony/lock`) would serialise the requests but needs one key per record and per action, and
leaves every forgotten action unprotected.

## Decision

1. Every entity **changed after its creation** maps a version field:
   `<field name="version" type="integer" version="true"/>`, backed by a private
   `int $version = 1` property in the entity. The Domain never reads or writes it: Doctrine
   increments it on each update and adds `WHERE version = :read` to it.
2. Entities written once and never changed (records added one by one, rows replaced by a new one)
   are not versioned. `tests/Integration/Persistence/OptimisticLockingMappingTest` lists both
   kinds: a new entity must be put in one or the other.
3. A write that finds a stale copy throws Doctrine's `OptimisticLockException`. Inside
   `TransactionInterface::run()` (ADR 0014) the whole operation is rolled back: nothing of the
   action is saved. Domain events are published after the transaction, so none is sent.
4. The exception is translated once per channel, like the business exceptions (ADR 0009):
   - API: 409, by the `exception_to_status` entry already in `api_platform.yaml`;
   - pages: `Web/EventListener/ConcurrentModificationListener` sends the person back to the page
     the action came from (303), with the message `concurrency.conflict`; without a usable origin
     on this site, it answers with a 409 error page.
5. It stays an infrastructure exception, not a checked business exception: any write can meet it,
   so declaring it on every repository, use case and controller would add noise without adding
   information.
6. Tests simulate "someone else saved the same record" with `tests/Support/ConcurrentWriter`, a
   Doctrine `onFlush` listener that raises the version in the database just before the next
   versioned update (`tests/Api/Concurrency`, `features/systeme/operations-simultanees.feature`).

## Consequences

### Positive

- Two simultaneous decisions on the same record can no longer overwrite each other: one succeeds,
  the other is refused and saves nothing.
- The guard applies to every write of a versioned entity, including actions added later, without
  code in the use cases.
- The person whose action was refused is told so, and can check the record and start again.

### Negative

- A conflict refuses the whole action, even when both writes changed different fields.
- The version only detects writes that overlap **within** the requests. A form displayed long ago
  and sent after someone else changed the record is not detected, unless the form carries the
  version it was built from (`If-Match`, hidden field); not done here, as the workflow guards
  already refuse a second decision on an already decided record (422).
- PHPStan cannot see that Doctrine reads the property; one ignore rule in `phpstan.neon` covers
  `$version` in `src/Domain/Entity` only.

## Alternatives Considered

| Option                                                          | Verdict                                                                                          |
| --------------------------------------------------------------- | ------------------------------------------------------------------------------------------------ |
| `symfony/lock` around each decision                             | Rejected: one key per record and action, nothing protects the actions that forget it             |
| Pessimistic locks (`SELECT ... FOR UPDATE`) in the repositories | Rejected: every read used for a write must take it, and locks are held for the whole transaction |
| A business exception (`ConcurrentModificationException`)        | Rejected: checked exceptions would have to be declared on every write path for no extra decision |
| Version transmitted by forms and `If-Match`                     | Deferred: needed only for long-lived forms; the read models would expose the version             |
