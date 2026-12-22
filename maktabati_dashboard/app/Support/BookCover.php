<?php

namespace App\Support;

/** Same cover gradients and icons as widgets/book_card.dart in the mobile app. */
class BookCover
{
    private const STYLES = [
        'برمجة' => ['#16213E', '#0F3460', 'code'],
        'علوم' => ['#134E4A', '#0D9488', 'science'],
        'روايات' => ['#4C1D95', '#7C3AED', 'auto_stories'],
        'تاريخ' => ['#78350F', '#D97706', 'account_balance'],
    ];

    /** @return array{from: string, to: string, icon: string} */
    public static function for(string $category): array
    {
        [$from, $to, $icon] = self::STYLES[trim($category)] ?? ['#1E2952', '#FF6B4A', 'menu_book'];

        return compact('from', 'to', 'icon');
    }
}
