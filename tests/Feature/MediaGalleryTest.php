<?php

use App\Enums\MediaType;
use App\Models\MediaCategory;
use App\Models\MediaItem;
use App\Models\MediaPerson;
use App\Models\MediaTag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/*
 * The media gallery (/fr/gallery, /en/gallery): categories, tags and media, who may see and manage them, and the
 * files. Permissions and the homepage are in MediaPermissionTest. See docs/features/05-media-library.md.
 */

/**
 * The category page, with the form for a new element filled in except its file.
 */
function newMediaForm(MediaCategory $category, string $type = 'photo')
{
    return Livewire::test('pages::gallery.category', ['mediaCategory' => $category])
        ->call('edit')
        ->set('type', $type)
        ->set('altEn', 'A river in winter')
        ->set('altFr', 'Une rivière en hiver')
        ->set('credit', 'Jane Doe');
}

function svgFile(string $content): UploadedFile
{
    return UploadedFile::fake()->createWithContent('drawing.svg', $content);
}

function pdfFile(string $language): UploadedFile
{
    return UploadedFile::fake()->createWithContent("flyer-{$language}.pdf", "%PDF-1.4\n% {$language}\n%%EOF");
}

test('visitors who are not signed in are sent to the login page', function () {
    $category = MediaCategory::factory()->create();

    $this->get('/en/gallery')->assertRedirect(route('login', ['locale' => 'en']));
    $this->get("/en/gallery/{$category->id}")->assertRedirect(route('login', ['locale' => 'en']));
});

test('every account can open the gallery, and only leaders and admins see the controls', function (string $role, bool $manages) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());
    $item = MediaItem::factory()->create();

    $gallery = $this->get('/en/gallery')->assertOk()->assertSee('href="'.url('/en/gallery').'"', false);
    $category = $this->get("/en/gallery/{$item->media_category_id}")->assertOk()->assertSee($item->alt_en);

    foreach ([[$gallery, 'add-category'], [$category, 'add-media'], [$category, 'people'], [$category, 'feature'], [$category, 'delete-media']] as [$page, $control]) {
        $manages ? $page->assertSee("data-test=\"{$control}\"", false) : $page->assertDontSee("data-test=\"{$control}\"", false);
    }
})->with([
    'guest' => ['guest', false],
    'member' => ['member', false],
    'leader' => ['leader', true],
    'admin' => ['admin', true],
]);

test('members cannot use the gallery\'s actions, even by calling them directly', function (string $component, string $method, array $arguments) {
    $this->actingAs(User::factory()->member()->create());
    $item = MediaItem::factory()->create();
    $tag = MediaTag::factory()->create();
    $ids = ['item' => $item->id, 'category' => $item->media_category_id, 'tag' => $tag->id];

    Livewire::test($component, $component === 'pages::gallery.category' ? ['mediaCategory' => $item->category] : [])
        ->call($method, ...array_map(fn (string $name): int => $ids[$name], $arguments))
        ->assertForbidden();

    $this->assertModelExists($item);
    $this->assertModelExists($tag);
    expect($item->fresh()->isFeatured())->toBeFalse();
})->with([
    'edit category' => ['pages::gallery.categories', 'editCategory', []],
    'save category' => ['pages::gallery.categories', 'saveCategory', []],
    'delete category' => ['pages::gallery.categories', 'deleteCategory', ['category']],
    'add tag to category' => ['pages::gallery.categories', 'addTag', []],
    'save tag' => ['pages::gallery.categories', 'saveTag', []],
    'delete tag' => ['pages::gallery.categories', 'deleteTag', ['tag']],
    'edit media' => ['pages::gallery.category', 'edit', ['item']],
    'save media' => ['pages::gallery.category', 'save', []],
    'add tag' => ['pages::gallery.category', 'addTag', []],
    'feature' => ['pages::gallery.category', 'toggleFeatured', ['item']],
    'delete media' => ['pages::gallery.category', 'delete', ['item']],
    'people' => ['pages::gallery.category', 'openPeople', ['item']],
]);

