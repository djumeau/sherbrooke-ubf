<?php

use App\Enums\MediaType;
use App\Models\MediaCategory;
use App\Models\MediaItem;
use App\Models\MediaTag;
use App\Rules\SafeSvg;
use App\Support\MediaFiles;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/*
 * The media of one gallery category. Leaders and Admins (manage-media) see everything, add, edit and delete media, tag
 * people and choose what the homepage shows; other accounts browse the media every tagged person allows.
 * See docs/features/05-media-library.md.
 */
new class extends Component {
    use WithFileUploads;
    use WithPagination;

    public MediaCategory $mediaCategory;

    /**
     * Filters: a media type, and a tag's id; empty shows all.
     */
    public string $typeFilter = '';

    public string $tagFilter = '';

    public bool $editing = false;

    /**
     * The element open in the dialog; null while adding a new one.
     */
    public ?int $itemId = null;

    public string $type = 'photo';

    /**
     * The photo, the SVG file, or the video's thumbnail picture.
     *
     * @var TemporaryUploadedFile|null
     */
    public $upload = null;

    public string $videoUrl = '';

    public string $altEn = '';

    public string $altFr = '';

    public string $credit = '';

    /**
     * The element's category, changed to move it to another.
     */
    public string $categoryId = '';

    /**
     * @var array<int, string>
     */
    public array $tagIds = [];

    public string $nameEn = '';

    public string $nameFr = '';

    /**
     * The element whose people are open in the dialog, if any.
     */
    public ?int $peopleItemId = null;

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedTagFilter(): void
    {
        $this->resetPage();
    }

    /**
     * A file chosen for one type may not suit another.
     */
    public function updatedType(): void
    {
        $this->reset('upload');
        $this->resetValidation('upload');
    }

    public function edit(?int $itemId = null): void
    {
        Gate::authorize('manage-media');

        $this->close();
        $this->categoryId = (string) $this->mediaCategory->id;

        if ($itemId !== null) {
            $item = $this->item($itemId);

            $this->itemId = $item->id;
            $this->type = $item->type->value;
            $this->altEn = $item->alt_en;
            $this->altFr = $item->alt_fr;
            $this->credit = $item->credit;
            $this->tagIds = $item->tags->map(fn (MediaTag $tag): string => (string) $tag->id)->all();
        }

        $this->editing = true;
    }

    public function close(): void
    {
        $this->reset('editing', 'itemId', 'type', 'upload', 'videoUrl', 'altEn', 'altFr', 'credit', 'categoryId', 'tagIds', 'nameEn', 'nameFr');
        $this->resetValidation();
    }

    /**
     * Creates a tag from the form and ticks it.
     */
    public function addTag(): void
    {
        Gate::authorize('manage-media');

        $validated = $this->validate([
            'nameEn' => ['required', 'string', 'max:100'],
            'nameFr' => ['required', 'string', 'max:100'],
        ]);

        $tag = MediaTag::create(['name_en' => trim($validated['nameEn']), 'name_fr' => trim($validated['nameFr'])]);

        $this->tagIds[] = (string) $tag->id;
        $this->reset('nameEn', 'nameFr');
    }

    public function save(): void
    {
        Gate::authorize('manage-media');

        $isNew = $this->itemId === null;
        $item = $isNew ? new MediaItem : $this->item($this->itemId);

        $validated = $this->validate([
            'altEn' => ['required', 'string', 'max:500'],
            'altFr' => ['required', 'string', 'max:500'],
            'credit' => ['required', 'string', 'max:255'],
            'categoryId' => ['required', Rule::exists(MediaCategory::class, 'id')],
            'tagIds' => ['array'],
            'tagIds.*' => [Rule::exists(MediaTag::class, 'id')],
            ...($isNew ? $this->fileRules() : []),
        ], ['videoUrl.regex' => __('pages/gallery/category.videoUrlInvalidLabel')]);

        if ($isNew) {
            $type = MediaType::from($validated['type']);
            $files = $type === MediaType::Illustration ? MediaFiles::storeIllustration($this->upload) : MediaFiles::storePicture($this->upload);

            if ($files === null) {
                $this->addError('upload', __('pages/gallery/category.unreadablePictureLabel'));

                return;
            }

            $item->fill([...$files, 'type' => $type, 'video_url' => $type === MediaType::Video ? $validated['videoUrl'] : null]);
        }

        $item->fill(['alt_en' => trim($validated['altEn']), 'alt_fr' => trim($validated['altFr']), 'credit' => trim($validated['credit'])]);
        $item->category()->associate((int) $validated['categoryId']);
        $item->save();
        $item->tags()->sync($validated['tagIds'] ?? []);

        $this->close();
        Flux::toast(variant: 'success', text: __('pages/gallery/category.savedToastLabel'));
    }

    /**
     * Rules for a new element's file; once saved, the file doesn't change.
     *
     * @return array<string, list<mixed>>
     */
    private function fileRules(): array
    {
        return [
            'type' => ['required', Rule::enum(MediaType::class)],
            'upload' => $this->type === MediaType::Illustration->value
                ? ['bail', 'required', 'file', 'extensions:svg', 'max:7168', new SafeSvg]
                : ['bail', 'required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:7168'],
            'videoUrl' => $this->type === MediaType::Video->value
                ? ['bail', 'required', 'string', 'max:500', 'regex:#^https://((www\.|m\.)?youtube\.com|youtu\.be|(www\.|player\.)?vimeo\.com)/\S+$#i']
                : ['exclude'],
        ];
    }

    /**
     * Shows the element on the homepage, or takes it off. It can't be chosen while a tagged person hasn't allowed it.
     */
    public function toggleFeatured(int $itemId): void
    {
        Gate::authorize('manage-media');

        $item = $this->item($itemId);

        abort_if(! $item->isFeatured() && ! $item->isPermitted(), 403);

        $item->forceFill(['featured_at' => $item->isFeatured() ? null : now()])->save();
    }

    public function delete(int $itemId): void
    {
        Gate::authorize('manage-media');

        $this->item($itemId)->delete();

        Flux::toast(variant: 'success', text: __('pages/gallery/category.deletedToastLabel'));
    }

    public function openPeople(int $itemId): void
    {
        Gate::authorize('manage-media');

        $this->peopleItemId = $this->item($itemId)->id;
    }

    /**
     * The people dialog tells the page when it is closed, so the page shows their new answers.
     */
    #[On('media-people-closed')]
    public function closePeople(): void
    {
        $this->peopleItemId = null;
    }

    private function item(int $itemId): MediaItem
    {
        return $this->mediaCategory->items()->findOrFail($itemId);
    }

    /**
     * @return array{items: LengthAwarePaginator<int, MediaItem>, tags: Collection<int, MediaTag>, categories: Collection<int, MediaCategory>, canManage: bool}
     */
    public function with(): array
    {
        $language = app()->getLocale() === 'fr_CA' ? 'fr' : 'en';

        return [
            'items' => $this->mediaCategory->items()
                ->visibleTo(auth()->user())
                ->with(['tags', 'people'])
                ->when(MediaType::tryFrom($this->typeFilter), fn ($items, MediaType $type) => $items->where('type', $type))
                ->when(ctype_digit($this->tagFilter), fn ($items) => $items->whereHas('tags', fn ($tags) => $tags->whereKey((int) $this->tagFilter)))
                ->latest('id')
                ->paginate(24),
            'tags' => MediaTag::query()->orderBy("name_{$language}")->orderBy('id')->get(),
            'categories' => $this->editing ? MediaCategory::query()->orderBy("title_{$language}")->get() : new Collection,
            'canManage' => Gate::allows('manage-media'),
        ];
    }

    public function rendering(\Illuminate\View\View $view): void
    {
        $view->title($this->mediaCategory->textInPageLanguage('title'));
    }
}; ?>

