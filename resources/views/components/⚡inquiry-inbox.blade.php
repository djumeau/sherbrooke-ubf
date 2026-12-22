<?php

use App\Mail\InquiryReply;
use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * Admin inbox for contact-form inquiries, on the dashboard: the address that receives a copy of each
 * new inquiry, the list of inquiries, a modal to read one and reply to it, and delete.
 * See docs/features/07-inquiries.md.
 */
new class extends Component {
    use WithPagination;

    /**
     * Address that receives a copy of each new inquiry; empty sends it to the site's sending address.
     */
    public string $copyEmail = '';

    public bool $copyEmailSaved = false;

    /**
     * The inquiry open in the modal, if any.
     */
    public ?int $viewingId = null;

    public string $reply = '';

    /**
     * Whether the reply to the open inquiry was just sent, to confirm it in the modal.
     */
    public bool $replySent = false;

    public function mount(): void
    {
        Gate::authorize('manage-inquiries');

        $this->copyEmail = Setting::get(Setting::INQUIRY_COPY_EMAIL) ?? '';
    }

    public function saveCopyEmail(): void
    {
        Gate::authorize('manage-inquiries');

        $this->validate(['copyEmail' => ['nullable', 'string', 'email', 'max:255']]);

        Setting::put(Setting::INQUIRY_COPY_EMAIL, $this->copyEmail);
        $this->copyEmailSaved = true;
    }

    /**
     * Opens the inquiry in the modal; the first opening marks it as read.
     */
    public function openInquiry(int $inquiryId): void
    {
        Gate::authorize('manage-inquiries');

        $inquiry = Inquiry::findOrFail($inquiryId);

        if (! $inquiry->isRead()) {
            $inquiry->forceFill(['read_at' => now()])->save();
        }

        $this->viewingId = $inquiry->id;
        $this->reset('reply', 'replySent');
        $this->resetValidation();
    }

    public function closeInquiry(): void
    {
        $this->viewingId = null;
        $this->replySent = false;
    }

    /**
     * Emails the reply to the visitor, in the language they wrote in, then marks the inquiry as responded.
     */
    public function sendReply(): void
    {
        Gate::authorize('manage-inquiries');

        $this->validate(['reply' => ['required', 'string', 'max:5000']]);

        $inquiry = Inquiry::findOrFail($this->viewingId);

        try {
            Mail::to($inquiry->email, $inquiry->name)->locale($inquiry->locale)->send(new InquiryReply($inquiry, $this->reply));
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('reply', __('pages/dashboard.replyNotSentLabel'));

            return;
        }

        $inquiry->forceFill(['responded' => true, 'responded_at' => now(), 'response' => $this->reply])->save();
        $this->reset('reply');
        $this->replySent = true;
    }

    public function delete(int $inquiryId): void
    {
        Gate::authorize('manage-inquiries');

        Inquiry::whereKey($inquiryId)->delete();

        if ($this->viewingId === $inquiryId) {
            $this->viewingId = null;
        }
    }

    /**
     * @return array{inquiries: LengthAwarePaginator<int, Inquiry>, viewing: Inquiry|null}
     */
    public function with(): array
    {
        return [
            'inquiries' => Inquiry::query()->latest()->latest('id')->paginate(15),
            'viewing' => $this->viewingId !== null ? Inquiry::find($this->viewingId) : null,
        ];
    }
}; ?>

