<?php

/*
 * Text used only on this page (resources/views/pages/admin/⚡maintenance.blade.php), as __('pages/admin/maintenance.key').
 * Text shared by several pages stays in lang/en_CA.json.
 */

return [

    'areaLabel' => 'Area',
    'areaListLabel' => [
        'accounts' => 'Accounts',
        'dashboard' => 'Dashboard',
        'public' => 'Public site',
        'technical' => 'Technical',
    ],
    'clearCachesLabel' => 'Clear caches',
    'confirmPendingMigrationsLabel' => 'Run the pending migrations? Back up the database first.',
    'descriptionLabel' => 'Run after a deploy. Back up the database before running migrations.',
    'downloadWordLabel' => 'Download (Word)',
    'featureDescriptionLabel' => 'Description',
    'featureLabel' => 'Feature',
    'featureListLabel' => [
        'accounts' => ['name' => 'Accounts and sign-in', 'description' => 'Sign-in, profiles (Guest, Member, Leader, Admin), password reset, two-factor authentication, passkeys, account settings and deletion.'],
        'admin-dashboard' => ['name' => 'Admin dashboard', 'description' => 'Managing the site\'s content from the dashboard (Feature 08). User management is already built.'],
        'appearance' => ['name' => 'Light or dark display', 'description' => 'Display choice on account pages, saved in the browser.'],
        'bible-studies' => ['name' => 'Bible studies', 'description' => 'Study series and their documents (Feature 04).'],
        'contact-form' => ['name' => 'Contact page and form', 'description' => 'Contact details and form, with the "I would like to register" request, spam protection and a copy to the ministry\'s inbox (Gmail).'],
        'design-system' => ['name' => 'Design system', 'description' => 'Colours, fonts, logos and shared components (Feature 01); owner assets and decisions pending.'],
        'events-calendar' => ['name' => 'Events and calendar', 'description' => 'Upcoming events and recurring activities, in both languages (Feature 03).'],
        'foundation' => ['name' => 'Bilingual site and hosting', 'description' => 'Addresses in French and English (/fr, /en), hosting on HostPapa, deployment and rollback guides.'],
        'homepage' => ['name' => 'Homepage', 'description' => 'Welcome, Sunday worship, featured events and the ministry\'s introduction.'],
        'inquiries' => ['name' => 'Inquiry inbox', 'description' => 'Messages from the contact form: open, reply by email, delete (Admins).'],
        'maintenance' => ['name' => 'Maintenance', 'description' => 'Clear caches, run migrations, this feature list (Admins).'],
        'media-library' => ['name' => 'Media gallery', 'description' => 'Photos, illustrations, videos and PDF documents by category, with permission requests to the people shown, and media featured on the homepage (Feature 05).'],
        'privacy-policy' => ['name' => 'Privacy policy', 'description' => 'Law 25 privacy policy, /fr/confidentialite and /en/privacy.'],
        'resources' => ['name' => 'Resources', 'description' => 'Documents and links for members and visitors (Feature 06).'],
        'seo' => ['name' => 'Search engines (SEO)', 'description' => 'Page titles and descriptions, link previews, hreflang links, sitemap and structured data.'],
        'user-management' => ['name' => 'User management', 'description' => 'Accounts created by Admins from registration requests, profiles, set-password links, suspension and deletion.'],
    ],
    'featureStatusLabel' => 'Status',
    'featuresDocumentTitleLabel' => ':site website: features',
    'featuresFileNameLabel' => 'Sherbrooke UBF site features',
    'featuresGeneratedLabel' => 'Generated on :date',
    'featuresHeadingLabel' => 'Site features',
    'featuresIntroductionLabel' => 'What the site does, when each feature went live, and whether the privacy policy describes it. The list is kept in config/site-features.php: add a feature there when it is planned or built.',
    'liveSinceLabel' => 'Live since',
    'migrationStatusLabel' => 'Migration status',
    'migrationsUpToDateLabel' => 'All migrations have been run. Run migrations becomes active when a new migration file is deployed.',
    'migrationsWaitingToRunLabel' => 'Migrations waiting to run:',
    'noLabel' => 'No',
    'noMigrationsToRunLabel' => 'No migrations to run.',
    'openPrivacyPolicyLabel' => 'Open the privacy policy',
    'personalDataLabel' => 'Personal data',
    'privacyCoveredLabel' => 'Covered',
    'privacyNotLiveLabel' => 'When live',
    'privacyNotNeededLabel' => 'Not needed',
    'privacyPolicyDateLabel' => 'Privacy policy last updated: :date.',
    'privacyReviewedLabel' => 'Reviewed, no change',
    'privacyUpToDateLabel' => 'The privacy policy describes every live feature that handles personal data.',
    'privacyUpdateHowLabel' => 'Update the policy text (lang/*/pages/privacy.php), then its date in config/site-features.php (privacy_policy_updated). If a feature changes nothing in the policy, set its privacy_reviewed date instead.',
    'privacyUpdateNeededLabel' => 'Update needed',
    'privacyUpdateNeededMessageLabel' => 'Privacy policy update needed: :count feature handles personal data and went live after the policy\'s date (:features).|Privacy policy update needed: :count features handle personal data and went live after the policy\'s date (:features).',
    'resultLabel' => 'Result',
    'runMigrationsLabel' => 'Run migrations',
    'statusListLabel' => [
        'in_progress' => 'In progress',
        'live' => 'Live',
        'planned' => 'Planned',
    ],
    'yesLabel' => 'Yes',

];
