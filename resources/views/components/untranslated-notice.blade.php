{{--
    Shown on a page whose content exists only in another language, e.g. an English
    visitor viewing a French-only page. Content features decide when to show it.
--}}
<x-ui.alert type="info" role="note" {{ $attributes }}>
    {{ __('untranslatedPageNoticeLabel', [
        'language' => Locale::getDisplayLanguage(app()->getLocale(), app()->getLocale()),
    ]) }}
</x-ui.alert>