test('members see only media every tagged person allows, and leaders see all of it', function () {
    $category = MediaCategory::factory()->create();
    $permitted = MediaItem::factory()->for($category, 'category')->has(MediaPerson::factory()->granted(), 'people')->create();
    $pending = MediaItem::factory()->for($category, 'category')->has(MediaPerson::factory(), 'people')->create();
    $refused = MediaItem::factory()->for($category, 'category')->has(MediaPerson::factory()->refused(), 'people')->create();

    $this->actingAs(User::factory()->member()->create());
    $this->get("/en/gallery/{$category->id}")->assertSee($permitted->alt_en)->assertDontSee($pending->alt_en)->assertDontSee($refused->alt_en);
    $this->get('/en/gallery')->assertSee('1 element')->assertDontSee('3 elements');

    $this->actingAs(User::factory()->leader()->create());
    $this->get("/en/gallery/{$category->id}")->assertSee($permitted->alt_en)->assertSee($pending->alt_en)->assertSee($refused->alt_en);
    $this->get('/en/gallery')->assertSee('3 elements');
});

test('a category needs a title in both languages and is shown in the page language first', function () {
    $this->actingAs(User::factory()->leader()->create());

    Livewire::test('pages::gallery.categories')
        ->call('editCategory')
        ->set('titleEn', 'Worship')
        ->call('saveCategory')
        ->assertHasErrors(['titleFr' => 'required'])
        ->set('titleFr', 'Culte')
        ->call('saveCategory')
        ->assertHasNoErrors()
        ->assertSet('editingCategory', false);

    $category = MediaCategory::sole();
    $this->get('/fr/gallery')->assertSeeInOrder(['Culte', 'Worship']);
    $this->get('/en/gallery')->assertSeeInOrder(['Worship', 'Culte']);
    $this->get("/fr/gallery/{$category->id}")->assertSee('Culte - CBU Sherbrooke');
});

test('tags are added and chosen in the category form, and shown on the category in the page language', function () {
    $this->actingAs(User::factory()->leader()->create());
    $existing = MediaTag::factory()->create();

    Livewire::test('pages::gallery.categories')
        ->assertDontSeeHtml('data-test="add-tag"')
        ->call('editCategory')
        ->assertSeeHtml('data-test="add-tag"')
        ->set('titleEn', 'Worship')
        ->set('titleFr', 'Culte')
        ->set('tagIds', [(string) $existing->id])
        ->set('nameEn', 'Prayer')
        ->call('addTag')
        ->assertHasErrors(['nameFr' => 'required'])
        ->set('nameFr', 'Prière')
        ->call('addTag')
        ->call('saveCategory')
        ->assertHasNoErrors();

    $category = MediaCategory::sole();
    expect($category->tags->pluck('name_en')->all())->toEqualCanonicalizing([$existing->name_en, 'Prayer']);
    $this->actingAs(User::factory()->member()->create());
    $this->get('/fr/gallery')->assertSee('Prière')->assertDontSee('Prayer')->assertSee($existing->name_fr);

    $this->actingAs(User::factory()->leader()->create());
    Livewire::test('pages::gallery.categories')->call('editCategory', $category->id)->set('tagIds', [])->call('saveCategory');
    expect($category->tags()->count())->toBe(0)->and(MediaTag::count())->toBe(2);
});

test('adding a tag that already exists ticks it instead of making a second one', function () {
    $this->actingAs(User::factory()->leader()->create());
    $tag = MediaTag::factory()->create(['name_en' => 'UBF', 'name_fr' => 'CBU']);

    Livewire::test('pages::gallery.categories')
        ->call('editCategory')
        ->set('nameEn', 'UBF')
        ->set('nameFr', 'CBU')
        ->call('addTag')
        ->assertSet('tagIds', [(string) $tag->id]);

    expect(MediaTag::count())->toBe(1);
});

test('a leader renames and deletes a tag', function () {
    $this->actingAs(User::factory()->leader()->create());
    $tag = MediaTag::factory()->create();

    $component = Livewire::test('pages::gallery.categories')->call('editTag', $tag->id)->set('nameFr', 'Prière')->call('saveTag')->assertHasNoErrors();
    expect($tag->fresh()->name_fr)->toBe('Prière');

    $component->call('deleteTag', $tag->id);
    $this->assertModelMissing($tag);
});

