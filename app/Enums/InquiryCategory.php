<?php

namespace App\Enums;

/**
 * What a contact-form inquiry is about, chosen by the visitor. See docs/features/07-inquiries.md.
 */
enum InquiryCategory: string
{
    case BibleStudyGroup = 'bible_study_group';
    case BibleStudyIndividual = 'bible_study_individual';
    case SundayService = 'sunday_service';
    case Other = 'other';

    /**
     * The category's name in the page language, or in the given locale (bilingual emails), on the contact form, the dashboard and in emails.
     */
    public function label(?string $locale = null): string
    {
        return match ($this) {
            self::BibleStudyGroup => __('bibleStudyGroupLabel', locale: $locale),
            self::BibleStudyIndividual => __('bibleStudyIndividualLabel', locale: $locale),
            self::SundayService => __('sundayServiceLabel', locale: $locale),
            self::Other => __('otherLabel', locale: $locale),
        };
    }
}
