<?php

/*
 * Text used only on this page (resources/views/pages/privacy/index.blade.php), as __('pages/privacy.key').
 * Text shared by several pages stays in lang/en_CA.json. Keep it true to what the site does: change the page
 * whenever the way the site handles personal information changes, and update its date (Feature 07).
 */

return [

    'descriptionLabel' => 'How Sherbrooke UBF handles your personal information, in line with Quebec\'s Law 25.',
    'lastUpdatedLabel' => 'Last updated: :date',
    'introductionLabel' => 'We are committed to handling your personal information transparently and securely, in line with Quebec\'s Law 25 (Act respecting the protection of personal information in the private sector). We collect as little as possible. The site shows no advertising, uses no audience measurement or analytics service, and sets no cookies other than the ones it needs to work. This policy describes what the site actually does with your information.',

    'collectedHeadingLabel' => '1. The information we collect',
    'collectedIntroductionLabel' => 'You can read every public page without an account and without giving us any personal information. We collect information only in the following cases:',
    'collectedItemsLabel' => [
        'Contact form: your name, your email address, the category you choose, your message, whether you ticked "I would like to register", the language of the page and the date it was sent. When we handle it, we also record when it was opened, our reply and when it was sent. Your IP address is used to limit the number of messages sent in a short time: it is kept for one hour only, and is not stored with your message.',
        'Account: accounts are not open to public registration. An Administrator creates yours when you ask for one with the contact form ("I would like to register"). It holds your name, your email address, your profile (Guest, Member, Leader or Administrator, which decides what you can see), the language of the emails we send you, whether the account is suspended, and your password, in encrypted (hashed) form that no one can read. If you turn them on, two-factor authentication and passkeys are stored in a protected form.',
        'Cookies: only the ones the site needs. One keeps your visit open and protects forms against forged requests; it expires after 2 hours of inactivity. If you tick "Remember me" when signing in, a second one keeps you signed in until you sign out. No cookie is used for advertising or statistics.',
        'Display preference: on account pages, your choice of light or dark display is saved in your own browser, not on our servers.',
        'Technical data: each visit opens a session on our server, which records your IP address and the type of browser, and is deleted once it expires. Our hosting provider also keeps standard server logs (IP address, pages requested, errors) to keep the site running and secure.',
        'Media gallery: when you, or a child you are the parent of, can be recognized in a photo, video or document of the ministry, we record your name, your email address, the language of our request, and your answer to it (allowed or refused) with its date. Photos are saved without the data written by the camera, such as the place where they were taken.',
    ],

    'purposesHeadingLabel' => '2. Why we use your information',
    'purposesIntroductionLabel' => 'We use your information only to:',
    'purposesItemsLabel' => [
        'reply to the messages you send us through the contact form, by email, in the language you wrote in;',
        'create the account you asked for, sign you in to it and send the emails it needs: a link to choose your password when it is created, and password resets. No password is ever sent by email;',
        'ask for your permission before using publicly a photo, video or document that shows you, and keep your answer;',
        'show the site in the language you chose;',
        'protect the site against spam and abuse: the contact form uses a hidden field and a limit of 5 messages an hour, without any outside verification service (CAPTCHA).',
    ],

    'accessHeadingLabel' => '3. Who can see your information',
    'accessTextLabel' => 'Only the site\'s Administrators can see the messages sent through the contact form. Leaders and Administrators can see the list of accounts (name, email address, profile and whether the account is suspended); only Administrators can change a profile, suspend an account or delete it. Your messages are never published on the site. Leaders and Administrators can see the names, email addresses and answers of the people in the media gallery. Other signed-in accounts see a photo, video or document in it only when everyone we have identified there has given permission, and the public only when it is also chosen for the homepage.',

    'retentionHeadingLabel' => '4. Where your information is kept, and for how long',
    'retentionIntroductionLabel' => 'Your messages and your account are stored with our web hosting provider, HostPapa, which also sends the site\'s emails; its servers may be located outside Quebec. A copy of each message, with your name and email address, is also sent to our ministry\'s inbox, a Gmail account provided by Google, whose servers are located outside Quebec.',
    'retentionItemsLabel' => [
        'Contact form messages, and their copy in our inbox: kept only as long as we need to reply and follow up, then deleted by an Administrator. You can ask us to delete them sooner (see section 7).',
        'Account: kept as long as it is open, including while it is suspended. You can delete it yourself at any time from your account settings, or an Administrator can delete it.',
        'Sessions: deleted after 2 hours of inactivity. The IP address used to limit messages: one hour.',
        'Media gallery: your name, email address and answer are kept as long as the photo, video or document is in the gallery, as proof of your permission, and are deleted with it. You can withdraw your permission at any time, with the link in our email or by writing to us; it is then no longer shown publicly.',
    ],

    'sharingHeadingLabel' => '5. Outside services and links',
    'sharingIntroductionLabel' => 'We do not sell, rent or share your personal information. The site loads no advertising, tracking or social media scripts, and its fonts and icons are served from our own server. Your information is passed only to the service providers we need: our hosting provider and Google (Gmail), as described in section 4.',
    'sharingItemsLabel' => [
        'External links: some pages link to other services, such as Instagram. Nothing is sent to them until you follow the link; they may then collect information under their own privacy policies.',
    ],

    'securityHeadingLabel' => '6. How we protect your information',
    'securityTextLabel' => 'The site is served over an encrypted connection (HTTPS). Passwords are stored in encrypted (hashed) form and cannot be read by anyone, including us. You can add two-factor authentication or a passkey to your account. Administration pages are open only to Administrators and, for some, Leaders, and every form is protected against forged requests.',

    'rightsHeadingLabel' => '7. Your rights under Law 25',
    'rightsIntroductionLabel' => 'You keep control of your information. Once signed in, you can correct your name and email address, change your password or delete your account from your account settings. You can also ask us to:',
    'rightsItemsLabel' => [
        'give you access to the information we hold about you, and a copy of it in a commonly used electronic format;',
        'correct information that is inaccurate or incomplete;',
        'delete your account or the messages you sent us;',
        'stop using your information, by withdrawing your consent.',
    ],

    'changesHeadingLabel' => '8. Changes to this policy',
    'changesTextLabel' => 'We update this policy whenever the way the site handles personal information changes. The date at the top of the page shows the latest version.',

    'officerHeadingLabel' => '9. Our person in charge of protecting personal information',
    'officerTextLabel' => 'To exercise your rights or to ask a question, write to the person in charge of protecting personal information. We reply to written requests within 30 days. If you are not satisfied with our reply, you may file a complaint with the Commission d\'accès à l\'information du Québec (cai.gouv.qc.ca).',
    'officerTitleLabel' => 'Developer',

];