test('a leader renames a category, and deletes it only once it is empty', function () {
    $this->actingAs(User::factory()->leader()->create());
    $item = MediaItem::factory()->create();
    $category = $item->category;

    $component = Livewire::test('pages::gallery.categories')
        ->call('editCategory', $category->id)
        ->assertSet('titleFr', $category->title_fr)
        ->set('titleFr', 'Baptêmes')
        ->call('saveCategory')
        ->call('deleteCategory', $category->id);

    expect($category->fresh())->not->toBeNull()->title_fr->toBe('Baptêmes');

    $item->delete();
    $component->call('deleteCategory', $category->id);
    $this->assertModelMissing($category);
});

test('a photo is saved as upright WebP pictures without the camera\'s data', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());
    $category = MediaCategory::factory()->create();
    $tag = MediaTag::factory()->create();

    // A 2000 x 1000 JPEG whose EXIF data says it was taken with the phone turned (orientation 6).
    $jpeg = UploadedFile::fake()->image('photo.jpg', 2000, 1000)->getContent();
    $tiff = "MM\0*\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
    $exif = "\xFF\xE1".pack('n', strlen($tiff) + 8)."Exif\0\0".$tiff;
    $photo = UploadedFile::fake()->createWithContent('photo.jpg', substr($jpeg, 0, 2).$exif.substr($jpeg, 2));

    newMediaForm($category)->set('upload', $photo)->set('tagIds', [(string) $tag->id])->call('save')->assertHasNoErrors();

    $item = MediaItem::sole();
    expect($item)
        ->type->toBe(MediaType::Photo)
        ->alt_en->toBe('A river in winter')
        ->alt_fr->toBe('Une rivière en hiver')
        ->credit->toBe('Jane Doe')
        ->width->toBe(800)
        ->height->toBe(1600)
        ->and($item->tags->modelKeys())->toBe([$tag->id]);

    $full = Storage::disk('local')->get($item->path);
    $thumbnailSize = getimagesizefromstring(Storage::disk('local')->get($item->thumbnail_path));
    expect(getimagesizefromstring($full)['mime'])->toBe('image/webp')
        ->and($full)->not->toContain('Exif')
        ->and([$thumbnailSize[0], $thumbnailSize[1]])->toBe([320, 640])
        ->and($item->thumbnailWidth())->toBe(320);
});

test('an illustration is saved as SVG', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 10 10"><circle id="dot" r="5"/><use xlink:href="#dot"/></svg>';

    newMediaForm(MediaCategory::factory()->create(), 'illustration')->set('upload', svgFile($svg))->call('save')->assertHasNoErrors();

    $item = MediaItem::sole();
    expect($item->type)->toBe(MediaType::Illustration)
        ->and(Storage::disk('local')->get($item->path))->toBe($svg);
});

test('an SVG file that could run a script or load another site is refused', function (string $content) {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());

    newMediaForm(MediaCategory::factory()->create(), 'illustration')->set('upload', svgFile($content))->call('save')->assertHasErrors('upload');

    expect(MediaItem::count())->toBe(0);
})->with([
    'script' => ['<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'],
    'prefixed script' => ['<s:svg xmlns:s="http://www.w3.org/2000/svg"><s:script>alert(1)</s:script></s:svg>'],
    'event handler' => ['<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'],
    'javascript link' => ['<svg xmlns="http://www.w3.org/2000/svg"><a href="javascript:alert(1)"><text>x</text></a></svg>'],
    'outside picture' => ['<svg xmlns="http://www.w3.org/2000/svg"><image href="https://example.com/x.png"/></svg>'],
    'embedded page' => ['<svg xmlns="http://www.w3.org/2000/svg"><foreignObject><p>x</p></foreignObject></svg>'],
    'entity' => ['<!DOCTYPE svg [<!ENTITY x "y">]><svg xmlns="http://www.w3.org/2000/svg"><text>&x;</text></svg>'],
    'not a drawing' => ['<html><body>x</body></html>'],
    'not XML' => ['hello'],
]);

