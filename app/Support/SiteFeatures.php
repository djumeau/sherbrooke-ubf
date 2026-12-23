<?php

namespace App\Support;

use App\Enums\PrivacyCoverage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

/**
 * The site's features (config/site-features.php) and whether the privacy policy has caught up with them: a live
 * feature that handles personal data and went live after the policy's date needs the policy updated, unless it was
 * reviewed since. Shown on the Maintenance page and in its Word download.
 *
 * @phpstan-type Feature array{key: string, name: string, description: string, area: string, status: string, liveSince: ?Carbon, handlesPersonalData: bool, privacy: PrivacyCoverage}
 */
class SiteFeatures
{
    /**
     * Date of the current privacy policy, also shown at the top of the policy page.
     */
    public static function privacyPolicyUpdated(): Carbon
    {
        return Carbon::parse(Config::string('site-features.privacy_policy_updated'))->startOfDay();
    }

    /**
     * Every feature, oldest first (planned ones last), with its text in the page language and its privacy coverage.
     *
     * @return Collection<int, Feature>
     */
    public static function all(): Collection
    {
        $policyDate = self::privacyPolicyUpdated();

        $features = [];

        foreach (Config::array('site-features.features') as $key => $settings) {
            $settings = is_array($settings) ? $settings : [];
            $status = self::stringSetting($settings, 'status') ?? 'live';
            $liveSince = self::dateSetting($settings, 'live_since');
            $reviewedOn = self::dateSetting($settings, 'privacy_reviewed');
            $handlesPersonalData = ($settings['personal_data'] ?? false) === true;

            $features[] = [
                'key' => (string) $key,
                'name' => self::text("pages/admin/maintenance.featureListLabel.{$key}.name"),
                'description' => self::text("pages/admin/maintenance.featureListLabel.{$key}.description"),
                'area' => self::stringSetting($settings, 'area') ?? 'public',
                'status' => $status,
                'liveSince' => $liveSince,
                'handlesPersonalData' => $handlesPersonalData,
                'privacy' => match (true) {
                    ! $handlesPersonalData => PrivacyCoverage::NotNeeded,
                    $status !== 'live' || $liveSince === null => PrivacyCoverage::NotLive,
                    $liveSince->lte($policyDate) => PrivacyCoverage::Covered,
                    $reviewedOn !== null && $reviewedOn->gte($liveSince) => PrivacyCoverage::Reviewed,
                    default => PrivacyCoverage::UpdateNeeded,
                },
            ];
        }

        return collect($features)
            ->sortBy(fn (array $feature): string => $feature['liveSince']?->format('Y-m-d') ?? '9999-12-31')
            ->values();
    }

    /**
     * How many live features the privacy policy doesn't describe yet: the badge on the sidebar's Maintenance link.
     */
    public static function privacyUpdatesNeededCount(): int
    {
        return self::all()
            ->filter(fn (array $feature): bool => $feature['privacy'] === PrivacyCoverage::UpdateNeeded)
            ->count();
    }

    /**
     * @param  array<mixed>  $settings
     */
    private static function stringSetting(array $settings, string $name): ?string
    {
        return is_string($settings[$name] ?? null) ? $settings[$name] : null;
    }

    /**
     * @param  array<mixed>  $settings
     */
    private static function dateSetting(array $settings, string $name): ?Carbon
    {
        $date = self::stringSetting($settings, $name);

        return $date === null ? null : Carbon::parse($date)->startOfDay();
    }

    /**
     * A translation in the page language; its key when the text is missing (a test checks that none is).
     */
    private static function text(string $key): string
    {
        $text = __($key);

        return is_string($text) ? $text : $key;
    }
}
