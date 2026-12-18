# Feature 06 — Resources

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Public content
> **Depends on:** Feature 05 (media library), for file uploads
> **Implementation rule:** Do not begin application changes until Feature 05 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Offer resources to visitors and members in French and English. The kind of resources is to be defined by the owner.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Listed feature | Resources are a later feature built from the design-system pieces. | Feature 00 §1, Feature 01 §1 |
| Languages | French and English versions of each resource description. | Feature 00 §7 |
| Files | Uploaded files need the storage permissions and public storage link deferred in Feature 00, and upload validation in its own brief; both come from Feature 05 (Media library). | Feature 00 §11, decision log |

## 3. Scope

### Proposed for this feature

To be defined with the owner. Possible parts:

1. A resources page listing items by category, in French and English.
2. Links to external resources, and file downloads using the Feature 05 media library.
3. Feature tests for both languages.

### Out of scope

- The upload screen and storage setup (Feature 05, Media library).
- Editing from the admin dashboard (Feature 08).

## 4. Acceptance criteria (draft)

1. Resources display correctly in both languages.
2. Every link and download works.
3. The owner has reviewed and approved the feature.

## 5. Questions for the owner

1. What resources: links, PDFs, audio or video messages, reading plans?
2. Are any for members only?
3. Who holds the rights to each resource?

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Resources is Feature 05 (content-first order). | Confirmed by owner; moved to Feature 06 the same day (below) |
| 2026-12-18 | Order changed: Resources needs uploads, so Media library moved before it. New order: 05 Media library, 06 Resources, 07 Inquiries. | Confirmed by owner |

---

**End of Feature 06.** Do not start Feature 07 until this feature is reviewed and accepted by the owner.
