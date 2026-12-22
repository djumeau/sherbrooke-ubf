<?php

/*
|--------------------------------------------------------------------------
| Ministry details
|--------------------------------------------------------------------------
|
| Public details shown in the site footer and on the contact page. Leave a value null to hide it:
| the footer shows only what is filled in. See docs/features/01-design-system.md, §12.
|
*/

return [

    /*
     * Sunday worship start time, 24-hour "HH:MM" (e.g. "14:00"). Shown in the visitor's language.
     */
    'sunday_worship_time' => '09:00',

    /*
     * Sunday worship end time, 24-hour "HH:MM". Leave null to show the start time only.
     */
    'sunday_worship_end_time' => '11:30',

    /*
     * Where Sunday worship meets: a public venue, never a private home. The address is shown with the
     * city and province in the visitor's language. Leave a value null to hide it.
     */
    'sunday_worship_venue' => 'Caffucino',

    'sunday_worship_street_address' => '1700 Rue King Ouest',

    'sunday_worship_postal_code' => 'J1J 2C9',

    /*
     * Full addresses of the ministry's public pages, e.g. "https://www.instagram.com/...".
     */
    'instagram_url' => 'https://www.instagram.com/sherbrookeubf',

    'whatsapp_url' => null,

    /*
     * The person in charge of protecting personal information (Quebec's Law 25), named on the privacy page with
     * their title (pages/privacy.officerTitleLabel) and email address. Required: the page always shows them.
     */
    'privacy_officer_name' => 'David Jumeau',

    'privacy_officer_email' => 'admin@sherbrooke.university-bible-fellowship.ca',

    /*
     * The ministry's own mailing address, given to search engines only (structured data, docs/SEO.md), never
     * shown on a page. Empty by default: it may be a private home, so it is set in the server's .env only once
     * the owner decides to publish it, and is never written in this file or in Git. The meeting place above
     * is not the ministry's address.
     */
    'organization_street_address' => env('MINISTRY_ORGANIZATION_STREET_ADDRESS'),

    'organization_postal_code' => env('MINISTRY_ORGANIZATION_POSTAL_CODE'),

];
