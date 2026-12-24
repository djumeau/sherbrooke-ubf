<?php

namespace App\Livewire;

use App\Models\MediaTag;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * A media gallery component whose form has bilingual tags, shown by <x-media-tag-picker>: tick existing ones, or add a new one, which is
 * ticked at once. Used by the category form and the media form.
 */
abstract class ComponentWithMediaTags extends Component
{
    /**
     * @var array<int, string>
     */
    public array $tagIds = [];

    public string $nameEn = '';

    public string $nameFr = '';

    /**
     * Creates a tag from the form and ticks it. A tag that already exists with the same two names is only ticked.
     */
    public function addTag(): void
    {
        Gate::authorize('manage-media');

        $validated = $this->validate($this->tagNameRules());

        $tag = MediaTag::firstOrCreate(['name_en' => trim($validated['nameEn']), 'name_fr' => trim($validated['nameFr'])]);

        $this->tagIds = array_values(array_unique([...$this->tagIds, (string) $tag->id]));
        $this->reset('nameEn', 'nameFr');
    }

    /**
     * @return array<string, list<string>>
     */
    protected function tagNameRules(): array
    {
        return [
            'nameEn' => ['required', 'string', 'max:100'],
            'nameFr' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function tagIdRules(): array
    {
        return [
            'tagIds' => ['array'],
            'tagIds.*' => [Rule::exists(MediaTag::class, 'id')],
        ];
    }
}
