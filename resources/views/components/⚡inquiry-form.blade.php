<?php

use App\Enums\InquiryCategory;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Support\Locales;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;

/*
 * Contact form on the contact page. Each inquiry is stored for the dashboard, and a copy goes to the
 * address an admin sets there. Spam protection: a hidden field robots fill in, and a limit of
 * 5 inquiries an hour from one address. See docs/features/07-inquiries.md.
 */
new class extends Component {
    public string $name = '';

    public string $email = '';

    public string $category = '';

    public string $message = '';

    /**
     * "I would like to register": asks an Admin to create an account; nothing is created yet.
     */
    public bool $wantsAccount = false;

    /**
     * Hidden from people; a robot that fills it in gets the success message, and nothing is stored.
     */
    public string $website = '';

    public bool $sent = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'category' => ['required', Rule::enum(InquiryCategory::class)],
            'message' => ['required', 'string', 'max:5000'],
            'wantsAccount' => ['boolean'],
        ];
    }

    public function send(): void
    {
        $validated = $this->validate();

        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        $rateLimiterKey = 'inquiry:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateLimiterKey, 5)) {
            $this->addError('message', __('pages/contact.tooManyInquiriesLabel'));

            return;
        }

        RateLimiter::hit($rateLimiterKey, 3600);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'wants_account' => $validated['wantsAccount'],
            'locale' => app()->getLocale(),
        ]);

        $copyEmail = Setting::get(Setting::INQUIRY_COPY_EMAIL) ?? config('mail.from.address');

        if (filled($copyEmail)) {
            // The inquiry is stored either way: a mail server failure must not lose it or show the visitor an error.
            try {
                Mail::to($copyEmail)->locale(Locales::defaultLocale())->send(new InquiryReceived($inquiry));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        $this->reset('name', 'email', 'category', 'message', 'wantsAccount');
        $this->sent = true;
    }
}; ?>

<div class="mt-6">
    @if ($sent)
        <x-ui.alert type="success" data-test="inquiry-sent">{{ __('pages/contact.inquirySentLabel') }}</x-ui.alert>
    @else
        <form wire:submit="send" class="flex flex-col gap-6">
            <div class="grid gap-6 sm:grid-cols-2">
                <flux:input wire:model="name" :label="__('nameLabel')" required autocomplete="name" />

                <flux:input wire:model="email" :label="__('emailLabel')" type="email" required autocomplete="email" />
            </div>

            <flux:select wire:model="category" :label="__('categoryLabel')" required>
                <flux:select.option value="">{{ __('pages/contact.chooseCategoryLabel') }}</flux:select.option>
                @foreach (InquiryCategory::cases() as $inquiryCategory)
                    <flux:select.option :value="$inquiryCategory->value" wire:key="category-{{ $inquiryCategory->value }}">{{ $inquiryCategory->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:textarea wire:model="message" :label="__('messageLabel')" rows="6" required />

            <flux:checkbox wire:model="wantsAccount" :label="__('pages/contact.wantsAccountLabel')" :description="__('pages/contact.wantsAccountDescription')" data-test="wants-account" />

            {{-- Hidden from people and screen readers; see $website above. --}}
            <div class="hidden" aria-hidden="true">
                <label>
                    Website
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </label>
            </div>

            {{-- Law 25: why the information is collected, at the point it is collected, with a link to the policy. --}}
            <p class="text-base text-muted" data-test="inquiry-privacy-notice">
                {{ __('pages/contact.privacyNoticeLabel') }}
                <a href="{{ route('privacy') }}" class="rounded-sm text-primary-ink underline underline-offset-4 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink">{{ __('pages/contact.readPrivacyPolicyLabel') }}</a>
            </p>

            <div>
                <x-ui.button type="submit" icon="fa-solid fa-paper-plane" wire:loading.remove wire:target="send">{{ __('sendLabel') }}</x-ui.button>

                {{-- Replaces the Send button while the inquiry is being sent. --}}
                <div wire:loading.flex wire:target="send" role="status" class="items-center gap-3 py-3 font-semibold text-primary-ink" data-test="inquiry-sending">
                    <i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i>
                    <span>{{ __('pages/contact.sendingLabel') }}</span>
                </div>
            </div>
        </form>
    @endif
</div>