test('a photo must be a readable picture of an accepted type and size', function (Closure $file) {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());

    newMediaForm(MediaCategory::factory()->create())->set('upload', $file())->call('save')->assertHasErrors('upload');

    expect(MediaItem::count())->toBe(0);
})->with([
    'missing' => [fn () => null],
    'PDF' => [fn () => UploadedFile::fake()->create('photo.pdf', 10, 'application/pdf')],
    'SVG' => [fn () => svgFile('<svg xmlns="http://www.w3.org/2000/svg"/>')],
    'over 7 MB' => [fn () => UploadedFile::fake()->image('photo.jpg')->size(7169)],
    'cut short' => [fn () => UploadedFile::fake()->createWithContent('photo.png', substr(UploadedFile::fake()->image('photo.png', 50, 50)->getContent(), 0, 40))],
]);

test('a video is a link to YouTube or Vimeo with a thumbnail', function (string $url, bool $accepted) {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());

    $component = newMediaForm(MediaCategory::factory()->create(), 'video')
        ->set('videoUrl', $url)
        ->set('upload', UploadedFile::fake()->image('thumbnail.jpg', 640, 360))
        ->call('save');

    $accepted ? $component->assertHasNoErrors() : $component->assertHasErrors('videoUrl');
    expect(MediaItem::pluck('video_url')->all())->toBe($accepted ? [$url] : []);
})->with([
    'YouTube' => ['https://www.youtube.com/watch?v=abc123', true],
    'YouTube short link' => ['https://youtu.be/abc123', true],
    'Vimeo' => ['https://vimeo.com/123456', true],
    'another site' => ['https://example.com/watch?v=abc123', false],
    'a lookalike' => ['https://youtube.com.example.com/watch', false],
    'a script' => ['javascript:alert("https://youtu.be/x")', false],
]);

test('a document is saved with a PDF in each language, and opens in the page language', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());

    newMediaForm(MediaCategory::factory()->create(), 'document')
        ->set('upload', UploadedFile::fake()->image('thumbnail.jpg', 640, 360))
        ->set('documentEn', pdfFile('en'))
        ->set('documentFr', pdfFile('fr'))
        ->call('save')
        ->assertHasNoErrors();

    $item = MediaItem::sole();
    expect($item->type)->toBe(MediaType::Document);

    foreach (['en' => 'a-river-in-winter.pdf', 'fr' => 'une-riviere-en-hiver.pdf'] as $segment => $name) {
        $this->get("/{$segment}/gallery/{$item->media_category_id}")->assertSee("/media/{$item->id}/document-{$segment}\"", false);

        $response = $this->get("/media/{$item->id}/document-{$segment}")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        expect($response->streamedContent())->toContain("% {$segment}")
            ->and($response->headers->get('Content-Disposition'))->toStartWith('inline')->toContain($name);
    }

    $paths = [$item->path, $item->thumbnail_path, $item->document_path_en, $item->document_path_fr];
    $item->delete();
    Storage::disk('local')->assertMissing($paths);
});

test('a document needs a real PDF in both languages', function (?Closure $french) {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());

    newMediaForm(MediaCategory::factory()->create(), 'document')
        ->set('upload', UploadedFile::fake()->image('thumbnail.jpg'))
        ->set('documentEn', pdfFile('en'))
        ->set('documentFr', $french ? $french() : null)
        ->call('save')
        ->assertHasErrors('documentFr')
        ->assertHasNoErrors('documentEn');

    expect(MediaItem::count())->toBe(0);
})->with([
    'missing' => [null],
    'another type' => [fn () => UploadedFile::fake()->image('flyer.jpg')],
    'over 7 MB' => [fn () => pdfFile('fr')->size(7169)],
]);

test('alternative text in both languages and a credit are required', function () {
    $this->actingAs(User::factory()->leader()->create());

    Livewire::test('pages::gallery.category', ['mediaCategory' => MediaCategory::factory()->create()])
        ->call('edit')
        ->call('save')
        ->assertHasErrors(['altEn' => 'required', 'altFr' => 'required', 'credit' => 'required', 'upload' => 'required']);
});

