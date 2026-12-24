<?php

use App\Enums\InquiryCategory;
use App\Enums\UserRole;
use App\Mail\AccountCreated;
use App\Mail\InquiryReceived;
use App\Mail\InquiryReply;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;

/*
 * Contact-form inquiries and the admin inbox on the dashboard. See docs/features/07-inquiries.md.
 */

test('the contact page shows the inquiry form with its categories in the page language', function (string $segment, array $texts) {
    $response = $this->get("/{$segment}/contact");

    $response->assertOk()->assertSeeInOrder($texts);
})->with([
    'French' => ['fr', ['Nom', 'Courriel', 'Catégorie', 'Étude biblique – en groupe', 'Étude biblique – individuelle', 'Adoration du dimanche', 'Autre', 'Message', 'Envoyer']],
    'English' => ['en', ['Name', 'Email', 'Category', 'Bible study – group', 'Bible study – individual', 'Sunday service', 'Other', 'Message', 'Send']],
]);

test('a visitor\'s inquiry is stored in their language and a copy goes to the address set on the dashboard', function () {
    Mail::fake();
    Setting::put(Setting::INQUIRY_COPY_EMAIL, 'copies@example.com');
    app()->setLocale('en_CA');

    Livewire::test('inquiry-form')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('category', 'bible_study_individual')
        ->set('message', 'I would like to study the Bible.')
        ->call('send')
        ->assertHasNoErrors()
        ->assertSee('Your message has been sent.');

    $inquiry = Inquiry::sole();
    expect($inquiry->name)->toBe('Jane Doe')
        ->and($inquiry->email)->toBe('jane@example.com')
        ->and($inquiry->category)->toBe(InquiryCategory::BibleStudyIndividual)
        ->and($inquiry->message)->toBe('I would like to study the Bible.')
        ->and($inquiry->locale)->toBe('en_CA')
        ->and($inquiry->wants_account)->toBeFalse()
        ->and($inquiry->isRead())->toBeFalse()
        ->and($inquiry->responded)->toBeFalse();

    Mail::assertSent(InquiryReceived::class, fn (InquiryReceived $mail): bool => $mail->hasTo('copies@example.com')
        && $mail->hasReplyTo('jane@example.com')
        && $mail->inquiry->is($inquiry));
});

test('the copy goes to the site\'s sending address while no address is set on the dashboard', function () {
    Mail::fake();
    config(['mail.from.address' => 'site@example.com']);

    Livewire::test('inquiry-form')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('category', 'other')
        ->set('message', 'Hello')
        ->call('send')
        ->assertHasNoErrors();

    expect(Inquiry::count())->toBe(1);
    Mail::assertSent(InquiryReceived::class, fn (InquiryReceived $mail): bool => $mail->hasTo('site@example.com'));
});

test('a visitor can ask for an account with the inquiry, and the copy email says so', function () {
    Mail::fake();
    Setting::put(Setting::INQUIRY_COPY_EMAIL, 'copies@example.com');
    app()->setLocale('fr_CA');

    Livewire::test('inquiry-form')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('category', 'other')
        ->set('message', 'Bonjour')
        ->set('wantsAccount', true)
        ->call('send')
        ->assertHasNoErrors()
        ->assertSet('wantsAccount', false);

    expect(Inquiry::sole()->wants_account)->toBeTrue();
    Mail::assertSent(InquiryReceived::class, fn (InquiryReceived $mail): bool => str_contains($mail->render(), 'Demande de compte'));
});

test('the contact form offers the registration request as a checkbox, not as a category', function () {
    $response = $this->get('/en/contact');

    $response->assertOk()
        ->assertSee('I would like to register')
        ->assertSee('data-test="wants-account"', false)
        ->assertDontSee('<option value="register', false);
});

test('every field of the inquiry form is required, with messages in the page language', function () {
    app()->setLocale('fr_CA');

    Livewire::test('inquiry-form')
        ->call('send')
        ->assertHasErrors(['name' => 'required', 'email' => 'required', 'category' => 'required', 'message' => 'required'])
        ->assertSee('Le champ catégorie est obligatoire.');

    expect(Inquiry::count())->toBe(0);
});

