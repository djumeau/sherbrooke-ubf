# Feature 05 — Media Library

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Admin tool and storage
> **Depends on:** Feature 04 (Bible studies)
> **Implementation rule:** Do not begin application changes until Feature 04 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Let Admins upload, organize and reuse images and files (photos, PDFs) for the site's pages, stored safely on the production host without SSH.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Prerequisite | Test the rollback steps once before this feature goes live (deferred in Feature 00): swap a copy of `public/build`, and restore a phpMyAdmin export into a scratch database, never the live one. | Feature 00 decision log, docs/ROLLBACK.md |
| Storage | Storage permissions and the public storage link were deferred until a feature adds uploads: this one. They must work without SSH. | Feature 00 §14, decision log |
| Deployment | `storage/app/` is not in Git and must never be overwritten or deleted by a code deploy. | Feature 00 §9, docs/DEPLOYMENT.md |
| Backups | File backups are set up before real content or personal information is stored. | Feature 00 §11 |
| Upload validation | Specified in its own brief: this one. | Feature 00 §11 |
| Photos | Resized and compressed before publishing; alt text in French and English; people shown only with consent (Law 25). | Feature 01 §6 |
| Access | Only Admin grants permissions so far. | Feature 00 decision log |

## 3. Scope

### Proposed for this feature

1. Upload screen for Admins, with type and size validation.
2. Image resizing to web sizes (as done for the homepage illustration).
3. Alt text in French and English for each image; a consent flag for photos of people.
4. The public storage link and writable folders on the production host, done without SSH.
5. A file backup procedure added to docs/ROLLBACK.md.
6. Feature tests: allowed and rejected uploads, access limited to Admins.

### Out of scope

- Video hosting (link to an external service instead).
- The rest of the admin dashboard (Feature 08).

## 4. Acceptance criteria (draft)

1. An Admin can upload an image or file; others cannot.
2. Invalid files are rejected.
3. Uploaded files survive a code deploy and are included in backups.
4. The storage link works on the production host.
5. The owner has reviewed and approved the feature.

## 5. Questions for the owner

1. Which file types and maximum sizes?
2. How much disk space does the HostPapa plan allow?
3. Can the public storage link be created through cPanel, or is another approach needed?
4. Should Leaders be able to upload, or Admins only?

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Media library is Feature 07 (content-first order). | Confirmed by owner; moved to Feature 05 the same day (below) |
| 2026-12-18 | Order changed: Resources needs uploads, so Media library moved before it. New order: 05 Media library, 06 Resources, 07 Inquiries. | Confirmed by owner |

---

**End of Feature 05.** Do not start Feature 06 until this feature is reviewed and accepted by the owner.
