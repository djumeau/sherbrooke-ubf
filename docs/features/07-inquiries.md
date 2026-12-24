# Feature 07 — Inquiries and Privacy Notice

> **Status:** In progress — contact form, dashboard inbox, production mail and privacy policy built; awaiting the owner's review of the policy text
> **Feature type:** Public form and legal page
> **Depends on:** Feature 06 (resources)
> **Implementation rule:** The owner asked for the form and inbox on 2026-12-21, ahead of Feature 06. Publish the privacy notice before the form goes live.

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
4. A privacy policy page in French and English (`/fr/confidentialite`, `/en/privacy`), linked from the footer and the form (§4).
5. Feature tests: valid and invalid submissions, rate limiting, both languages.
6. Registration requests: a visitor asks for an account through the contact form, and an Admin creates it from the inbox (§4).

### Out of scope

- Newsletter or mailing lists.
- Analytics (needs its own decision; mentioned in Feature 00 §11).

## 4. Owner's instructions (2026-12-21)

### Contact form (contact page)

| Field | Notes |
|---|---|
| Name | Required |
| Email | Required, valid address |
| Category | Drop-down, required: Bible study – group; Bible study – individual; Sunday service; Other (`App\Enums\InquiryCategory`) |
| Message | Required |

- Each inquiry is stored in the `inquiries` table, with the page language it was sent from.
- Spam protection: a hidden field that robots fill in (nothing is stored), and at most 5 inquiries an hour from one IP address.

### Managing inquiries (dashboard, Admin only)

1. A text field sets the email address that receives a copy of each new inquiry (`settings` table, key `inquiry_copy_email`). Empty sends the copy to the site's sending address (`MAIL_FROM_ADDRESS`). Replying to the copy from a mail app writes to the visitor.
2. Each inquiry is a row: name, email, category, date received, and an icon showing whether it has been opened (visited).
3. A **View** button opens an Alpine.js modal with the details; the first opening marks the inquiry as read (`read_at`).
4. Under the details, a reply field and a **Send** button email the reply to the visitor, as written; the rest of the email is in French then English. Sending sets `responded` to true and records `responded_at` (date and time) and the reply text. A responded inquiry shows its reply instead of the reply field.
5. A **Delete** button removes the inquiry, after a confirmation.

### Privacy policy (2026-12-22)

- Its own page: `/fr/confidentialite` and `/en/privacy` (no accents in addresses). Text in `lang/*/pages/privacy.php`, page in `resources/views/pages/privacy/index.blade.php`; its date (`$lastUpdated`) changes with every edit.
- Linked from the footer of every public page, and from a line under the contact form saying why the name and email address are asked for.
- Person in charge of protecting personal information: David Jumeau (Developer), `admin@sherbrooke.university-bible-fellowship.ca` (`privacy_officer_name` and `privacy_officer_email` in `config/ministry.php`).
- Inquiries are kept only as long as needed to reply and follow up, then deleted by an Admin. No automatic deletion.
- The policy describes what the site does: no analytics, no advertising, only necessary cookies (session and "Remember me"), inquiry copies in the Gmail inbox, hosting and mail with HostPapa.

### Registration requests (2026-12-22)

Only an Admin enrols a new user: accounts are not open to public registration. Each account has a profile (role, `App\Enums\UserRole`): Guest, Member, Leader or Admin. "User" and "Guest" are the same profile (owner, 2026-12-22), so the code keeps its names.

**Contact page**

1. The contact form has a checkbox **"I would like to register"** (« Je souhaite m’inscrire »), under the message and unticked by default, so a visitor can ask for an account whatever the subject of their message. It is not a category in the drop-down (owner, 2026-12-22).
2. The request is stored with the inquiry (`wants_account`, true or false). Nothing else changes for the visitor: the inquiry is sent and confirmed as usual, and no account is created yet.

**Dashboard (Admin only)**

