<?php

namespace App\Enums;

/**
 * What a gallery element is. A photo is an uploaded picture, an illustration an uploaded SVG drawing, and a video a
 * link to YouTube or Vimeo with an uploaded thumbnail. See docs/features/05-media-library.md.
 */
enum MediaType: string
{
    case Photo = 'photo';
    case Illustration = 'illustration';
    case Video = 'video';

    /**
     * The type's name in the page language.
     */
    public function label(): string
    {
        return match ($this) {
            self::Photo => __('mediaPhotoLabel'),
            self::Illustration => __('mediaIllustrationLabel'),
            self::Video => __('mediaVideoLabel'),
        };
    }

    /**
     * The type's Flux icon.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Photo => 'camera',
            self::Illustration => 'paint-brush',
            self::Video => 'film',
        };
    }
}
