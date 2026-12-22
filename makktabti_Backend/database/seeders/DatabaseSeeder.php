<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. حساب صاحب المكتبة (Admin)
        User::create([
            'name' => 'صاحب المكتبة',
            'phone' => '0999999999',
            'email' => 'admin@library.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'address' => 'دمشق - البرامكة - جانب الجامعة',
            'locale' => 'ar',
        ]);

        // 2. حساب مستخدم مستعير للتجربة (User)
        User::create([
            'name' => 'أحمد المحمد',
            'phone' => '0988888888',
            'email' => 'user@library.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'address' => 'دمشق - المزة - أوتوستراد',
            'locale' => 'ar',
        ]);
        // رصيد ترحيبي في محفظة المستخدم التجريبي
        $borrower = User::where('phone', '0988888888')->first();
        $borrower->forceFill(['wallet_balance' => 20000])->save();
        $borrower->walletTransactions()->create(['type' => 'deposit', 'amount' => 20000, 'note' => 'رصيد ترحيبي']);

        // 3. التصنيفات
        $programming = Category::create([
            'name_ar' => 'البرمجة وعلوم الحاسوب',
            'name_en' => 'Programming & Computer Science',
            'icon' => 'code',
        ]);

        $novels = Category::create([
            'name_ar' => 'الروايات والأدب',
            'name_en' => 'Novels & Literature',
            'icon' => 'book',
        ]);

        $history = Category::create([
            'name_ar' => 'التاريخ والحضارات',
            'name_en' => 'History & Civilizations',
            'icon' => 'landmark',
        ]);

        $selfDev = Category::create([
            'name_ar' => 'تطوير الذات',
            'name_en' => 'Self Development',
            'icon' => 'brain',
        ]);

        // 4. الكتب
        Book::create([
            'category_id' => $programming->id,
            'title_ar' => 'الكود النظيف',
            'title_en' => 'Clean Code',
            'author_ar' => 'روبرت مارتن',
            'author_en' => 'Robert C. Martin',
            'description_ar' => 'دليل عملي لكتابة برمجيات قابلة للصيانة وعالية الجودة.',
            'description_en' => 'A Handbook of Agile Software Craftsmanship.',
            'available_quantity' => 10,
            'price' => 15000,
        ]);

        Book::create([
            'category_id' => $programming->id,
            'title_ar' => 'مقدمة في الخوارزميات',
            'title_en' => 'Introduction to Algorithms',
            'author_ar' => 'توماس كورمن',
            'author_en' => 'Thomas H. Cormen',
            'description_ar' => 'المرجع الشامل لتصميم وتحليل الخوارزميات وهياكل البيانات.',
            'description_en' => 'Comprehensive textbook covering a broad range of algorithms.',
            'available_quantity' => 7,
            'price' => 20000,
        ]);

        Book::create([
            'category_id' => $novels->id,
            'title_ar' => 'البؤساء',
            'title_en' => 'Les Misérables',
            'author_ar' => 'فيكتور هوغو',
            'author_en' => 'Victor Hugo',
            'description_ar' => 'ملحمة أدبية إنسانية تدور أحداثها في فرنسا في القرن التاسع عشر.',
            'description_en' => 'French historical novel examining justice and redemption.',
            'available_quantity' => 12,
            'price' => 12000,
        ]);

        Book::create([
            'category_id' => $history->id,
            'title_ar' => 'مقدمة ابن خلدون',
            'title_en' => 'The Muqaddimah',
            'author_ar' => 'ابن خلدون',
            'author_en' => 'Ibn Khaldun',
            'description_ar' => 'الكتاب المؤسس لعلم الاجتماع وفلسفة التاريخ والعمران البشري.',
            'description_en' => 'Foundational work on sociology and philosophy of history.',
            'available_quantity' => 5,
            'price' => 18000,
        ]);

        Book::create([
            'category_id' => $selfDev->id,
            'title_ar' => 'العادات الذرية',
            'title_en' => 'Atomic Habits',
            'author_ar' => 'جيمس كلير',
            'author_en' => 'James Clear',
            'description_ar' => 'طريقة سهلة ومثبتة لبناء عادات جيدة والتخلص من العادات السيئة.',
            'description_en' => 'An Easy & Proven Way to Build Good Habits & Break Bad Ones.',
            'available_quantity' => 15,
            'price' => 14000,
        ]);
    }
}