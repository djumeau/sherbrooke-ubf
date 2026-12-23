<?php

use App\Enums\PrivacyCoverage;
use App\Models\User;
use App\Support\SiteFeatures;
use Livewire\Livewire;

/**
 * A feature that handles personal data and went live after the privacy policy's date, and one that doesn't matter
 * to the policy.
 */
function featuresWithOneAfterThePolicy(): void
{
    config([
        'site-features.privacy_policy_updated' => '2026-12-22',
        'site-features.features' => [
            'contact-form' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-21', 'personal_data' => true],
            'seo' => ['area' => 'technical', 'status' => 'live', 'live_since' => '2026-12-23', 'personal_data' => false],
            'events-calendar' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-28', 'personal_data' => true],
        ],
    ]);
}

test('a feature with personal data that went live after the privacy policy is flagged on the page and in the sidebar', function () {
    featuresWithOneAfterThePolicy();
    $this->actingAs(User::factory()->admin()->create());

    $coverage = SiteFeatures::all()->pluck('privacy', 'key');

    expect($coverage['contact-form'])->toBe(PrivacyCoverage::Covered)
        ->and($coverage['seo'])->toBe(PrivacyCoverage::NotNeeded)
        ->and($coverage['events-calendar'])->toBe(PrivacyCoverage::UpdateNeeded);

    $this->get('/en/maintenance')
        ->assertOk()
        ->assertSee('data-test="privacy-update-needed"', false)
        ->assertSee('Privacy policy update needed: 1 feature handles personal data and went live after the policy\'s date (Events and calendar).')
        ->assertDontSee('data-test="privacy-ok"', false);

    $this->get('/en/dashboard')->assertSee('title="Privacy policy update needed"', false);
});

test('updating the policy date, or reviewing the feature, clears the flag', function (array $settings) {
    config([
        'site-features.features' => [
            'events-calendar' => ['area' => 'public', 'status' => 'live', 'live_since' => '2026-12-28', 'personal_data' => true] + $settings['feature'],
        ],
        'site-features.privacy_policy_updated' => $settings['policyDate'],
    ]);
    $this->actingAs(User::factory()->admin()->create());

    expect(SiteFeatures::privacyUpdatesNeededCount())->toBe(0);

    $this->get('/en/maintenance')
        ->assertSee('data-test="privacy-ok"', false)
        ->assertDontSee('data-test="privacy-update-needed"', false);

    $this->get('/en/dashboard')->assertDontSee('title="Privacy policy update needed"', false);
})->with([
    'policy updated' => [['policyDate' => '2026-12-28', 'feature' => []]],
    'feature reviewed' => [['policyDate' => '2026-12-22', 'feature' => ['privacy_reviewed' => '2026-12-29']]],
]);

test('a planned feature is not flagged until it goes live', function () {
    config([
        'site-features.privacy_policy_updated' => '2026-12-22',
        'site-features.features' => [
            'events-calendar' => ['area' => 'public', 'status' => 'planned', 'live_since' => null, 'personal_data' => true],
        ],
    ]);

    expect(SiteFeatures::all()->first()['privacy'])->toBe(PrivacyCoverage::NotLive);
});

test('the privacy policy shows the date from the feature list', function () {
    config(['site-features.privacy_policy_updated' => '2027-01-05']);

    $this->get('/en/privacy')->assertSee('Last updated: January 5, 2027');
});

test('every feature has a name and a description in French and English', function () {
    $missing = collect(config('site-features.features'))
        ->keys()
        ->crossJoin(['name', 'description'], ['fr_CA', 'en_CA'])
        ->map(fn (array $entry): string => "pages/admin/maintenance.featureListLabel.{$entry[0]}.{$entry[1]}|{$entry[2]}")
        ->reject(function (string $entry): bool {
            [$key, $locale] = explode('|', $entry);

            return Lang::hasForLocale($key, $locale);
        })
        ->values()
        ->all();

    expect($missing)->toBe([]);
});

test('admins download the feature list as a Word document in the page language', function () {
    featuresWithOneAfterThePolicy();
    $this->actingAs(User::factory()->admin()->create());
    app()->setLocale('en_CA');

    $component = Livewire::test('pages::admin.maintenance')
        ->call('downloadFeatures')
        ->assertFileDownloaded('sherbrooke-ubf-site-features-'.now()->format('Y-m-d').'.docx');

    $path = tempnam(sys_get_temp_dir(), 'test-docx');
    file_put_contents($path, base64_decode($component->effects['download']['content']));

    $zip = new ZipArchive;
    expect($zip->open($path))->toBeTrue();
    $documentXml = $zip->getFromName('word/document.xml');
    $zip->close();
    unlink($path);

    expect(simplexml_load_string($documentXml))->not->toBeFalse()
        ->and($documentXml)->toContain('Events and calendar')
        ->toContain('Update needed')
        ->toContain('Privacy policy update needed: 1 feature');
});

test('accounts below admin cannot download the feature list', function () {
    $this->actingAs(User::factory()->state(['role' => 'leader'])->create());

    Livewire::test('pages::admin.maintenance')
        ->call('downloadFeatures')
        ->assertForbidden();
});
