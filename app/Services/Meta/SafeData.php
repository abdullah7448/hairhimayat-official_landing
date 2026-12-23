<?php

namespace App\Services\Meta;

/**
 * Meta's Business Tools terms do not allow health information in events, not even implied.
 * Everything descriptive that goes to Meta passes through here; anything about a condition is left out
 * (left out, not renamed). Visitor analytics in our own admin still has the full data.
 */
class SafeData
{
    /** Page sections / order buttons Meta may be told about. Not listed: symptoms, facts, efficacy. */
    public const SECTIONS = ['header', 'hero', 'videos', 'reviews', 'certs', 'package', 'order', 'contact', 'support', 'howto', 'sticky'];

    /** Words that point to a condition (English + Bangla). Shared with the browser (landing.js) as a JS RegExp source. */
    public const HEALTH_SOURCE = 'psori|derma(?!fis)|eczema|fung|infect|ringworm|dandruff|itch|disease|symptom|treat|cure|medic|heal|allerg|alopecia|acne|pimple|wound|lesion|rash'
        .'|সোরিয়াসিস|সোরিয়াসিস|একজিমা|ফাঙ্গাল|ফাংগাল|ফাঙ্গাস|ছত্রাক|দাদ|ইনফেকশন|সংক্রমণ|খুশকি|চুলকানি|রোগ|চিকিৎসা|লক্ষণ'
        .'|এলার্জি|অ্যালার্জি|অ্যালার্জি|ফুঁসকুড়ি|ফুসকুড়ি|ক্ষত|ব্যথা';

    private const HEALTH = '/'.self::HEALTH_SOURCE.'/iu';

    /** The text, or null when it mentions a health topic. */
    public static function text(?string $v): ?string
    {
        return $v === null || $v === '' || preg_match(self::HEALTH, $v) ? null : $v;
    }

    public static function sectionAllowed(mixed $section): bool
    {
        return is_string($section) && in_array($section, self::SECTIONS, true);
    }

    /** Custom event parameters without section / button names that point to a condition. */
    public static function params(array $params): array
    {
        foreach (['section', 'button'] as $k) {
            if (isset($params[$k]) && ! self::sectionAllowed($params[$k])) {
                unset($params[$k]);
            }
        }

        return $params;
    }

    /** Page address without query string: campaign and ad names can mention a condition. fbclid is sent separately as fbc. */
    public static function url(string $url): string
    {
        return strtok($url, '?#') ?: $url;
    }
}
