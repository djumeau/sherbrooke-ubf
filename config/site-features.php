<?php

/*
|--------------------------------------------------------------------------
| Site features
|--------------------------------------------------------------------------
|
| The site's features, shown as a table on the Maintenance page (Admins only) and downloadable as a Word
| document. Their names and descriptions are in lang/{locale}/pages/admin/maintenance.php (featureListLabel), under
| the same key. Add a feature here when it is planned or built, and keep it up to date. See App\Support\SiteFeatures.
|
| - area: public, accounts, dashboard or technical
| - status: planned, in_progress or live
| - live_since: the date it went live ("Y-m-d"), null until then
| - personal_data: true when it collects, stores, shows or sends personal information, uses cookies or browser
|   storage, or calls an outside service. Once live after privacy_policy_updated, it is flagged "Update needed"
|   until the privacy policy is updated, or until privacy_reviewed is set
| - privacy_reviewed: the date its effect on the privacy policy was checked and nothing had to change ("Y-m-d")
|
| The dates of the features already built come from the Git history.
|
*/

return [

    /*
     * Date of the current privacy policy, shown at the top of /fr/confidentialite and /en/privacy. Change it with
     * every edit of the policy (lang/{locale}/pages/privacy.php): it also clears the flags on the Maintenance page.
     */
    'privacy_policy_updated' => '2026-12-24',

    'features' => [
        'appearance' => ['area' => 'accounts', 'status' => 'live', 'live_since' => '2026-12-09', 'personal_data' => true],
        'foundation' => ['area' => 'technical', 'status' => 'live', 'live_since' => '2026-12-17', 'personal_data' => false],
        'accounts' => ['area' => 'accounts', 'status' => 'live', 'live_since' => '2026-12-18', 'personal_data' => true],
        'homepage' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-18', 'personal_data' => false],
        'maintenance' => ['area' => 'dashboard', 'status' => 'live', 'live_since' => '2026-12-18', 'personal_data' => false],
        'contact-form' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-21', 'personal_data' => true],
        'inquiries' => ['area' => 'dashboard', 'status' => 'live', 'live_since' => '2026-12-21', 'personal_data' => true],
        'seo' => ['area' => 'technical', 'status' => 'live', 'live_since' => '2026-12-22', 'personal_data' => false],
        'privacy-policy' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-22', 'personal_data' => false],
        'user-management' => ['area' => 'dashboard', 'status' => 'live', 'live_since' => '2026-12-22', 'personal_data' => true],
        'design-system' => ['area' => 'public', 'status' => 'in_progress', 'live_since' => null, 'personal_data' => false],
        'events-calendar' => ['area' => 'public', 'status' => 'planned', 'live_since' => null, 'personal_data' => false],
        'bible-studies' => ['area' => 'public', 'status' => 'planned', 'live_since' => null, 'personal_data' => false],
        'media-library' => ['area' => 'dashboard', 'status' => 'live', 'live_since' => '2026-12-24', 'personal_data' => true],
        'resources' => ['area' => 'public', 'status' => 'planned', 'live_since' => null, 'personal_data' => false],
        'admin-dashboard' => ['area' => 'dashboard', 'status' => 'planned', 'live_since' => null, 'personal_data' => false],
    ],

];
