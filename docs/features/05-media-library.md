# Feature 05 — Media Library

> **Status:** Media gallery built (§4) — owner review pending. PDFs and other files are not started
> **Feature type:** Admin tool and storage
> **Depends on:** Feature 04 (Bible studies)
> **Implementation rule:** The media gallery (§4) was built ahead of Feature 04, at the owner's request. Do not begin the rest until the owner has made the decisions in §6.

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

## 4. Media gallery (owner's instructions, 2026-12-24)

**Media gallery** in the dashboard sidebar: `/fr/gallery`, `/en/gallery`.

| Who | Sees | Manages |
|---|---|---|
| Visitor | Media featured on the homepage | No |
| Guest, Member | Media every tagged person allows, never the people's names or email addresses | No |
| Leader, Admin (`manage-media` gate) | Everything | Yes |

1. **Categories**, titled in French and English, with an Add category card. A category is deleted only once it is empty.
2. **Media**: a photo (JPEG, PNG, WebP), an illustration (SVG), a video (a link to YouTube or Vimeo, with a thumbnail picture) or a document (a PDF in French and one in English, both required, with a thumbnail picture). A document opens in the language the visitor is viewing the site in. Each has alternative text in both languages, a credit (name), a category and tags. Files are 7 MB at most and pictures 20 megapixels at most. Files can't be replaced afterwards, because permissions are given for them.
3. **Tags** in both languages (UBF / CBU), added and ticked in the category form and in the media form. The list under the categories renames or deletes them. A category's tags are its own: its media don't inherit them.
4. **People**: each recognizable person is tagged by name and email address (a parent's, for a child). The site emails them a private link, in French then English, to allow or refuse public use; they can change their answer with the same link. An answer given in person can be recorded by hand.
5. **Homepage**: media can be featured only when every tagged person allows it, and leaves the homepage as soon as one withdraws. The six chosen last are shown, under "In pictures" / "En images". Videos are plain links, so no cookie banner is needed (docs/SEO.md).

Storage: files are on the private disk (`storage/app/private/media`) and sent by `App\Http\Controllers\MediaFileController`, which checks who may see each one. No public storage link is needed. Pictures are saved again as WebP (1600 px and 640 px) without the camera's data, such as GPS position. SVG files with scripts or outside links are refused (`App\Rules\SafeSvg`). PDFs are kept as they are, including their properties (author), and must be made accessible before they are uploaded (WCAG).

## 5. Acceptance criteria (draft)

1. An Admin can upload an image or file; others cannot.
2. Invalid files are rejected.
3. Uploaded files survive a code deploy and are included in backups.
4. The storage link works on the production host.
5. The owner has reviewed and approved the feature.

## 6. Questions for the owner

1. Which file types and maximum sizes? Answered (§4), PDFs included.
2. How much disk space does the HostPapa plan allow?
3. ~~Can the public storage link be created through cPanel, or is another approach needed?~~ Not needed (§4).
4. ~~Should Leaders be able to upload, or Admins only?~~ Leaders and Admins (owner, 2026-12-24).

## 7. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Media library is Feature 07 (content-first order). | Confirmed by owner; moved to Feature 05 the same day (below) |
| 2026-12-18 | Order changed: Resources needs uploads, so Media library moved before it. New order: 05 Media library, 06 Resources, 07 Inquiries. | Confirmed by owner |
| 2026-12-24 | Media gallery built (§4). Leaders and Admins manage it; videos are links to YouTube or Vimeo; permission is requested by email. | Requested by owner; built |
| 2026-12-24 | Tags are added in the category and media forms, not with a separate button. | Requested by owner; built |
| 2026-12-24 | PDF documents added to the gallery, with a file in each language; the page language decides which one opens. | Requested by owner; built |

---

**End of Feature 05.** Do not start Feature 06 until this feature is reviewed and accepted by the owner.
