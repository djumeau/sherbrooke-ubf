<?php

use App\Livewire\ComponentWithMediaTags;
use App\Models\MediaCategory;
use App\Models\MediaTag;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Title;

/*
 * The media gallery's dashboard: its categories, each titled in French and English, with bilingual tags. Every account
 * can open it; only Leaders and Admins (manage-media) add, edit or delete categories. Tags are added in the category
 * and media forms; the list under the categories only renames or deletes them.
 * See docs/features/05-media-library.md.
 */
new #[Title('galleryLabel')] class extends ComponentWithMediaTags {
    public bool $editingCategory = false;

    /**
     * The category open in the dialog; null while adding a new one.
     */
    public ?int $categoryId = null;

    public string $titleEn = '';

    public string $titleFr = '';

    public bool $editingTag = false;

    /**
     * The tag open in the dialog, if any; it uses the name fields of ComponentWithMediaTags.
     */
    public ?int $tagId = null;

    public function editCategory(?int $categoryId = null): void
    {
        Gate::authorize('manage-media');

        $category = $categoryId === null ? new MediaCategory : MediaCategory::findOrFail($categoryId);

        $this->reset('nameEn', 'nameFr');
        $this->tagIds = $category->tags->map(fn (MediaTag $tag): string => (string) $tag->id)->all();
        $this->categoryId = $categoryId;
        $this->titleEn = (string) $category->title_en;
        $this->titleFr = (string) $category->title_fr;
        $this->resetValidation();
        $this->editingCategory = true;
    }

    public function closeCategory(): void
    {
        $this->reset('editingCategory', 'categoryId', 'titleEn', 'titleFr', 'tagIds', 'nameEn', 'nameFr');
    }

    public function saveCategory(): void
    {
        Gate::authorize('manage-media');

        $validated = $this->validate([
            'titleEn' => ['required', 'string', 'max:255'],
            'titleFr' => ['required', 'string', 'max:255'],
            ...$this->tagIdRules(),
        ]);

        $category = $this->categoryId === null ? new MediaCategory : MediaCategory::findOrFail($this->categoryId);
        $category->fill(['title_en' => trim($validated['titleEn']), 'title_fr' => trim($validated['titleFr'])])->save();
        $category->tags()->sync($validated['tagIds'] ?? []);

        $this->closeCategory();
        Flux::toast(variant: 'success', text: __('pages/gallery/categories.categorySavedLabel'));
    }

    public function deleteCategory(int $categoryId): void
    {
        Gate::authorize('manage-media');

        $category = MediaCategory::findOrFail($categoryId);

        if ($category->items()->exists()) {
            Flux::toast(variant: 'danger', text: __('pages/gallery/categories.categoryNotEmptyLabel'));

            return;
        }

        $category->delete();
    }

    public function editTag(int $tagId): void
    {
        Gate::authorize('manage-media');

        $tag = MediaTag::findOrFail($tagId);

        $this->tagId = $tagId;
        $this->nameEn = $tag->name_en;
        $this->nameFr = $tag->name_fr;
        $this->resetValidation();
        $this->editingTag = true;
    }

    public function closeTag(): void
    {
        $this->reset('editingTag', 'tagId', 'nameEn', 'nameFr');
    }

    public function saveTag(): void
    {
        Gate::authorize('manage-media');

        $validated = $this->validate($this->tagNameRules());

        MediaTag::findOrFail($this->tagId)->fill(['name_en' => trim($validated['nameEn']), 'name_fr' => trim($validated['nameFr'])])->save();

        $this->closeTag();
        Flux::toast(variant: 'success', text: __('pages/gallery/categories.tagSavedLabel'));
    }

    public function deleteTag(int $tagId): void
    {
        Gate::authorize('manage-media');

        MediaTag::findOrFail($tagId)->delete();
    }

    /**
     * @return array{categories: Collection<int, MediaCategory>, tags: Collection<int, MediaTag>, language: string, otherLanguage: string}
     */
    public function with(): array
    {
        $user = auth()->user();
        $language = app()->getLocale() === 'fr_CA' ? 'fr' : 'en';

        return [
            // Each category shows its newest element, and counts only what the account can see.
            'categories' => MediaCategory::query()
                ->with(['tags', 'items' => fn ($items) => $items->visibleTo($user)->latest('id')->limit(1)])
                ->withCount(['items' => fn ($items) => $items->visibleTo($user)])
                ->orderBy("title_{$language}")
                ->orderBy('id')
                ->get(),
            'tags' => Gate::allows('manage-media') ? MediaTag::query()->orderBy("name_{$language}")->orderBy('id')->get() : new Collection,
            'language' => $language,
            'otherLanguage' => $language === 'fr' ? 'en' : 'fr',
        ];
    }
}; ?>

