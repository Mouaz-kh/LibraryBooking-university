<?php

namespace App\Services;

/**
 * Initial mock data used until the Laravel backend is pushed to the repo.
 * Books mirror maktabati_app_midterm/lib/services/mock_data_service.dart.
 * Array keys use the same snake_case names we expect from the backend API.
 */
class MockData
{
    public static function initial(): array
    {
        return [
            'books' => self::books(),
            'orders' => self::orders(),
            'notifications' => self::notifications(),
            'next_book_id' => 7,
            'next_order_id' => 9,
        ];
    }

    private static function books(): array
    {
        return [
            ['id' => 1, 'title' => 'البرمجة للمبتدئين', 'author' => 'أحمد خليل', 'category' => 'برمجة', 'price' => 5000, 'quantity' => 5, 'rating' => 4.8,
                'description' => 'دليل عملي ومبسط لفهم أساسيات البرمجة وحل المشكلات خطوة بخطوة بأسلوب سلس يناسب طلاب الجامعات.'],
            ['id' => 2, 'title' => 'أساسيات العلوم', 'author' => 'د. سامر العلي', 'category' => 'علوم', 'price' => 6500, 'quantity' => 3, 'rating' => 4.6,
                'description' => 'مرجع شامل يغطي المفاهيم العلمية الحديثة في الفيزياء والكيمياء بطريقة تفاعلية وأمثلة واقعية.'],
            ['id' => 3, 'title' => 'خوارزميات وهياكل بيانات', 'author' => 'م. طارق منصور', 'category' => 'برمجة', 'price' => 8000, 'quantity' => 4, 'rating' => 4.9,
                'description' => 'شرح معمّق لهياكل البيانات وتحليل الخوارزميات مع تطبيقات عملية بلغات البرمجة الحديثة.'],
            ['id' => 4, 'title' => 'ظل الريح', 'author' => 'كارلوس زافون', 'category' => 'روايات', 'price' => 4500, 'quantity' => 2, 'rating' => 4.7,
                'description' => 'رواية أدبية مشوّقة تدور أحداثها حول مقبرة الكتب المنسية وسر كتاب غامض يغيّر حياة بطلها.'],
            ['id' => 5, 'title' => 'تاريخ الحضارات', 'author' => 'د. ليلى حسن', 'category' => 'تاريخ', 'price' => 7000, 'quantity' => 3, 'rating' => 4.5,
                'description' => 'رحلة معرفية توثّق أبرز المحطات التاريخية وتطور العلوم والآداب عبر العصور.'],
            ['id' => 6, 'title' => 'تطوير تطبيقات الموبايل', 'author' => 'م. عمر الشامي', 'category' => 'برمجة', 'price' => 9000, 'quantity' => 6, 'rating' => 4.9,
                'description' => 'كتاب تطبيقي لبناء تطبيقات الهواتف الذكية باستخدام Flutter وهندسة البرمجيات النظيفة.'],
        ];
    }

    private static function orders(): array
    {
        // [id, borrower, phone, address, days ago, status, payment, items: [book_id, title, price, qty, borrow days]]
        $rows = [
            [1, 'محمد', '0912345678', 'دمشق - المزة', 1, 'preparing', 'unpaid', [[1, 'البرمجة للمبتدئين', 5000, 1, 7]]],
            [2, 'سارة أحمد', '0933111222', 'دمشق - البرامكة', 3, 'preparing', 'paid', [[3, 'خوارزميات وهياكل بيانات', 8000, 1, 14], [6, 'تطوير تطبيقات الموبايل', 9000, 1, 10]]],
            [3, 'خالد يوسف', '0944555666', 'دمشق - ركن الدين', 6, 'sent', 'paid', [[4, 'ظل الريح', 4500, 1, 7]]],
            [4, 'ليان حسن', '0955777888', 'ريف دمشق - جرمانا', 10, 'received', 'paid', [[2, 'أساسيات العلوم', 6500, 1, 21], [5, 'تاريخ الحضارات', 7000, 1, 21]]],
            [5, 'محمد', '0912345678', 'دمشق - المزة', 15, 'received', 'unpaid', [[6, 'تطوير تطبيقات الموبايل', 9000, 2, 14]]],
            [6, 'رنا العلي', '0966999000', 'دمشق - باب توما', 22, 'received', 'paid', [[1, 'البرمجة للمبتدئين', 5000, 1, 7], [3, 'خوارزميات وهياكل بيانات', 8000, 1, 7]]],
            [7, 'عمر سليمان', '0988222333', 'دمشق - الشعلان', 35, 'received', 'paid', [[5, 'تاريخ الحضارات', 7000, 1, 14]]],
            [8, 'سارة أحمد', '0933111222', 'دمشق - البرامكة', 50, 'received', 'paid', [[2, 'أساسيات العلوم', 6500, 1, 10]]],
        ];

        return array_map(function ($r) {
            $orderDate = now()->subDays($r[4])->setTime(10, 30);

            return [
                'id' => $r[0],
                'borrower_name' => $r[1],
                'borrower_phone' => $r[2],
                'address' => $r[3],
                'order_date' => $orderDate->toDateTimeString(),
                'status' => $r[5],
                'payment_status' => $r[6],
                // already-sent orders have had their stock deducted
                'stock_deducted' => $r[5] !== 'preparing',
                'items' => array_map(fn ($i) => [
                    'book_id' => $i[0],
                    'title' => $i[1],
                    'price' => $i[2],
                    'quantity' => $i[3],
                    'return_date' => $orderDate->copy()->addDays($i[4])->toDateString(),
                ], $r[7]),
            ];
        }, $rows);
    }

    private static function notifications(): array
    {
        return [
            ['id' => 1, 'order_id' => 1, 'borrower_name' => 'محمد', 'created_at' => now()->subDay()->toDateTimeString(), 'read' => false],
            ['id' => 2, 'order_id' => 2, 'borrower_name' => 'سارة أحمد', 'created_at' => now()->subDays(3)->toDateTimeString(), 'read' => true],
        ];
    }
}
