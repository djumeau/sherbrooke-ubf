<?php

use App\Enums\MediaPermission;
use App\Mail\MediaPermissionRequest;
use App\Models\MediaItem;
use App\Models\MediaPerson;
use App\Models\User;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/*
 * People tagged in the media gallery, their permission to use the media publicly (Law 25), and the homepage section
 * that depends on it. See docs/features/05-media-library.md.
 */

test('a leader tags a person by name and email address, once per element', function () {
    $this->actingAs(User::factory()->leader()->create());
    $item = MediaItem::factory()->create();

    Livewire::test('media-people', ['itemId' => $item->id])
        ->set('personName', 'Jane Doe')
        ->set('personEmail', ' Jane@Example.com ')
        ->set('personLocale', 'en_CA')
        ->call('addPerson')
        ->assertHasNoErrors()
        ->assertSee('Jane Doe')
        ->set('personName', 'Jane again')
        ->set('personEmail', 'jane@example.com')
        ->call('addPerson')
        ->assertHasErrors(['personEmail' => 'unique']);

    expect($item->people()->sole())
        ->name->toBe('Jane Doe')
        ->email->toBe('jane@example.com')
        ->locale->toBe('en_CA')
        ->permission->toBe(MediaPermission::Pending);
});

test('members cannot open the people dialog', function () {
    $this->actingAs(User::factory()->member()->create());

    Livewire::test('media-people', ['itemId' => MediaItem::factory()->create()->id])->assertForbidden();
});

test('the request is emailed in French then English, with a link in each language that shows the media and records the answer', function () {
    Mail::fake();
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());
    $person = MediaPerson::factory()->create(['email' => 'jane@example.com', 'locale' => 'en_CA']);
    Storage::disk('local')->put($person->item->path, 'picture');

    Livewire::test('media-people', ['itemId' => $person->media_item_id])->call('sendRequest', $person->id);

    $answerUrl = '';
    Mail::assertSent(MediaPermissionRequest::class, function (MediaPermissionRequest $mail) use (&$answerUrl): bool {
        $answerUrl = $mail->answerUrls['en_CA'];
        $mail->assertSeeInOrderInHtml([url('/fr/media-permission/'), url('/en/media-permission/')]);

        return $mail->hasTo('jane@example.com')
            && basename($mail->answerUrls['fr_CA']) === basename($mail->answerUrls['en_CA']);
    });
    expect($answerUrl)->toStartWith(url('/en/media-permission/'))
        ->and($person->fresh()->requested_at)->not->toBeNull();

    auth()->logout();
    $token = basename($answerUrl);
    $this->get($answerUrl)->assertOk()->assertSee($person->item->alt_en)->assertSee('noindex', false);
    $this->get("/media/{$person->media_item_id}/full?permission={$token}")->assertOk();
    // Opening the link, as mail scanners do, answers nothing.
    expect($person->fresh()->permission)->toBe(MediaPermission::Pending);

    $form = Livewire::test('media-permission-form', ['token' => $token])->call('allow');
    expect($person->fresh())->permission->toBe(MediaPermission::Granted)->recorded_by_hand->toBeFalse()->answered_at->not->toBeNull();

    $form->call('refuse');
    expect($person->fresh()->permission)->toBe(MediaPermission::Refused);
});

test('the request email is written in French then English, whatever the person\'s language', function (string $locale) {
    $person = MediaPerson::factory()->create(['name' => 'Jane Doe', 'locale' => $locale]);

    $mail = new MediaPermissionRequest($person, ['fr_CA' => 'https://example.com/fr/answer', 'en_CA' => 'https://example.com/en/answer']);

    $mail->assertHasSubject('Votre permission d’utiliser une photo, une vidéo ou un document – CBU Sherbrooke / Your permission to use a photo, video or document – Sherbrooke UBF');
    $mail->assertSeeInOrderInHtml(['Bonjour, Jane Doe', 'https://example.com/fr/answer', 'Hello, Jane Doe', 'https://example.com/en/answer']);
})->with([
    'French person' => ['fr_CA'],
    'English person' => ['en_CA'],
]);

test('an unknown link, or one replaced by a newer request, gives a 404', function () {
    $person = MediaPerson::factory()->create();
    $oldToken = $person->issueToken();
    $newToken = $person->issueToken();

    $this->get('/en/media-permission/unknown')->assertNotFound();
    $this->get("/en/media-permission/{$oldToken}")->assertNotFound();
    $this->get("/en/media-permission/{$newToken}")->assertOk();
});

test('a permission link shows only its own media', function () {
    Storage::fake('local');
    $token = MediaPerson::factory()->create()->issueToken();
    $otherItem = MediaItem::factory()->create();
    Storage::disk('local')->put($otherItem->path, 'picture');

    $this->get("/media/{$otherItem->id}/full?permission={$token}")->assertNotFound();
});

