# Feature 08 — Admin Dashboard

> **Status:** Draft outline — user management built ahead (§4); the rest not started, owner decisions required (see §6)
> **Feature type:** Admin tool
> **Depends on:** Feature 07 (inquiries)
> **Implementation rule:** Apart from user management (§4), built at the owner's request, do not begin application changes until Feature 07 is accepted, the owner has made the decisions in §6, and the implementation plan is approved.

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
5. User management: the Users page (§4).
6. Permission rules per role, enforced in policies and covered by tests.

### Out of scope

- Content features not yet briefed.
- Analytics, unless the owner approves a privacy-respecting tool.

## 4. Owner's instructions: user management (2026-12-22)

Built ahead of the rest of this feature, at the owner's request, as Feature 07's contact form was.

### Users page

A page of its own in the dashboard sidebar, **Users** (`/fr/users`, `/en/users`), in `resources/views/pages/admin/⚡users.blade.php`.

| Profile | Sees the page | Manages accounts |
|---|---|---|
| Guest, Member | No (403, no sidebar link) | No |
| Leader | Yes: the list only, without any controls | No: Leaders ask an Admin for changes, outside the site |
| Admin | Yes | Yes |

Gates in `App\Providers\AppServiceProvider`: `view-users` (Leader, Admin) for the page, `manage-users` (Admin) for every action. Each action checks the gate itself, so it is refused even when called directly.

1. The list: name, email address, profile, status (Active or Suspended), date created, 25 a page, sorted by name, with a search by name or email address.
2. **Add User**: creates an account without a contact-form request: name, email address and profile (Guest by default). There is no language field: emails are bilingual, French first. The new user receives the set-password email, as with Add User in the inbox (Feature 07 §4). Both use `App\Actions\InviteUser`.
3. **Profile**: a drop-down on the row: Guest, Member, Leader or Admin.
4. **Send set-password link**: emails the user a new 60-minute link to choose their password, in French then English, for a user who lost theirs or whose link expired.
5. **Suspend** (after a confirmation) and **Reactivate**: a suspended account (`users.suspended_at`) is signed out at its next request and cannot sign in, by password, passkey or "Remember me" (`App\Http\Middleware\EnsureAccountIsActive`, on every web request). The sign-in page then says the account is suspended. Nothing else about the account changes.
6. **Delete**: after a confirmation.
7. An Admin cannot change, suspend or delete their own account on this page; their own is managed from their settings. In the settings, the only active Admin (a suspended Admin doesn't count, `User::isOnlyAdmin()`) cannot delete their account: instead of the button, a message says "You are the only administrator. Create a new user and assign the Administrator profile to them." So the site always keeps at least one Admin (owner, 2026-12-22).

## 5. Acceptance criteria (draft)

1. Admins can manage every content type in both languages, and the accounts (§4).
2. Each role can do only what the owner approved.
3. Every screen works on phone and desktop.
4. The owner has reviewed and approved the feature.

## 6. Questions for the owner

1. What may Leaders and Members do (for example, Leaders edit events, Members see member-only content)?
2. Should French and English be edited side by side, or one language at a time?
3. Is a history of changes needed (who changed what)?
4. Should content changes be reviewed before publishing (draft and publish), or go live immediately?

## 7. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Admin dashboard is Feature 08 (content-first order), after the public content it manages. | Confirmed by owner |
| 2026-12-22 | User management built ahead (§4): a Users page; Leaders and Admins see the list; only Admins add accounts, change profiles, send set-password links, suspend and delete. Leaders ask an Admin for changes. | Requested by owner; built |
| 2026-12-24 | Add User has no language field: the account takes the language of the page the Admin is on. | Requested by owner |
| 2026-12-24 | Every email is bilingual, French first then English: subject, sender name, header and footer in both languages; each language has its own section and button, linking to the page in that language. | Requested by owner |

---

**End of Feature 08.** Features after this one are not yet planned.
