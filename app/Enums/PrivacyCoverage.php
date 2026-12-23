<?php

namespace App\Enums;

/**
 * Whether the privacy policy describes a feature of the site (config/site-features.php). Only UpdateNeeded asks
 * for action: the feature handles personal data and went live after the policy's date. See App\Support\SiteFeatures.
 */
enum PrivacyCoverage: string
{
    case Covered = 'covered';
    case UpdateNeeded = 'update_needed';
    case Reviewed = 'reviewed';
    case NotNeeded = 'not_needed';
    case NotLive = 'not_live';

    /**
     * The status in the page language, on the Maintenance page and in its Word download.
     */
    public function label(): string
    {
        return match ($this) {
            self::Covered => __('pages/admin/maintenance.privacyCoveredLabel'),
            self::UpdateNeeded => __('pages/admin/maintenance.privacyUpdateNeededLabel'),
            self::Reviewed => __('pages/admin/maintenance.privacyReviewedLabel'),
            self::NotNeeded => __('pages/admin/maintenance.privacyNotNeededLabel'),
            self::NotLive => __('pages/admin/maintenance.privacyNotLiveLabel'),
        };
    }

    /**
     * The colour of its badge on the Maintenance page.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::UpdateNeeded => 'amber',
            self::Covered, self::Reviewed => 'green',
            self::NotLive => 'sky',
            self::NotNeeded => 'zinc',
        };
    }
}