<section class="flex w-full flex-col gap-8" data-test="gallery-category-page">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <flux:link :href="route('gallery')" wire:navigate class="text-sm">← {{ __('pages/gallery/category.backLabel') }}</flux:link>
            <flux:heading size="xl" level="1" class="mt-2">{{ $mediaCategory->textInPageLanguage('title') }}</flux:heading>
        </div>
        @if ($canManage)
            <flux:button variant="primary" icon="plus" wire:click="edit" data-test="add-media">{{ __('pages/gallery/category.addMediaLabel') }}</flux:button>
        @endif
    </div>

    <div class="flex flex-wrap gap-4">
        <flux:select wire:model.live="typeFilter" :aria-label="__('pages/gallery/category.typeLabel')" class="max-w-52">
            <flux:select.option value="">{{ __('pages/gallery/category.allTypesLabel') }}</flux:select.option>
            @foreach (MediaType::cases() as $mediaType)
                <flux:select.option :value="$mediaType->value" wire:key="filter-type-{{ $mediaType->value }}">{{ $mediaType->label() }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="tagFilter" :aria-label="__('tagsLabel')" class="max-w-52">
            <flux:select.option value="">{{ __('pages/gallery/category.allTagsLabel') }}</flux:select.option>
            @foreach ($tags as $tag)
                <flux:select.option :value="$tag->id" wire:key="filter-tag-{{ $tag->id }}">{{ $tag->textInPageLanguage('name') }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    @if ($items->isEmpty())
        <flux:text data-test="no-media">{{ __('pages/gallery/category.noMediaLabel') }}</flux:text>
    @else
        <ul class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($items as $item)
                @php($alt = $item->textInPageLanguage('alt'))
                <li wire:key="item-{{ $item->id }}" class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface dark:border-zinc-700 dark:bg-zinc-900" data-test="media-item">
                    <a
                        href="{{ $item->video_url ?? $item->fileUrl() }}"
                        target="_blank"
                        rel="noopener"
                        aria-label="{{ $item->video_url ? __('mediaWatchVideoLabel', ['provider' => $item->videoProvider()]).' – '.$alt : __('pages/gallery/category.openFileLabel', ['alt' => $alt]) }}"
                        class="relative block aspect-video bg-paper focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-accent dark:bg-zinc-800"
                    >
                        <img src="{{ $item->thumbnailUrl() }}" alt="{{ $alt }}" loading="lazy" class="absolute inset-0 size-full object-contain p-1">
                    </a>

                    <div class="flex grow flex-col gap-3 p-4">
                        <div class="flex flex-wrap gap-2">
                            <flux:badge size="sm" :icon="$item->type->icon()">{{ $item->type->label() }}</flux:badge>
                            @if ($canManage && ! $item->isPermitted())
                                <flux:badge size="sm" color="amber" icon="exclamation-triangle" data-test="permission-missing">{{ __('pages/gallery/category.waitingPermissionLabel') }}</flux:badge>
                            @elseif ($item->isFeatured())
                                <flux:badge size="sm" color="green" icon="home" data-test="on-homepage">{{ __('pages/gallery/category.featuredLabel') }}</flux:badge>
                            @endif
                            @foreach ($item->tags as $tag)
                                <flux:badge size="sm" icon="tag" wire:key="item-{{ $item->id }}-tag-{{ $tag->id }}">{{ $tag->textInPageLanguage('name') }}</flux:badge>
                            @endforeach
                        </div>

                        @if ($canManage)
                            <dl class="grid gap-2 text-sm">
                                <div><dt class="font-semibold">{{ __('pages/gallery/category.altFrLabel') }}</dt><dd lang="fr">{{ $item->alt_fr }}</dd></div>
                                <div><dt class="font-semibold">{{ __('pages/gallery/category.altEnLabel') }}</dt><dd lang="en">{{ $item->alt_en }}</dd></div>
                            </dl>
                        @endif

                        <flux:text>{{ __('mediaCreditLabel', ['name' => $item->credit]) }}</flux:text>

                        @if ($canManage)
                            <div class="mt-auto flex flex-wrap gap-2 pt-2">
                                @if ($item->isFeatured())
                                    <flux:button size="sm" icon="home" wire:click="toggleFeatured({{ $item->id }})" data-test="unfeature">{{ __('pages/gallery/category.unfeatureLabel') }}</flux:button>
                                @elseif (! $item->isPermitted())
                                    <flux:button size="sm" icon="home" disabled aria-describedby="feature-note-{{ $item->id }}" data-test="feature">{{ __('pages/gallery/category.featureLabel') }}</flux:button>
                                @elseif ($item->people->isEmpty() && $item->type !== MediaType::Illustration)
                                    <flux:button size="sm" icon="home" wire:click="toggleFeatured({{ $item->id }})" wire:confirm="{{ __('pages/gallery/category.confirmFeatureLabel') }}" data-test="feature">{{ __('pages/gallery/category.featureLabel') }}</flux:button>
                                @else
                                    <flux:button size="sm" icon="home" wire:click="toggleFeatured({{ $item->id }})" data-test="feature">{{ __('pages/gallery/category.featureLabel') }}</flux:button>
                                @endif
                                <flux:button size="sm" icon="user-plus" wire:click="openPeople({{ $item->id }})" :aria-label="__('pages/gallery/category.peopleOfLabel', ['count' => $item->people->count(), 'alt' => $alt])" data-test="people">{{ __('pages/gallery/category.peopleLabel') }} ({{ $item->people->count() }})</flux:button>
                                <flux:button size="sm" icon="pencil-square" wire:click="edit({{ $item->id }})" data-test="edit-media">{{ __('editLabel') }}</flux:button>
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $item->id }})" wire:confirm="{{ __('pages/gallery/category.confirmDeleteLabel') }}" data-test="delete-media">{{ __('deleteLabel') }}</flux:button>
                            </div>
                            @unless ($item->isPermitted())
                                <flux:text size="sm" id="feature-note-{{ $item->id }}">{{ __('pages/gallery/category.featureWaitingLabel') }}</flux:text>
                            @endunless
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <flux:pagination :paginator="$items" />
    @endif

    @if ($canManage)
        <x-gallery-modal open="$wire.editing" close="close" labelledby="media-modal-heading">
            @if ($editing)
                <form wire:submit="save" class="flex flex-col gap-6" data-test="media-form">
                    <flux:heading size="lg" level="2" id="media-modal-heading">{{ $itemId === null ? __('pages/gallery/category.addMediaLabel') : __('pages/gallery/category.editMediaLabel') }}</flux:heading>

                    @if ($itemId === null)
                        <flux:select wire:model.live="type" :label="__('pages/gallery/category.typeLabel')">
                            @foreach (MediaType::cases() as $mediaType)
                                <flux:select.option :value="$mediaType->value" wire:key="type-{{ $mediaType->value }}">{{ $mediaType->label() }}</flux:select.option>
                            @endforeach
                        </flux:select>

                        @if ($type === MediaType::Video->value)
                            <flux:input wire:model="videoUrl" type="url" :label="__('pages/gallery/category.videoUrlLabel')" placeholder="https://www.youtube.com/watch?v=…" required />
                        @endif

                        {{-- The browser's own file field: it is in the visitor's language and works with a keyboard. --}}
                        <div class="flex flex-col gap-2" wire:key="upload-{{ $type }}">
                            <label for="media-upload" class="text-sm font-medium">
                                {{ match ($type) {
                                    'illustration' => __('pages/gallery/category.illustrationFileLabel'),
                                    'video' => __('pages/gallery/category.videoThumbnailLabel'),
                                    default => __('pages/gallery/category.photoFileLabel'),
                                } }}
                            </label>
                            <input
                                id="media-upload"
                                type="file"
                                wire:model="upload"
                                accept="{{ $type === 'illustration' ? '.svg,image/svg+xml' : 'image/jpeg,image/png,image/webp' }}"
                                aria-describedby="media-upload-status"
                                class="rounded-lg border border-line-strong p-2 text-sm file:me-3 file:rounded-md file:border-0 file:bg-accent file:px-3 file:py-1.5 file:text-accent-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-500"
                            >
                            <div id="media-upload-status" role="status">
                                <flux:text size="sm" wire:loading wire:target="upload">{{ __('pages/gallery/category.uploadingLabel') }}</flux:text>
                                <flux:error name="upload" />
                            </div>
                        </div>
                    @else
                        <flux:text>{{ __('pages/gallery/category.fileFixedLabel') }}</flux:text>
                    @endif

                    <flux:text>{{ __('pages/gallery/category.altDescriptionLabel') }}</flux:text>
                    <flux:textarea wire:model="altFr" :label="__('pages/gallery/category.altFrLabel')" lang="fr" rows="2" required />
                    <flux:textarea wire:model="altEn" :label="__('pages/gallery/category.altEnLabel')" lang="en" rows="2" required />
                    <flux:input wire:model="credit" :label="__('pages/gallery/category.creditLabel')" :description="__('pages/gallery/category.creditDescriptionLabel')" required />

                    <flux:select wire:model="categoryId" :label="__('categoryLabel')">
                        @foreach ($categories as $category)
                            <flux:select.option :value="$category->id" wire:key="category-{{ $category->id }}">{{ $category->textInPageLanguage('title') }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <fieldset class="flex flex-col gap-3">
                        <legend class="mb-2 text-sm font-medium">{{ __('tagsLabel') }}</legend>
                        <div class="flex flex-wrap gap-4">
                            @foreach ($tags as $tag)
                                <flux:checkbox wire:model="tagIds" :value="(string) $tag->id" :label="$tag->textInPageLanguage('name')" wire:key="tag-{{ $tag->id }}" />
                            @endforeach
                        </div>
                        <details class="text-sm" @if ($errors->hasAny('nameFr', 'nameEn')) open @endif>
                            <summary class="cursor-pointer font-medium">{{ __('pages/gallery/category.newTagLabel') }}</summary>
                            {{-- Enter adds the tag instead of saving the whole form. --}}
                            <div class="mt-3 flex flex-wrap items-end gap-3" x-on:keydown.enter.prevent="$wire.addTag()">
                                <flux:input wire:model="nameFr" :label="__('pages/gallery/category.tagFrLabel')" lang="fr" placeholder="CBU" />
                                <flux:input wire:model="nameEn" :label="__('pages/gallery/category.tagEnLabel')" lang="en" placeholder="UBF" />
                                <flux:button wire:click="addTag" data-test="add-tag">{{ __('addLabel') }}</flux:button>
                            </div>
                        </details>
                    </fieldset>

                    <div class="flex justify-end gap-2">
                        <flux:button variant="ghost" wire:click="close">{{ __('cancelLabel') }}</flux:button>
                        <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="upload" data-test="save-media">{{ __('saveLabel') }}</flux:button>
                    </div>
                </form>
            @endif
        </x-gallery-modal>

        @if ($peopleItemId !== null)
            <livewire:media-people :item-id="$peopleItemId" :key="'people-'.$peopleItemId" />
        @endif
    @endif
</section>