test('the inquiry form rejects an invalid email or an unknown category', function (string $field, string $value) {
    Livewire::test('inquiry-form')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('category', 'other')
        ->set('message', 'Hello')
        ->set($field, $value)
        ->call('send')
        ->assertHasErrors([$field]);

    expect(Inquiry::count())->toBe(0);
})->with([
    'invalid email' => ['email', 'not-an-email'],
    'unknown category' => ['category', 'prayer_request'],
]);

test('a robot that fills in the hidden field sees the thank-you message, but nothing is stored or sent', function () {
    Mail::fake();
    Setting::put(Setting::INQUIRY_COPY_EMAIL, 'copies@example.com');

    Livewire::test('inquiry-form')
        ->set('name', 'Robot')
        ->set('email', 'robot@example.com')
        ->set('category', 'other')
        ->set('message', 'Buy now')
        ->set('website', 'https://spam.example.com')
        ->call('send')
        ->assertSet('sent', true);

    expect(Inquiry::count())->toBe(0);
    Mail::assertNothingSent();
});

test('a sixth inquiry within the hour from the same address is refused', function () {
    app()->setLocale('en_CA');

    foreach (range(1, 6) as $attempt) {
        $component = Livewire::test('inquiry-form')
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('category', 'other')
            ->set('message', "Message {$attempt}")
            ->call('send');
    }

    $component->assertHasErrors(['message'])
        ->assertSee('Please try again in an hour.');
    expect(Inquiry::count())->toBe(5);
});

test('accounts below admin see no inquiries on the dashboard and cannot load the inbox', function (string $role) {
    Inquiry::factory()->create(['name' => 'Jane Doe']);
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $this->get('/en/dashboard')
        ->assertOk()
        ->assertDontSee('Jane Doe')
        ->assertDontSee('data-test="inquiry-inbox"', false);

    Livewire::test('inquiry-inbox')->assertForbidden();
})->with(['guest', 'member', 'leader']);

test('admins see each inquiry as a row with its name, email, category and whether it was read', function () {
    Inquiry::factory()->create(['name' => 'Unread Person', 'email' => 'unread@example.com', 'category' => InquiryCategory::SundayService]);
    Inquiry::factory()->read()->create(['name' => 'Read Person', 'category' => InquiryCategory::Other]);
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get('/fr/dashboard');

    $response->assertOk()
        ->assertSee('Demandes')
        ->assertSeeInOrder(['Unread Person', 'unread@example.com', 'Adoration du dimanche', 'Voir', 'Supprimer'])
        ->assertSee('Non lue')
        ->assertSee('Lue');
    expect(substr_count($response->getContent(), 'data-test="inquiry-row"'))->toBe(2);
});

test('viewing an inquiry shows its details and marks it as read the first time', function () {
    $inquiry = Inquiry::factory()->create(['message' => 'When is the next Bible study?']);
    $this->actingAs(User::factory()->admin()->create());

    $this->travelTo(now()->subDay());
    $component = Livewire::test('inquiry-inbox')
        ->call('openInquiry', $inquiry->id)
        ->assertSet('viewingId', $inquiry->id)
        ->assertSee('When is the next Bible study?');
    $firstReadAt = $inquiry->fresh()->read_at;
    $this->travelBack();

    $component->call('closeInquiry')->call('openInquiry', $inquiry->id);

    expect($firstReadAt)->not->toBeNull()
        ->and($inquiry->fresh()->read_at->equalTo($firstReadAt))->toBeTrue();
});

test('sending a reply emails it to the visitor, signed in French then English, and records when it was sent', function () {
    Mail::fake();
    $this->freezeSecond();
    $inquiry = Inquiry::factory()->create(['email' => 'jane@example.com', 'locale' => 'en_CA']);
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('openInquiry', $inquiry->id)
        ->set('reply', 'We meet every Wednesday.')
        ->call('sendReply')
        ->assertHasNoErrors()
        ->assertSee('We meet every Wednesday.')
        ->assertSeeHtml('data-test="reply-sent"')
        ->call('openInquiry', $inquiry->id)
        ->assertDontSeeHtml('data-test="reply-sent"');

    $inquiry->refresh();
    expect($inquiry->responded)->toBeTrue()
        ->and($inquiry->responded_at->equalTo(now()))->toBeTrue()
        ->and($inquiry->response)->toBe('We meet every Wednesday.');

    Mail::assertSent(InquiryReply::class, function (InquiryReply $mail): bool {
        $mail->assertHasSubject('Réponse à votre message à CBU Sherbrooke / Reply to your message to Sherbrooke UBF')
            ->assertSeeInOrderInHtml(['We meet every Wednesday.', 'Bien cordialement,', 'Kind regards,', 'Votre message / Your message']);

        return $mail->hasTo('jane@example.com') && $mail->reply === 'We meet every Wednesday.';
    });
});