3. An inquiry with a registration request is flagged with an **Account request** badge in the inbox list and in its details, and the copy email says so, so the Admins see it without opening the inquiry.
4. Its row has an **Add User** button, with a person icon (Flux's `user-plus`), next to **View** and **Delete**. Rows without a request have no such button.
5. **Add User** opens a confirmation filled in from the inquiry: name, email address and profile (Guest by default), which the Admin can change. **Create account** creates the account, already verified, with a random password no one knows. The new user receives an email (`App\Mail\AccountCreated`, sent by `App\Actions\InviteUser`, which the Users page also uses: Feature 08 §4), in French then English, with a link in each language to choose their own password: Fortify's password-reset page, so the link expires after 60 minutes (`auth.passwords.users.expire`), and after that they use "Forgot your password?" on the sign-in page (owner, 2026-12-22). No password is ever sent or seen. The button then shows **Account created** (disabled). An email address that already has an account is refused. If the email can't be sent, the account is still created and the Admin is told that the user can use "Forgot your password?".
6. Creating the account doesn't reply to the inquiry, mark it as responded or delete it: the Admin still handles the message itself as in §4.

**Follows from this**

- Public registration is off (Fortify's registration feature in `config/fortify.php`, and the login page's "Sign up" link), so an Admin is the only way in (owner, 2026-12-22).
- The privacy policy (`lang/*/pages/privacy.php`) says that accounts are created by an Admin on request, and that a registration request is kept with the inquiry.

**Status (2026-12-22):** built.

## 5. Acceptance criteria (draft)

1. A visitor can send an inquiry in either language, and the owner receives it.
2. Invalid and repeated submissions are rejected.
3. The privacy notice is published and approved by the owner.
4. A visitor can ask for an account from the contact form; the request is flagged in the inbox, and an Admin can create the account from it with **Add User**.
5. The owner has reviewed and approved the feature.

## 6. Questions for the owner

1. ~~Which address sends the emails (`MAIL_FROM_ADDRESS`), and which mail server does production use?~~ Answered 2026-12-22: `admin@sherbrooke.university-bible-fellowship.ca` through HostPapa (§7).
2. ~~How long should inquiries be kept before they are deleted?~~ Answered 2026-12-22: until handled (§4).
3. ~~Who is the person in charge of protecting personal information (required by Law 25)?~~ Answered 2026-12-22: David Jumeau (§4).
4. ~~Turn off public registration?~~ Answered 2026-12-22: yes; done.
5. ~~Rename the Member profile to User?~~ Answered 2026-12-22: "User" and "Guest" are the same profile; the names stay as they are.
6. ~~Checkbox or category?~~ Answered 2026-12-22: a checkbox, not a category; done.
7. ~~**Add User**: how does the new user get a password?~~ Answered 2026-12-22: a set-password email (the password-reset link, 60 minutes); done (§4).

## 7. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Inquiries, with the privacy notice, is Feature 06 (content-first order). | Confirmed by owner; moved to Feature 07 the same day (below) |
| 2026-12-18 | Order changed: Resources needs uploads, so Media library moved before it. New order: 05 Media library, 06 Resources, 07 Inquiries. | Confirmed by owner |
| 2026-12-21 | Contact form (name, email, category, message) and the Admin inbox on the dashboard built ahead of Feature 06, as instructed in §4. Inquiries are stored. | Requested by owner |
| 2026-12-21 | Spam protection: hidden field and 5 inquiries an hour per IP address, no captcha. | Proposed; owner to confirm |
| 2026-12-22 | Production mail sends through the HostPapa mailbox `admin@sherbrooke.university-bible-fellowship.ca`: HostPapa blocks Gmail's mail server (docs/DEPLOYMENT.md, Email). | Done |
| 2026-12-22 | Privacy policy on its own page, `/fr/confidentialite` and `/en/privacy`, linked from the footer and the form. Person in charge: David Jumeau (Developer), site mailbox. Inquiries kept until handled. | Decided by owner; text awaiting the owner's review |
| 2026-12-22 | Registration requests: an "I would like to register" option on the contact form, flagged in the inbox, with an **Add User** button (person icon) on the row. Only an Admin enrols a new user (§4). | Requested by owner; details proposed, owner to confirm (§6) |
| 2026-12-22 | Public registration off. "I would like to register" is a checkbox, not a category (`wants_account`), flagged as **Account request** in the inbox and the copy email. Profile names unchanged: "User" and "Guest" are the same. Privacy policy updated. | Decided by owner; built |
| 2026-12-22 | **Add User** built: confirmation with name, email and profile (Guest by default), a verified account with an unknown random password, and a set-password email in the inquiry's language using the 60-minute password-reset link. One account per email address. | Decided by owner; built |
| 2026-12-24 | Every email is bilingual, French first then English: subject, sender name, header and footer in both languages; each language has its own section and button, linking to the page in that language. | Requested by owner |

---

**End of Feature 07.** Do not start Feature 08 until this feature is reviewed and accepted by the owner.
