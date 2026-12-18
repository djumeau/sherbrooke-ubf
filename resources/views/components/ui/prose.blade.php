{{--
    Body text: readable size and line length (18 px serif, about 65 characters), spaced paragraphs and lists,
    and underlined links in the brand's sage text colour (docs/features/01-design-system.md, §3.5 and §5).
--}}
<div {{ $attributes->class('max-w-prose text-lg leading-relaxed text-ink [&_a]:rounded-sm [&_a]:text-primary-ink [&_a]:underline [&_a]:underline-offset-4 [&_a]:hover:text-ink [&_a]:focus-visible:outline-2 [&_a]:focus-visible:outline-offset-2 [&_a]:focus-visible:outline-ink [&_ol]:list-decimal [&_ol]:ps-6 [&_ul]:list-disc [&_ul]:ps-6 [&>*+*]:mt-4') }}>
    {{ $slot }}
</div>
