# ADR 0020: Session Authentication and Human Validation of Accounts

- **Status**: Accepted
- **Date**: 2026-12-01
- **Origin**: Issue #17 (ADESS ecosystem)

---

## Context

Members use the web pages (Symfony UX, ADR 0019) and some integrations use the JSON API. ADESS must
prevent fake accounts: a self-registered person must not reach any member data before a human checks
them.

## Decision

1. **One stateful firewall** (`config/packages/security.yaml`): `form_login` for the pages,
   `json_login` on `POST /api/v1/auth/login` for the API; both open the same session. API Platform
   resources are therefore not stateless. An anonymous API call gets a 401, an anonymous visitor is
   redirected to the sign-in page (`AuthenticationEntryPoint`).
2. The Domain `Account` never implements a Symfony interface: `SecurityUser` is built from it in
   `Infrastructure/Security/Symfony/`, the session only keeps a checksum of the password hash.
3. A self-registered account is **pending**; `AccountUserChecker` only lets **active** accounts sign
   in. An inactive account has no role, so a suspension ends its session at the next request.
4. Global roles are only `ROLE_USER` and `ROLE_PLATFORM_ADMIN` (ADESS International). Rights inside a
   structure (member, coordinator, administrator) are authorisations checked by the use cases, not
   Symfony roles (issue #19). The first platform administrator is created with
   `bin/console app:account:create-admin`.

5. **Second factor** (issue #95): an account may add time-based one-time passwords (RFC 6238,
   behind `OneTimePasswordInterface`, implemented without a third-party library) and single-use
   recovery codes. After the password, `SecondFactorGate` marks the session as waiting for the code
   and refuses everything else (redirection for pages, 401 for the API) until
   `VerifySecondFactorUseCase` accepts a code; a time step is never accepted twice. **Remote
   sign-out** (issue #94): each account carries a session generation, increased when its sessions
   are revoked, and `SecurityUserProvider` refuses a session opened under a former generation.

## Consequences

### Positive

- One authentication for both channels; CSRF-protected sign-in form; login throttling.
- No member data is reachable by an unvalidated account.

### Negative

- API clients must keep a cookie. Opaque bearer tokens can be added later as a second authenticator.
