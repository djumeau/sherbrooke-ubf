<?php

namespace App\View\Components;

use App\Models\MediaItem;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

/**
 * The homepage's gallery section: <x-featured-media>. Shows the media chosen in the gallery, newest choice first, and
 * nothing at all while there are none. See docs/features/05-media-library.md.
 */
class FeaturedMedia extends Component
{
    private const LIMIT = 6;

    /**
     * @var Collection<int, MediaItem>
     */
    public Collection $items;

    public function __construct()
    {
        // On production, new code is online before its migrations are run: the homepage must still open meanwhile.
        $this->items = rescue(
            fn (): Collection => MediaItem::query()->onHomepage()->latest('featured_at')->latest('id')->limit(self::LIMIT)->get(),
            fn (): Collection => collect(),
        );
    }

    public function shouldRender(): bool
    {
        return $this->items->isNotEmpty();
    }

    public function render(): View
    {
        return view('components.featured-media');
    }
}
