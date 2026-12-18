{{--
    Shown on a page whose content exists only in another language, e.g. an English
    visitor viewing a French-only page. Content features decide when to show it.
--}}
<p {{ $attributes }} role="note">
    {{ __('This page is not yet available in :language.', [
        'language' => Locale::getDisplayLanguage(app()->getLocale(), app()->getLocale()),
    ]) }}
</p>
