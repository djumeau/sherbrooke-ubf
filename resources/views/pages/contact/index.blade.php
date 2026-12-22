{{--
    Contact page: how to reach the ministry, in the page language. The only address shown is the public
    worship venue, never a private home. Worship details and social links come from config/ministry.php
    and are hidden until they are filled in. The contact form is <livewire:inquiry-form> (Feature 07, inquiries).
--}}
@php
    $instagramUrl = config('ministry.instagram_url');
    $whatsAppUrl = config('ministry.whatsapp_url');
    $hasSocialLinks = filled($instagramUrl) || filled($whatsAppUrl);
@endphp

<x-layouts::public :title="__('contactLabel')" :description="__('pages/contact.descriptionLabel')">
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6">
        <x-ui.heading :level="1" underline="line">{{ __('contactLabel') }}</x-ui.heading>

        <x-ui.prose class="mt-8">
            <p>{{ __('pages/contact.introductionLabel') }}</p>
        </x-ui.prose>

        <div @class(['mt-10 grid gap-6', 'md:grid-cols-2' => $hasSocialLinks])>
            <x-ui.card torn>
                <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ __('sundayWorshipLabel') }}</x-ui.heading>
                <x-sunday-worship class="mt-4 gap-3! text-lg" />
            </x-ui.card>

            @if ($hasSocialLinks)
                <x-ui.card torn>
                    <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ __('followUsLabel') }}</x-ui.heading>
                    <div class="mt-6 flex flex-wrap gap-3">
                        @if (filled($instagramUrl))
                            <x-ui.button variant="secondary" :href="$instagramUrl" icon="fa-brands fa-instagram" rel="noopener">{{ __('followUsOnInstagramLabel') }}</x-ui.button>
                        @endif
                        @if (filled($whatsAppUrl))
                            <x-ui.button variant="secondary" :href="$whatsAppUrl" icon="fa-brands fa-whatsapp" rel="noopener">{{ __('pages/contact.messageUsOnWhatsAppLabel') }}</x-ui.button>
                        @endif
                    </div>
                </x-ui.card>
            @endif

            <x-ui.card torn :class="$hasSocialLinks ? 'md:col-span-2' : ''">
                <x-ui.heading :level="2" class="text-2xl! sm:text-2xl!">{{ __('pages/contact.writeToUsLabel') }}</x-ui.heading>
                <x-ui.prose class="mt-4">
                    <p>{{ __('pages/contact.formIntroductionLabel') }}</p>
                </x-ui.prose>
                <livewire:inquiry-form />
            </x-ui.card>
        </div>
    </div>
</x-layouts::public>