test('an empty reply is not sent', function () {
    Mail::fake();
    $inquiry = Inquiry::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('openInquiry', $inquiry->id)
        ->call('sendReply')
        ->assertHasErrors(['reply' => 'required']);

    expect($inquiry->fresh()->responded)->toBeFalse();
    Mail::assertNothingSent();
});

test('an inquiry asking for an account is flagged in the inbox, and the others are not', function () {
    Inquiry::factory()->wantsAccount()->create(['name' => 'Wants An Account']);
    Inquiry::factory()->create(['name' => 'Just A Question']);
    $this->actingAs(User::factory()->admin()->create());
    app()->setLocale('en_CA');

    $component = Livewire::test('inquiry-inbox');

    expect(substr_count($component->html(), 'data-test="account-request"'))->toBe(1);
    $component->assertSeeInOrder(['Wants An Account', 'Account request'])
        ->call('openInquiry', Inquiry::where('name', 'Wants An Account')->value('id'))
        ->assertSeeInOrder(['inquiry-details', 'Account request'], false);
});

test('an admin creates the account asked for, and the new user is emailed a link to choose their password, in French then English', function () {
    Mail::fake();
    $inquiry = Inquiry::factory()->wantsAccount()->create(['name' => 'Jane Doe', 'email' => 'Jane@Example.com', 'locale' => 'en_CA']);
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('startAddingUser', $inquiry->id)
        ->assertSet('newUserName', 'Jane Doe')
        ->assertSet('newUserEmail', 'Jane@Example.com')
        ->assertSet('newUserRole', 'guest')
        ->set('newUserRole', 'member')
        ->call('createUser')
        ->assertHasNoErrors()
        ->assertSet('addingUserForId', null)
        ->assertSeeHtml('data-test="account-created"')
        ->assertDontSeeHtml('data-test="add-user"');

    $user = User::where('email', 'jane@example.com')->sole();
    expect($user->name)->toBe('Jane Doe')
        ->and($user->role)->toBe(UserRole::Member)
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and($inquiry->fresh()->responded)->toBeFalse();

    Mail::assertSent(AccountCreated::class, function (AccountCreated $mail) use ($user): bool {
        $query = [];
        parse_str((string) parse_url($mail->setPasswordUrls['fr_CA'], PHP_URL_QUERY), $query);
        $token = basename((string) parse_url($mail->setPasswordUrls['fr_CA'], PHP_URL_PATH));

        return $mail->hasTo('jane@example.com')
            && $mail->setPasswordUrls === [
                'fr_CA' => url("/fr/reset-password/{$token}?email=jane%40example.com"),
                'en_CA' => url("/en/reset-password/{$token}?email=jane%40example.com"),
            ]
            && $query['email'] === 'jane@example.com'
            && Password::broker()->tokenExists($user, $token);
    });
});

test('the new user can choose their password from the link and sign in with it', function () {
    Mail::fake();
    $inquiry = Inquiry::factory()->wantsAccount()->create(['email' => 'jane@example.com', 'locale' => 'fr_CA']);
    $this->actingAs(User::factory()->admin()->create());
    Livewire::test('inquiry-inbox')->call('startAddingUser', $inquiry->id)->call('createUser');
    $setPasswordUrl = '';
    Mail::assertSent(AccountCreated::class, function (AccountCreated $mail) use (&$setPasswordUrl): bool {
        $setPasswordUrl = $mail->setPasswordUrls['fr_CA'];

        return true;
    });
    auth()->logout();

    $response = $this->post(route('password.update', ['locale' => 'fr']), [
        'token' => basename((string) parse_url($setPasswordUrl, PHP_URL_PATH)),
        'email' => 'jane@example.com',
        'password' => 'a-new-Password-123',
        'password_confirmation' => 'a-new-Password-123',
    ]);

    $response->assertSessionHasNoErrors();
    expect(auth()->attempt(['email' => 'jane@example.com', 'password' => 'a-new-Password-123']))->toBeTrue();
});