test('editing changes the text, tags and category, and never the file', function () {
    $this->actingAs(User::factory()->leader()->create());
    $item = MediaItem::factory()->has(MediaTag::factory(), 'tags')->create();
    $otherCategory = MediaCategory::factory()->create();

    Livewire::test('pages::gallery.category', ['mediaCategory' => $item->category])
        ->call('edit', $item->id)
        ->assertSet('altEn', $item->alt_en)
        ->set('altEn', 'A bridge')
        ->set('categoryId', (string) $otherCategory->id)
        ->set('tagIds', [])
        ->set('nameEn', 'UBF')
        ->set('nameFr', 'CBU')
        ->call('addTag')
        ->set('upload', UploadedFile::fake()->image('other.jpg'))
        ->call('save')
        ->assertHasNoErrors();

    $edited = $item->fresh();
    expect($edited)->alt_en->toBe('A bridge')->media_category_id->toBe($otherCategory->id)->path->toBe($item->path)
        ->and($edited->tags->sole())->name_en->toBe('UBF')->name_fr->toBe('CBU');
});

test('media can be filtered by type and by tag, named in the page language', function () {
    $this->actingAs(User::factory()->member()->create());
    $category = MediaCategory::factory()->create();
    $tag = MediaTag::factory()->create(['name_en' => 'UBF', 'name_fr' => 'CBU']);
    $photo = MediaItem::factory()->for($category, 'category')->hasAttached($tag, [], 'tags')->create();
    $video = MediaItem::factory()->for($category, 'category')->video()->create();
    app()->setLocale('fr_CA');

    Livewire::test('pages::gallery.category', ['mediaCategory' => $category])
        ->assertSee('CBU')
        ->assertDontSee('UBF')
        ->set('typeFilter', 'video')
        ->assertSee($video->alt_fr)
        ->assertDontSee($photo->alt_fr)
        ->set('typeFilter', '')
        ->set('tagFilter', (string) $tag->id)
        ->assertSee($photo->alt_fr)
        ->assertDontSee($video->alt_fr);
});

test('deleting an element deletes its files and its people', function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->leader()->create());
    $person = MediaPerson::factory()->create();
    $item = $person->item;
    Storage::disk('local')->put($item->path, 'full');
    Storage::disk('local')->put($item->thumbnail_path, 'thumbnail');

    Livewire::test('pages::gallery.category', ['mediaCategory' => $item->category])->call('delete', $item->id);

    $this->assertModelMissing($item);
    $this->assertModelMissing($person);
    Storage::disk('local')->assertMissing([$item->path, $item->thumbnail_path]);
});

test('an element of another category cannot be reached from a category page', function () {
    $this->actingAs(User::factory()->leader()->create());
    $item = MediaItem::factory()->create();

    Livewire::test('pages::gallery.category', ['mediaCategory' => MediaCategory::factory()->create()])
        ->call('delete', $item->id)
        ->assertNotFound();

    $this->assertModelExists($item);
});

test('a picture is sent only to those who may see it', function (string $permission, bool $featured, ?string $role, bool $seen) {
    Storage::fake('local');
    $item = MediaItem::factory()->state(['featured_at' => $featured ? now() : null])->create();
    MediaPerson::factory()->for($item, 'item')->state(['permission' => $permission])->create();
    Storage::disk('local')->put($item->path, 'picture');

    if ($role !== null) {
        $this->actingAs(User::factory()->state(['role' => $role])->create());
    }

    $response = $this->get("/media/{$item->id}/full");

    $seen ? $response->assertOk()->assertHeader('Content-Type', 'image/webp') : $response->assertNotFound();
})->with([
    'visitor, on the homepage' => ['granted', true, null, true],
    'visitor, not on the homepage' => ['granted', false, null, false],
    'visitor, permission withdrawn' => ['refused', true, null, false],
    'member, allowed' => ['granted', false, 'member', true],
    'member, waiting' => ['pending', false, 'member', false],
    'leader, waiting' => ['pending', false, 'leader', true],
]);

test('an SVG file is sent with headers that keep it from running anything', function () {
    Storage::fake('local');
    $item = MediaItem::factory()->illustration()->featured()->create();
    Storage::disk('local')->put($item->path, '<svg xmlns="http://www.w3.org/2000/svg"/>');

    $response = $this->get("/media/{$item->id}/thumbnail");

    $response->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    expect($response->headers->get('Content-Type'))->toStartWith('image/svg+xml')
        ->and($response->headers->get('Content-Security-Policy'))->toContain("default-src 'none'")->toContain('sandbox');
});