test('a request whose email fails is not marked as sent', function () {
    Exceptions::fake();
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Connection refused'));
    $this->actingAs(User::factory()->leader()->create());
    $person = MediaPerson::factory()->create();

    Livewire::test('media-people', ['itemId' => $person->media_item_id])->call('sendRequest', $person->id)->assertOk();

    expect($person->fresh()->requested_at)->toBeNull();
    Exceptions::assertReported(RuntimeException::class);
});

test('a leader records an answer by hand, and clears it', function () {
    $this->actingAs(User::factory()->leader()->create());
    $person = MediaPerson::factory()->create();

    $dialog = Livewire::test('media-people', ['itemId' => $person->media_item_id])->call('recordAnswer', $person->id, 'granted');
    expect($person->fresh())->permission->toBe(MediaPermission::Granted)->recorded_by_hand->toBeTrue();

    $dialog->call('recordAnswer', $person->id, 'pending');
    expect($person->fresh())->permission->toBe(MediaPermission::Pending)->recorded_by_hand->toBeFalse()->answered_at->toBeNull();
});

test('media can be chosen for the homepage only when every tagged person allows it', function (array $permissions, bool $allowed) {
    $this->actingAs(User::factory()->leader()->create());
    $item = MediaItem::factory()->create();
    foreach ($permissions as $permission) {
        MediaPerson::factory()->for($item, 'item')->state(['permission' => $permission])->create();
    }

    $component = Livewire::test('pages::gallery.category', ['mediaCategory' => $item->category])->call('toggleFeatured', $item->id);

    $allowed ? $component->assertOk() : $component->assertForbidden();
    expect($item->fresh()->isFeatured())->toBe($allowed);
})->with([
    'no one tagged' => [[], true],
    'everyone allows it' => [['granted', 'granted'], true],
    'one is waiting' => [['granted', 'pending'], false],
    'one refuses' => [['granted', 'refused'], false],
]);

test('the homepage shows featured media with their alternative text and credit in the page language', function (string $segment, string $altColumn, string $heading, string $credit) {
    $photo = MediaItem::factory()->featured()->create(['credit' => 'Jane Doe']);
    $video = MediaItem::factory()->video()->featured()->create();
    $notFeatured = MediaItem::factory()->create();

    $this->get("/{$segment}")
        ->assertOk()
        ->assertSee($heading)
        ->assertSee('alt="'.e($photo->{$altColumn}).'"', false)
        ->assertSee($credit)
        ->assertSee('href="'.$video->video_url.'"', false)
        ->assertDontSee('<iframe', false)
        ->assertDontSee($notFeatured->{$altColumn});
})->with([
    'French' => ['fr', 'alt_fr', 'En images', 'Crédit : Jane Doe'],
    'English' => ['en', 'alt_en', 'In pictures', 'Credit: Jane Doe'],
]);

test('a featured document opens on the homepage in the page language', function (string $segment, string $otherSegment) {
    $document = MediaItem::factory()->document()->featured()->create();

    $this->get("/{$segment}")
        ->assertSee("/media/{$document->id}/document-{$segment}\"", false)
        ->assertDontSee("/media/{$document->id}/document-{$otherSegment}", false);
})->with([
    'French' => ['fr', 'en'],
    'English' => ['en', 'fr'],
]);

test('a person tagged on a document can open it from their permission link', function () {
    Storage::fake('local');
    $document = MediaItem::factory()->document()->create();
    $token = MediaPerson::factory()->for($document, 'item')->create()->issueToken();
    Storage::disk('local')->put($document->document_path_fr, '%PDF-1.4 fr');

    $address = "/media/{$document->id}/document-fr?permission={$token}";
    $this->get("/fr/media-permission/{$token}")->assertOk()->assertSee($address, false);
    $this->get($address)->assertOk();
    $this->get("/media/{$document->id}/document-fr")->assertNotFound();
});

test('featured media leaves the homepage as soon as a person withdraws their permission', function () {
    $item = MediaItem::factory()->featured()->create();
    $token = MediaPerson::factory()->for($item, 'item')->granted()->create()->issueToken();
    $this->get('/en')->assertSee($item->alt_en);

    Livewire::test('media-permission-form', ['token' => $token])->call('refuse');

    $this->get('/en')->assertDontSee($item->alt_en)->assertDontSee('data-featured-media', false);
});

test('the homepage still opens after a deploy, before the gallery\'s migration is run', function () {
    Exceptions::fake();
    Schema::drop('media_people');
    Schema::drop('media_item_media_tag');
    Schema::drop('media_items');

    $this->get('/en')->assertOk()->assertDontSee('data-featured-media', false);
});
