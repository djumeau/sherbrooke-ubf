{{--
    Homepage section of the media chosen in the gallery (App\View\Components\FeaturedMedia). A video is a plain link to
    YouTube or Vimeo, never an embedded player, so the site still needs no cookie banner (docs/SEO.md).
--}}
<section aria-labelledby="featured-media-heading" {{ $attributes->class('mx-auto max-w-6xl px-4 py-16 sm:px-6') }} data-featured-media>
    <x-ui.heading id="featured-media-heading" underline="line">{{ __('pages/home.inPicturesLabel') }}</x-ui.heading>

    <ul class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            <li>
                <figure class="flex h-full flex-col rounded-sm bg-surface p-3 shadow-paper">
                    <img
                        src="{{ $item->thumbnailUrl() }}"
                        @if ($item->width && $item->height)
                            srcset="{{ $item->thumbnailUrl() }} {{ $item->thumbnailWidth() }}w, {{ $item->fileUrl() }} {{ $item->width }}w"
                            sizes="(min-width: 1024px) 22rem, (min-width: 640px) 50vw, 100vw"
                            width="{{ $item->width }}"
                            height="{{ $item->height }}"
                        @endif
                        loading="lazy"
                        decoding="async"
                        alt="{{ $item->textInPageLanguage('alt') }}"
                        @class(['aspect-[4/3] w-full', $item->type === \App\Enums\MediaType::Illustration ? 'object-contain' : 'object-cover'])
                    >
                    <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm text-muted">
                        <span>{{ __('mediaCreditLabel', ['name' => $item->credit]) }}</span>
                        @if ($item->video_url)
                            <x-ui.button variant="text" :href="$item->video_url" icon="fa-solid fa-play" rel="noopener">
                                {{ __('mediaWatchVideoLabel', ['provider' => $item->videoProvider()]) }}<span class="sr-only"> – {{ $item->textInPageLanguage('alt') }}</span>
                            </x-ui.button>
                        @elseif ($item->type === \App\Enums\MediaType::Document)
                            <x-ui.button variant="text" :href="$item->documentUrl()" icon="fa-solid fa-file-pdf">
                                {{ __('mediaOpenDocumentLabel') }}<span class="sr-only"> – {{ $item->textInPageLanguage('alt') }}</span>
                            </x-ui.button>
                        @endif
                    </figcaption>
                </figure>
            </li>
        @endforeach
    </ul>
</section>
