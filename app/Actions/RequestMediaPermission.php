<?php

namespace App\Actions;

use App\Mail\MediaPermissionRequest;
use App\Models\MediaPerson;
use App\Support\Locales;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Asks a person tagged in the media gallery for permission to use the photo or video publicly.
 * See docs/features/05-media-library.md.
 */
class RequestMediaPermission
{
    /**
     * Emails the person, in French then English, a private link to see the element and answer. A new request replaces the
     * link of the previous one. False when the email could not be sent (the error is reported).
     */
    public function send(MediaPerson $person): bool
    {
        $token = $person->issueToken();
        $answerUrls = [];

        foreach (Locales::supported() as $segment => $locale) {
            $answerUrls[$locale] = route('media.permission', ['locale' => $segment, 'token' => $token]);
        }

        try {
            Mail::to($person->email, $person->name)->locale(Locales::defaultLocale())->send(new MediaPermissionRequest($person, $answerUrls));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $person->forceFill(['requested_at' => now()])->save();

        return true;
    }
}
