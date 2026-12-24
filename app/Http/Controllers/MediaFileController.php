<?php

namespace App\Http\Controllers;

use App\Models\MediaItem;
use App\Models\MediaPerson;
use App\Support\MediaFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Serves the gallery's pictures from the private disk to those who may see them, and a 404 to anyone else:
 * - everyone, while the element is on the homepage;
 * - signed-in accounts, as in the gallery (MediaItem::scopeVisibleTo());
 * - a tagged person, with the token of their permission request (?permission=...).
 */
class MediaFileController extends Controller
{
    public function __invoke(Request $request, MediaItem $mediaItem, string $size): StreamedResponse
    {
        abort_unless($this->mayBeSeen($request, $mediaItem), 404);

        $path = $size === 'thumbnail' ? $mediaItem->thumbnail_path : $mediaItem->path;
        $disk = Storage::disk(MediaFiles::DISK);

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: [
            'Content-Type' => str_ends_with($path, '.svg') ? 'image/svg+xml' : 'image/webp',
            // Private and short, so a picture whose permission is withdrawn doesn't stay in shared caches.
            'Cache-Control' => 'private, max-age=3600',
            // An SVG opened by its own address can't run or load anything.
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; img-src data:; font-src data:; sandbox",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function mayBeSeen(Request $request, MediaItem $mediaItem): bool
    {
        if (MediaItem::query()->whereKey($mediaItem->id)->onHomepage()->exists()) {
            return true;
        }

        $user = $request->user();

        if ($user !== null && $user->hasVerifiedEmail() && MediaItem::query()->whereKey($mediaItem->id)->visibleTo($user)->exists()) {
            return true;
        }

        $token = $request->query('permission');

        return is_string($token) && MediaPerson::findByToken($token)?->media_item_id === $mediaItem->id;
    }
}
