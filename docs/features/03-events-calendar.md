# Feature 03 — Events and Calendar

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Public content
> **Depends on:** Feature 02 (homepage)
> **Implementation rule:** Do not begin application changes until Feature 02 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Publish Sherbrooke UBF's regular and one-time events in French and English: a list of upcoming events, a calendar view, and the homepage's "What we do" cards fed from real event records.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Event card | Numbered torn-paper card: sage number with a dark-red underline, bold serif title, timing in sage ("Every Wednesday", "Sunday, December 20"), then dates, hours and place. Built in Feature 01. | Feature 01 §2 |
| Button | "View Full Calendar" sage pill with a calendar icon and an arrow. | Feature 01 §2 |
| Privacy | A private home is named only with the hosts' agreement and never with an address. | Feature 01 decision log |
| Content | French and English versions for each record; no machine-translated content published without owner review. | Feature 00 §7 |
| Database | Migrations and queries must work on PostgreSQL (local) and MySQL 8.4 (production). | Feature 00 §6 |

## 3. Scope

### Proposed for this feature

1. Event records: title, description, place, start and end, in French and English.
2. Recurring events (for example, every Wednesday) as well as one-time events.
3. Public list of upcoming events and a calendar view.
4. Homepage "What we do" cards read from event records.
5. Dates and times formatted for `fr_CA` and `en_CA`, in Sherbrooke's time zone.
6. A temporary way for an Admin to add events until the dashboard exists (Feature 08), or seed data approved by the owner.
7. Feature tests for listing, recurrence and both languages.

### Out of scope

- Registration or sign-up for events.
- The full admin dashboard (Feature 08).
- Calendar subscriptions (iCal) unless the owner asks for them.

## 4. Acceptance criteria (draft)

1. Upcoming events show correctly in both languages, with correct dates and times.
2. Recurring events appear on every expected date.
3. The homepage cards show real events.
4. Migrations run on PostgreSQL and on the production MySQL.
5. The owner has reviewed and approved the feature.

## 5. Questions for the owner

1. Which events and recurrence patterns are needed (weekly, monthly, exceptions such as holidays)?
2. Calendar layout: month grid, list only, or both?
3. Should past events stay visible?
4. Who adds events before Feature 08: the owner through a simple Admin form, or seed data?

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Events and calendar is Feature 03 (content-first order). | Confirmed by owner |

---

**End of Feature 03.** Do not start Feature 04 until this feature is reviewed and accepted by the owner.
