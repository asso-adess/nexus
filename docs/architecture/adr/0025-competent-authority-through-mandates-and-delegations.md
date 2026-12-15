# ADR 0025: Competent Authority Through Mandates and Delegations

- **Status**: Proposed
- **Date**: 2026-12-15
- **Origin**: issue #119; complement of LOT 01 dated 14 December 2026 (answers Q1 and Q2, section 2),
  a proposal still to be confirmed by the Presidency. Extends ADR 0023.

---

## Context

Some decisions are reserved to the authority of a structure: approving an exceptional access,
authorising a diffusion outside the structure, authorising AI processing, approving a document.
Until now the code gave them to a technical role (another platform administrator, or the
administrator of the structure), as a provisional choice waiting for an arbitration. The complement
of LOT 01 dated 14 December 2026 states the rule, as a proposal still to be confirmed by the
Presidency:

- the decision belongs to the president of the structure concerned, or to a person they expressly
  delegated it to;
- a technical administrator does not decide by their role alone: the administration executes;
- identity, membership, mandate, function, delegation and habilitation are separate notions;
- suspending an account or an access does not revoke a mandate;
- the 2027 target texts are prepared and tested, and are not applicable before their adoption.

ADR 0023 already says that administering the platform grants no business right. The same reasoning
applies to reserved decisions.

## Decision

A **mandate** (`App\Domain\Entity\Mandate`) records that a person holds a function of the reference
list (`MandateFunction`) in a structure, from a proof of designation whose reference is mandatory.
A **delegation** (`Delegation`) is given from a mandate, for one power, a stated object and a
limited time.

A reserved decision is a **power** (`App\Domain\ValueObject\Mandate\Power`). Use cases ask
`App\Application\Service\Security\CompetentAuthority` whether the actor holds it:

- by a mandate in force, recorded on the acts in force, whose function holds the power
  (`Power::isHeldBy()`: the president, today);
- or by a delegation in force coming from such a mandate.

Rules that follow:

- A delegation always comes from a mandate, so a delegate cannot delegate in turn. It lapses when
  the mandate ends, and it cannot last longer than the mandate.
- A mandate recorded on the 2027 target texts (`MandateBasis::Target2027`) gives no power.
- An administrator (of the structure or of the platform) records a mandate and its end. This is an
  administrative act: the administration records the decision of the competent instance and never
  its own mandate.
- A mandate gives no right on the content of the structure and no administrative right: those come
  from a habilitation (ADR 0023).
- The account status is not part of the mandate. A suspended holder keeps the mandate, but cannot
  act on the platform; the structure then has no authority able to act there, and what the power
  conditions stays closed.
- The title under which a decision is taken (`mandate:<function>` or `delegation:<id>`) is kept
  with the decision.

## Consequences

- Without a recorded competent authority, nothing that depends on a power opens. This is the
  expected default: refusing or suspending.
- Which function holds which power is one method. If the Presidency confirms another rule, only
  `Power::isHeldBy()` changes.
- The platform does not check the proof itself: it keeps its reference. Checking the document
  belongs to the person who records it, and the decision history tells who did.
- Collegial decisions (board, general assembly) are not modelled as votes: an administrator records
  their result with its reference.
- The composition rules of the 2027 target texts (size of the board, of the bureau, of the ethics
  committee) are not enforced: governance is outside LOT 01.