<section class="flex w-full flex-col gap-8" data-test="inquiry-inbox">
    <div>
        <flux:heading size="xl" level="1">{{ __('pages/dashboard.inquiriesLabel') }}</flux:heading>
        <flux:subheading>{{ __('pages/dashboard.inquiriesDescriptionLabel') }}</flux:subheading>
    </div>

    <form wire:submit="saveCopyEmail" class="flex max-w-xl flex-col gap-3">
        <flux:input
            wire:model="copyEmail"
            type="email"
            :label="__('pages/dashboard.copyEmailLabel')"
            :description="__('pages/dashboard.copyEmailDescriptionLabel')"
            placeholder="email@example.com"
        />
        <div class="flex items-center gap-4">
            <flux:button type="submit" variant="primary">{{ __('saveLabel') }}</flux:button>
            @if ($copyEmailSaved)
                <flux:text data-test="copy-email-saved">{{ __('savedLabel') }}</flux:text>
            @endif
        </div>
    </form>

    @if ($inquiries->isEmpty())
        <flux:text data-test="no-inquiries">{{ __('pages/dashboard.noInquiriesLabel') }}</flux:text>
    @else
        <flux:table :paginate="$inquiries">
            <flux:table.columns>
                <flux:table.column><span class="sr-only">{{ __('pages/dashboard.statusLabel') }}</span></flux:table.column>
                <flux:table.column>{{ __('nameLabel') }}</flux:table.column>
                <flux:table.column>{{ __('emailLabel') }}</flux:table.column>
                <flux:table.column>{{ __('categoryLabel') }}</flux:table.column>
                <flux:table.column>{{ __('pages/dashboard.receivedLabel') }}</flux:table.column>
                <flux:table.column><span class="sr-only">{{ __('pages/dashboard.actionsLabel') }}</span></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($inquiries as $inquiry)
                    <flux:table.row :key="$inquiry->id" data-test="inquiry-row">
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                @if ($inquiry->isRead())
                                    <flux:icon.envelope-open variant="outline" class="size-5 text-zinc-400" :title="__('pages/dashboard.readLabel')" />
                                    <span class="sr-only">{{ __('pages/dashboard.readLabel') }}</span>
                                @else
                                    <flux:icon.envelope variant="solid" class="size-5 text-accent" :title="__('pages/dashboard.unreadLabel')" />
                                    <span class="sr-only">{{ __('pages/dashboard.unreadLabel') }}</span>
                                @endif
                                @if ($inquiry->responded)
                                    <flux:icon.check-circle variant="solid" class="size-5 text-green-600" :title="__('pages/dashboard.respondedLabel')" />
                                    <span class="sr-only">{{ __('pages/dashboard.respondedLabel') }}</span>
                                @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell @class(['font-semibold' => ! $inquiry->isRead()])>{{ $inquiry->name }}</flux:table.cell>
                        <flux:table.cell>{{ $inquiry->email }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex flex-wrap items-center gap-2">
                                {{ $inquiry->category->label() }}
                                @if ($inquiry->wants_account)
                                    <flux:badge size="sm" color="amber" icon="user-plus" data-test="account-request">{{ __('accountRequestLabel') }}</flux:badge>
                                @endif
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-nowrap">{{ $inquiry->created_at?->timezone('America/Toronto')->isoFormat('lll') }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" icon="eye" wire:click="openInquiry({{ $inquiry->id }})" data-test="view-inquiry">{{ __('pages/dashboard.viewLabel') }}</flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    icon="trash"
                                    wire:click="delete({{ $inquiry->id }})"
                                    wire:confirm="{{ __('pages/dashboard.confirmDeleteLabel') }}"
                                    data-test="delete-inquiry"
                                >
                                    {{ __('deleteLabel') }}
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif

    {{-- Alpine modal: shown while an inquiry is open; Escape, the close button or a click outside closes it. --}}
    <div
        x-data
        x-show="$wire.viewingId !== null"
        x-cloak
        x-transition.opacity
        x-on:keydown.escape.window="$wire.closeInquiry()"
        x-on:click.self="$wire.closeInquiry()"
        class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/60 p-4"
    >
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="inquiry-modal-heading"
            x-trap.noscroll="$wire.viewingId !== null"
            class="max-h-full w-full max-w-2xl overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800"
        >
            @if ($viewing)
                <div class="flex items-start justify-between gap-4" data-test="inquiry-details">
                    <div>
                        <flux:heading size="lg" level="2" id="inquiry-modal-heading">{{ $viewing->name }}</flux:heading>
                        <flux:text>
                            <a href="mailto:{{ $viewing->email }}" class="underline">{{ $viewing->email }}</a>
                            · {{ $viewing->category->label() }}
                            @if ($viewing->wants_account)
                                · <span class="font-semibold">{{ __('accountRequestLabel') }}</span>
                            @endif
                            · {{ $viewing->created_at?->timezone('America/Toronto')->isoFormat('lll') }}
                        </flux:text>
                    </div>
                    <flux:button variant="ghost" size="sm" icon="x-mark" wire:click="closeInquiry" :aria-label="__('closeLabel')" />
                </div>

                <div class="mt-6 whitespace-pre-line rounded-lg border border-zinc-200 bg-zinc-50 p-4 text-sm dark:border-zinc-700 dark:bg-zinc-900">{{ $viewing->message }}</div>

                @if ($viewing->responded)
                    @if ($replySent)
                        <flux:callout variant="success" icon="check-circle" class="mt-6" data-test="reply-sent" :heading="__('pages/dashboard.replySentLabel')" />
                    @endif

                    <div class="mt-6" data-test="inquiry-response">
                        <flux:heading level="3">
                            {{ __('pages/dashboard.respondedOnLabel', ['date' => $viewing->responded_at?->timezone('America/Toronto')->isoFormat('lll')]) }}
                        </flux:heading>
                        <div class="mt-2 whitespace-pre-line rounded-lg border border-green-200 bg-green-50 p-4 text-sm dark:border-green-900 dark:bg-green-950">{{ $viewing->response }}</div>
                    </div>
                @else
                    <form wire:submit="sendReply" class="mt-6 flex flex-col gap-3">
                        <flux:textarea wire:model="reply" :label="__('pages/dashboard.replyLabel')" rows="6" />
                        <div class="flex justify-end gap-2">
                            <flux:button variant="ghost" wire:click="closeInquiry">{{ __('closeLabel') }}</flux:button>
                            <flux:button type="submit" variant="primary" icon="paper-airplane" data-test="send-reply">{{ __('sendLabel') }}</flux:button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>
</section>