<section class="flex w-full flex-col gap-10" data-test="gallery-page">
    <div>
        <flux:heading size="xl" level="1">{{ __('galleryLabel') }}</flux:heading>
        <flux:subheading>{{ __('pages/gallery/categories.descriptionLabel') }}</flux:subheading>
    </div>

    <div class="flex flex-col gap-4">
        <flux:heading size="lg" level="2">{{ __('pages/gallery/categories.categoriesLabel') }}</flux:heading>

        @if ($categories->isEmpty())
            <flux:text data-test="no-categories">{{ __('pages/gallery/categories.noCategoriesLabel') }}</flux:text>
        @endif

        <ul class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($categories as $category)
                @php($cover = $category->items->first())
                @php($title = $category->textInPageLanguage('title'))
                <li wire:key="category-{{ $category->id }}" class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface dark:border-zinc-700 dark:bg-zinc-900" data-test="category">
                    <a href="{{ route('gallery.category', $category) }}" wire:navigate class="group flex grow flex-col focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-accent">
                        <span class="flex aspect-video items-center justify-center bg-paper dark:bg-zinc-800">
                            @if ($cover)
                                {{-- Decorative here: the category's title names the link. --}}
                                <img src="{{ $cover->thumbnailUrl() }}" alt="" loading="lazy" class="size-full object-cover">
                            @else
                                <flux:icon.photo variant="outline" class="size-10 text-muted dark:text-zinc-400" />
                            @endif
                        </span>
                        <span class="flex flex-col gap-1 p-4">
                            <span class="font-semibold group-hover:text-primary-ink dark:group-hover:text-white">{{ $title }}</span>
                            <span lang="{{ $otherLanguage }}" class="text-sm text-muted dark:text-zinc-400">{{ $category->{"title_{$otherLanguage}"} }}</span>
                            <span class="text-sm text-muted dark:text-zinc-400">{{ trans_choice('pages/gallery/categories.mediaCountLabel', $category->items_count) }}</span>
                            @if ($category->tags->isNotEmpty())
                                <span class="mt-1 flex flex-wrap gap-2">
                                    @foreach ($category->tags as $tag)
                                        <flux:badge size="sm" icon="tag" wire:key="category-{{ $category->id }}-tag-{{ $tag->id }}">{{ $tag->textInPageLanguage('name') }}</flux:badge>
                                    @endforeach
                                </span>
                            @endif
                        </span>
                    </a>
                    @can('manage-media')
                        <div class="flex justify-end gap-2 border-t border-line p-2 dark:border-zinc-700">
                            <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="editCategory({{ $category->id }})" :aria-label="__('pages/gallery/categories.editItemLabel', ['name' => $title])" data-test="edit-category" />
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="deleteCategory({{ $category->id }})" wire:confirm="{{ __('pages/gallery/categories.confirmDeleteCategoryLabel', ['title' => $title]) }}" :aria-label="__('pages/gallery/categories.deleteItemLabel', ['name' => $title])" data-test="delete-category" />
                        </div>
                    @endcan
                </li>
            @endforeach

            @can('manage-media')
                <li>
                    <button
                        type="button"
                        wire:click="editCategory"
                        class="flex size-full min-h-48 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-line-strong p-4 font-semibold hover:bg-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-500 dark:hover:bg-zinc-900"
                        data-test="add-category"
                    >
                        <flux:icon.plus variant="outline" class="size-8" />
                        {{ __('pages/gallery/categories.addCategoryLabel') }}
                    </button>
                </li>
            @endcan
        </ul>
    </div>

    @can('manage-media')
        @if ($tags->isNotEmpty())
            <div class="flex flex-col gap-4" data-test="tags">
                <div>
                    <flux:heading size="lg" level="2">{{ __('tagsLabel') }}</flux:heading>
                    <flux:subheading>{{ __('pages/gallery/categories.tagsDescriptionLabel') }}</flux:subheading>
                </div>

                <ul class="flex flex-wrap gap-3">
                    @foreach ($tags as $tag)
                        @php($name = $tag->textInPageLanguage('name'))
                        <li wire:key="tag-{{ $tag->id }}" class="flex items-center gap-1 rounded-lg border border-line bg-surface py-1 ps-3 pe-1 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                            <span class="font-semibold">{{ $name }}</span>
                            <span aria-hidden="true">·</span>
                            <span lang="{{ $otherLanguage }}" class="text-muted dark:text-zinc-400">{{ $tag->{"name_{$otherLanguage}"} }}</span>
                            <flux:button size="xs" variant="ghost" icon="pencil-square" wire:click="editTag({{ $tag->id }})" :aria-label="__('pages/gallery/categories.editItemLabel', ['name' => $name])" />
                            <flux:button size="xs" variant="ghost" icon="trash" wire:click="deleteTag({{ $tag->id }})" wire:confirm="{{ __('pages/gallery/categories.confirmDeleteTagLabel', ['name' => $name]) }}" :aria-label="__('pages/gallery/categories.deleteItemLabel', ['name' => $name])" />
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-gallery-modal open="$wire.editingCategory" close="closeCategory" labelledby="category-modal-heading" class="max-w-lg!">
            @if ($editingCategory)
                <form wire:submit="saveCategory" class="flex flex-col gap-6" data-test="category-form">
                    <flux:heading size="lg" level="2" id="category-modal-heading">{{ $categoryId === null ? __('pages/gallery/categories.addCategoryLabel') : __('pages/gallery/categories.editCategoryLabel') }}</flux:heading>
                    <flux:input wire:model="titleFr" :label="__('pages/gallery/categories.titleFrLabel')" lang="fr" required />
                    <flux:input wire:model="titleEn" :label="__('pages/gallery/categories.titleEnLabel')" lang="en" required />
                    <x-media-tag-picker :tags="$tags" />
                    <div class="flex justify-end gap-2">
                        <flux:button variant="ghost" wire:click="closeCategory">{{ __('cancelLabel') }}</flux:button>
                        <flux:button type="submit" variant="primary">{{ __('saveLabel') }}</flux:button>
                    </div>
                </form>
            @endif
        </x-gallery-modal>

        <x-gallery-modal open="$wire.editingTag" close="closeTag" labelledby="tag-modal-heading" class="max-w-lg!">
            @if ($editingTag)
                <form wire:submit="saveTag" class="flex flex-col gap-6" data-test="tag-form">
                    <flux:heading size="lg" level="2" id="tag-modal-heading">{{ __('pages/gallery/categories.editTagLabel') }}</flux:heading>
                    <flux:input wire:model="nameFr" :label="__('pages/gallery/categories.nameFrLabel')" lang="fr" required />
                    <flux:input wire:model="nameEn" :label="__('pages/gallery/categories.nameEnLabel')" lang="en" required />
                    <div class="flex justify-end gap-2">
                        <flux:button variant="ghost" wire:click="closeTag">{{ __('cancelLabel') }}</flux:button>
                        <flux:button type="submit" variant="primary">{{ __('saveLabel') }}</flux:button>
                    </div>
                </form>
            @endif
        </x-gallery-modal>
    @endcan
</section>
