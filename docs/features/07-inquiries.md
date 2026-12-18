# Feature 07 — Inquiries and Privacy Notice

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Public form and legal page
> **Depends on:** Feature 06 (resources)
> **Implementation rule:** Do not begin application changes until Feature 06 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Let visitors contact Sherbrooke UBF through a form in French and English, and publish the privacy notice that collecting their personal information requires.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Prerequisite | Test the rollback steps once before this feature goes live (deferred in Feature 00): swap a copy of `public/build`, and restore a phpMyAdmin export into a scratch database, never the live one. | Feature 00 decision log, docs/ROLLBACK.md |
| Listed feature | Inquiries are a later feature. | Feature 00 §4 |
| Security | CSRF protection and secure session cookies when user-facing forms exist. | Feature 00 §11 |
| Privacy | Privacy notices are specified in their own brief; Quebec's privacy law (Law 25) applies to personal information. | Feature 00 §11, Feature 01 §6 |
| Mail | Mail transport and sender are configured in the feature that first sends mail. | Feature 00 §5.3 |
| Form fields | Flux form fields themed to the brand, and the success/error message banner, from Feature 01. | Feature 01 §3 |

## 3. Scope

### Proposed for this feature

1. Contact form (name, email, message) with validation and spam protection.
2. Inquiries sent by email to the owner and/or stored for the admin dashboard (Feature 08).
3. Production mail settings, without putting credentials in Git.
4. A privacy notice page in French and English, linked from the footer and the form.
5. Feature tests: valid and invalid submissions, rate limiting, both languages.

### Out of scope

- Newsletter or mailing lists.
- Analytics (needs its own decision; mentioned in Feature 00 §11).

## 4. Acceptance criteria (draft)

1. A visitor can send an inquiry in either language, and the owner receives it.
2. Invalid and repeated submissions are rejected.
3. The privacy notice is published and approved by the owner.
4. The owner has reviewed and approved the feature.

## 5. Questions for the owner

1. Which address receives inquiries, and which address sends them? (Footer contact email is still open in Feature 01 §12.)
2. Should inquiries also be stored in the database, and for how long?
3. Who is the person in charge of protecting personal information (required by Law 25)?
4. Spam protection: honeypot and rate limiting only, or a captcha?

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Inquiries, with the privacy notice, is Feature 06 (content-first order). | Confirmed by owner; moved to Feature 07 the same day (below) |
| 2026-12-18 | Order changed: Resources needs uploads, so Media library moved before it. New order: 05 Media library, 06 Resources, 07 Inquiries. | Confirmed by owner |

---

**End of Feature 07.** Do not start Feature 08 until this feature is reviewed and accepted by the owner.
