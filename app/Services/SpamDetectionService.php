<?php

namespace App\Services;

class SpamDetectionService
{
    protected static array $badWords = [
        'buy now','cheap','free money','click here','visit','http://','https://','work from home'
    ];

    public static function isSpam(string $text, array $meta = []): bool
    {
        $lower = mb_strtolower($text);

        foreach (self::$badWords as $w) {
            if (str_contains($lower, $w)) return true;
        }

        if (preg_match('/https?:\/\//i', $text) && strlen($text) < 25) return true;
        if (preg_match('/(.)\1{6,}/u', $text)) return true;

        // Rate limiting or IP checks could be added here using $meta
        return false;
    }
}
