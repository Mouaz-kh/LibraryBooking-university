<?php

namespace App\Support;

/**
 * Cover gradient + Material icon for a category, same colors as
 * widgets/book_card.dart in the mobile app. Keyed by the category "icon"
 * value that the backend stores (code, book, landmark, brain, ...).
 */
class BookCover
{
    private const STYLES = [
        'code' => ['#16213E', '#0F3460', 'code'],
        'book' => ['#4C1D95', '#7C3AED', 'auto_stories'],
        'landmark' => ['#78350F', '#D97706', 'account_balance'],
        'brain' => ['#134E4A', '#0D9488', 'psychology'],
        'science' => ['#134E4A', '#0D9488', 'science'],
    ];

    /** @return array{from: string, to: string, icon: string} */
    public static function for(?string $icon): array
    {
        [$from, $to, $icon] = self::STYLES[trim((string) $icon)] ?? ['#1E2952', '#FF6B4A', 'menu_book'];

        return compact('from', 'to', 'icon');
    }
}
