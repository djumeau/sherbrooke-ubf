{{--
    The layout of every public page: header, main content and footer, on the ivory paper background.
    Built on <x-layout>, with no dark mode (docs/features/01-design-system.md, §7).
    Usage: <x-layouts::public :title="…">…</x-layouts::public>, with a translated title like the account pages.
    Optional, passed on to <x-layout>: :description (search and social-sharing summary), :image (sharing picture;
    the Sherbrooke illustration by default), noindex (keep the page out of search engines) and :structured-data
    (schema.org data for search engines, see App\Support\StructuredData).
--}}
<x-layout
    :title="$title ?? null"
    :description="$description ?? null"
    :image="$image ?? null"
    :noindex="$noindex ?? false"
    :structured-data="$structuredData ?? null"
    :follows-appearance-setting="false"
    class="flex min-h-screen flex-col bg-paper font-serif text-ink antialiased">
    <a
        href="#main-content"
        class="sr-only rounded-sm bg-ink px-4 py-2 text-surface focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50"
    >
        {{ __('skipToMainContentLabel') }}
    </a>

    <x-header />

    <main id="main-content" tabindex="-1" class="grow focus:outline-none">
        {{ $slot }}
    </main>

    <x-footer />
</x-layout>