test('an account is not created twice for the same email address', function () {
    Mail::fake();
    User::factory()->create(['email' => 'jane@example.com']);
    $inquiry = Inquiry::factory()->wantsAccount()->create(['email' => 'JANE@example.com']);
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->assertSeeHtml('data-test="account-created"')
        ->call('startAddingUser', $inquiry->id)
        ->call('createUser')
        ->assertHasErrors(['newUserEmail' => 'unique']);

    expect(User::where('email', 'jane@example.com')->count())->toBe(1);
    Mail::assertNothingSent();
});

test('Add User is offered only on inquiries that ask for an account', function () {
    $inquiry = Inquiry::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    $component = Livewire::test('inquiry-inbox');

    $component->assertDontSeeHtml('data-test="add-user"')
        ->call('startAddingUser', $inquiry->id)
        ->assertNotFound();
});

test('the account is still created when the email cannot be sent, and the admin is told', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Connection refused'));
    $inquiry = Inquiry::factory()->wantsAccount()->create(['email' => 'jane@example.com']);
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('startAddingUser', $inquiry->id)
        ->call('createUser')
        ->assertHasNoErrors();

    expect(User::where('email', 'jane@example.com')->exists())->toBeTrue();
});

test('admins can delete an inquiry', function () {
    $inquiry = Inquiry::factory()->create();
    $kept = Inquiry::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('openInquiry', $inquiry->id)
        ->call('delete', $inquiry->id)
        ->assertSet('viewingId', null);

    expect(Inquiry::pluck('id')->all())->toBe([$kept->id]);
});

test('admins set the address that receives a copy of each inquiry, and can clear it', function () {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->set('copyEmail', 'copies@example.com')
        ->call('saveCopyEmail')
        ->assertHasNoErrors();
    expect(Setting::get(Setting::INQUIRY_COPY_EMAIL))->toBe('copies@example.com');

    Livewire::test('inquiry-inbox')
        ->assertSet('copyEmail', 'copies@example.com')
        ->set('copyEmail', '')
        ->call('saveCopyEmail');
    expect(Setting::get(Setting::INQUIRY_COPY_EMAIL))->toBeNull();
});

test('the copy address must be a valid email', function () {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->set('copyEmail', 'not-an-email')
        ->call('saveCopyEmail')
        ->assertHasErrors(['copyEmail' => 'email']);

    expect(Setting::get(Setting::INQUIRY_COPY_EMAIL))->toBeNull();
});

test('the visitor\'s name and message are escaped in the dashboard and in the copy email', function () {
    $inquiry = Inquiry::factory()->create([
        'name' => '<script>alert("name")</script>',
        'message' => '<script>alert("message")</script>',
    ]);
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('inquiry-inbox')
        ->call('openInquiry', $inquiry->id)
        ->assertDontSeeHtml('<script>alert("name")</script>')
        ->assertDontSeeHtml('<script>alert("message")</script>')
        ->assertSeeHtml('&lt;script&gt;');

    $email = (new InquiryReceived($inquiry))->render();
    expect($email)->toContain('&lt;script&gt;')
        ->not->toContain('<script>alert("name")</script>')
        ->not->toContain('<script>alert("message")</script>');
});

test('the dashboard is named after the inquiry inbox for admins, and stays the dashboard for other profiles', function (string $role, string $name, string $otherName) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get('/fr/dashboard');

    $response->assertOk()
        ->assertSee("<title>\n            {$name} - CBU Sherbrooke", false)
        ->assertSeeInOrder(['data-flux-sidebar-item', $name], false)
        ->assertDontSee(">{$otherName}<", false);
})->with([
    'admin' => ['admin', 'Demandes', 'Tableau'],
    'member' => ['member', 'Tableau', 'Demandes'],
]);
