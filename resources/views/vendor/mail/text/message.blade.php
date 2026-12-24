<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ \App\Support\Locales::inEachLanguage(fn (string $locale): string => __('siteTitle', locale: $locale)) }}
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            {{ \App\Support\Locales::inEachLanguage(fn (string $locale): string => '© '.date('Y').' '.__('siteTitle', locale: $locale).'. '.__('allRightsReservedLabel', locale: $locale)) }}
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
