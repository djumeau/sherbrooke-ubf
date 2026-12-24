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
     * Emails the person, in their language, a private link to see the element and answer. A new request replaces the
     * link of the previous one. False when the email could not be sent (the error is reported).
     */
    public function send(MediaPerson $person): bool
    {
        $answerUrl = route('media.permission', [
            'locale' => Locales::segmentForLocale($person->locale),
            'token' => $person->issueToken(),
        ]);

        try {
            Mail::to($person->email, $person->name)->locale($person->locale)->send(new MediaPermissionRequest($person, $answerUrl));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $person->forceFill(['requested_at' => now()])->save();

        return true;
    }
}
