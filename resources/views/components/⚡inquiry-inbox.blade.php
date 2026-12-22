<?php

use App\Enums\UserRole;
use App\Mail\AccountCreated;
use App\Mail\InquiryReply;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Models\User;
use App\Support\Locales;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    /**
     * The inquiry whose registration request is being turned into an account, in the Add User modal, if any.
     */
    public ?int $addingUserForId = null;

    public string $newUserName = '';

    public string $newUserEmail = '';

    public string $newUserRole = 'guest';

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

    /**
     * Opens the Add User modal for an inquiry that asks for an account, filled in from the inquiry.
     */
    public function startAddingUser(int $inquiryId): void
    {
        Gate::authorize('manage-inquiries');

        $inquiry = Inquiry::where('wants_account', true)->findOrFail($inquiryId);

        $this->addingUserForId = $inquiry->id;
        $this->newUserName = $inquiry->name;
        $this->newUserEmail = $inquiry->email;
        $this->newUserRole = UserRole::Guest->value;
        $this->resetValidation();
    }

    public function cancelAddingUser(): void
    {
        $this->reset('addingUserForId', 'newUserName', 'newUserEmail', 'newUserRole');
    }

    /**
     * Creates the account asked for in the inquiry, then emails the new user, in the language of the inquiry,
     * a link to choose their own password. The account is verified: only its owner can follow that link.
     * The inquiry itself is left as it is; the Admin still replies to it.
     */
    public function createUser(): void
    {
        Gate::authorize('manage-inquiries');

        $inquiry = Inquiry::where('wants_account', true)->findOrFail($this->addingUserForId);
        $this->newUserEmail = Str::lower(trim($this->newUserEmail));

        $validated = $this->validate([
            'newUserName' => ['required', 'string', 'max:255'],
            'newUserEmail' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'newUserRole' => ['required', Rule::enum(UserRole::class)],
        ]);

        // A random password no one knows: the new user chooses their own from the email.
        $user = new User(['name' => $validated['newUserName'], 'email' => $validated['newUserEmail'], 'password' => Str::password(32)]);
        $user->forceFill(['role' => $validated['newUserRole'], 'email_verified_at' => now()])->save();

        $broker = config('fortify.passwords');
        $setPasswordUrl = route('password.reset', [
            'locale' => Locales::segmentForLocale($inquiry->locale),
            'token' => Password::broker($broker)->createToken($user),
            'email' => $user->email,
        ]);

        try {
            Mail::to($user->email, $user->name)->locale($inquiry->locale)
                ->send(new AccountCreated($user, $setPasswordUrl, (int) config("auth.passwords.{$broker}.expire")));
            Flux::toast(variant: 'success', text: __('pages/dashboard.userCreatedLabel', ['email' => $user->email]));
        } catch (Throwable $exception) {
            report($exception);
            Flux::toast(variant: 'warning', text: __('pages/dashboard.userCreatedEmailFailedLabel', ['email' => $user->email]));
        }

        $this->cancelAddingUser();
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
     * @return array{inquiries: LengthAwarePaginator<int, Inquiry>, existingAccountEmails: list<string>, viewing: Inquiry|null}
     */
    public function with(): array
    {
        $inquiries = Inquiry::query()->latest()->latest('id')->paginate(15);
        $requestedEmails = collect($inquiries->items())->where('wants_account', true)->map(fn (Inquiry $inquiry): string => Str::lower($inquiry->email));

        return [
            'inquiries' => $inquiries,
            // Registration requests whose account already exists: their Add User button shows "Account created".
            'existingAccountEmails' => $requestedEmails->isEmpty() ? [] : User::query()
                ->whereIn(DB::raw('lower(email)'), $requestedEmails->unique()->values()->all())
                ->pluck('email')
                ->map(fn (string $email): string => Str::lower($email))
                ->all(),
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
                                @if ($inquiry->wants_account)
                                    @if (in_array(Str::lower($inquiry->email), $existingAccountEmails, true))
                                        <flux:button size="sm" icon="check" disabled data-test="account-created">{{ __('pages/dashboard.accountCreatedLabel') }}</flux:button>
                                    @else
                                        <flux:button size="sm" icon="user-plus" wire:click="startAddingUser({{ $inquiry->id }})" data-test="add-user">{{ __('pages/dashboard.addUserLabel') }}</flux:button>
                                    @endif
                                @endif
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
    {{-- Add User modal: the account asked for in a registration request; Escape, Cancel or a click outside closes it. --}}
    <div
        x-data
        x-show="$wire.addingUserForId !== null"
        x-cloak
        x-transition.opacity
        x-on:keydown.escape.window="$wire.addingUserForId !== null && $wire.cancelAddingUser()"
        x-on:click.self="$wire.cancelAddingUser()"
        class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/60 p-4"
    >
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="add-user-modal-heading"
            x-trap.noscroll="$wire.addingUserForId !== null"
            class="max-h-full w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-zinc-800"
        >
            @if ($addingUserForId !== null)
                <form wire:submit="createUser" class="flex flex-col gap-6" data-test="add-user-form">
                    <div>
                        <flux:heading size="lg" level="2" id="add-user-modal-heading">{{ __('pages/dashboard.addUserHeadingLabel') }}</flux:heading>
                        <flux:text class="mt-2">{{ __('pages/dashboard.addUserDescriptionLabel') }}</flux:text>
                    </div>

                    <flux:input wire:model="newUserName" :label="__('nameLabel')" required />
                    <flux:input wire:model="newUserEmail" :label="__('emailLabel')" type="email" required />

                    <flux:select wire:model="newUserRole" :label="__('profileLabel')">
                        @foreach (UserRole::cases() as $role)
                            <flux:select.option :value="$role->value" wire:key="role-{{ $role->value }}">{{ $role->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <div class="flex justify-end gap-2">
                        <flux:button variant="ghost" wire:click="cancelAddingUser">{{ __('cancelLabel') }}</flux:button>
                        <flux:button type="submit" variant="primary" icon="user-plus" data-test="create-user">{{ __('pages/dashboard.createAccountLabel') }}</flux:button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
