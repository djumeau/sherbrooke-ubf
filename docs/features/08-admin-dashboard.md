# Feature 08 — Admin Dashboard

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Admin tool
> **Depends on:** Feature 07 (inquiries)
> **Implementation rule:** Do not begin application changes until Feature 07 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Give Sherbrooke UBF its own administration dashboard to manage the site's content (events, Bible studies, resources, inquiries, media) in French and English, without editing code.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Listed feature | The site will have its own administration dashboard for managing content. | Feature 00 §2 |
| Roles | Guest, Member, Leader and Admin exist (`App\Enums\UserRole`); only Admin grants anything so far. New accounts are Guests; the role cannot be set through any form. | Feature 00 decision log |
| Permissions | Role design and content permissions are specified in their own brief: this one. | Feature 00 §11 |
| Accounts | No admin accounts with hardcoded passwords in production seeders. | Feature 00 §11 |
| Languages | Each content record has French and English versions; no machine-translated content published without owner review. | Feature 00 §7 |
| Independence | No shared accounts or data with Montreal UBF. | Feature 00 §3 |

## 3. Scope

### Proposed for this feature

1. Dashboard home for signed-in staff, in French and English.
2. Create, edit and delete screens for events, Bible studies, resources, and homepage text.
3. Inquiries inbox: already built in Feature 07 (§4); this feature only links it into the dashboard navigation.
4. Media picker using the Feature 05 library.
5. User management: an Admin changes a user's role.
6. Permission rules per role, enforced in policies and covered by tests.

### Out of scope

- Content features not yet briefed.
- Analytics, unless the owner approves a privacy-respecting tool.

## 4. Acceptance criteria (draft)

1. Admins can manage every content type in both languages.
2. Each role can do only what the owner approved.
3. Every screen works on phone and desktop.
4. The owner has reviewed and approved the feature.

## 5. Questions for the owner

1. What may Leaders and Members do (for example, Leaders edit events, Members see member-only content)?
2. Should French and English be edited side by side, or one language at a time?
3. Is a history of changes needed (who changed what)?
4. Should content changes be reviewed before publishing (draft and publish), or go live immediately?

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Admin dashboard is Feature 08 (content-first order), after the public content it manages. | Confirmed by owner |

---

**End of Feature 08.** Features after this one are not yet planned.
