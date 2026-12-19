<nav {{ $attributes }} aria-label="{{ __('languageLabel') }}">
    @foreach ($links as $link)
        @if ($compact)
            {{-- The two letters are what sighted visitors see; screen readers get the language's full name. --}}
            <a
                href="{{ $link['url'] }}"
                hreflang="{{ $link['hreflang'] }}"
                lang="{{ $link['hreflang'] }}"
                class="inline-flex size-10 items-center justify-center rounded-md border border-current text-base leading-none font-semibold hover:text-primary-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink dark:hover:text-zinc-300 dark:focus-visible:outline-white"
            >
                <span aria-hidden="true">{{ $link['code'] }}</span>
                <span class="sr-only">{{ $link['name'] }}</span>
            </a>
        @else
            <a href="{{ $link['url'] }}" hreflang="{{ $link['hreflang'] }}" lang="{{ $link['hreflang'] }}">{{ $link['name'] }}</a>
        @endif
    @endforeach
</nav>
