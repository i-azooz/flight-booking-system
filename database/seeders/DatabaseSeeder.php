<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // إنشاء مستخدم مدير
        \App\Models\User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@sawah.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '123456789'
        ]);

        // إنشاء مستخدم عادي
        \App\Models\User::create([
            'name' => 'أحمد محمد',
            'email' => 'user@sawah.com',
            'password' => bcrypt('password'),
            'role' => 'member',
            'phone' => '987654321'
        ]);

        // إنشاء أماكن سياحية
        $destinations = [
            [
                'name' => 'برج خليفة',
                'description' => 'أطول مبنى في العالم يقع في دبي، الإمارات العربية المتحدة',
                'country' => 'الإمارات العربية المتحدة',
                'city' => 'دبي',
                'rating' => 4.8
            ],
            [
                'name' => 'الأهرامات',
                'description' => 'أهرامات الجيزة الشهيرة في مصر',
                'country' => 'مصر',
                'city' => 'الجيزة',
                'rating' => 4.7
            ],
            [
                'name' => 'المسجد الحرام',
                'description' => 'أقدس مكان في الإسلام يقع في مكة المكرمة',
                'country' => 'السعودية',
                'city' => 'مكة المكرمة',
                'rating' => 5.0
            ]
        ];

        foreach ($destinations as $destination) {
            \App\Models\Destination::create($destination);
        }

        // إنشاء رحلات
        $trips = [
            [
                'destination_id' => 1,
                'title' => 'رحلة دبي الساحرة',
                'description' => 'رحلة مميزة لاستكشاف دبي وأهم معالمها السياحية',
                'price' => 2500.00,
                'duration' => 5,
                'start_date' => '2025-09-01',
                'end_date' => '2025-09-05',
                'max_participants' => 20,
                'image' => 'images/burj_khalifa.png'
            ],
            [
                'destination_id' => 2,
                'title' => 'رحلة مصر التاريخية',
                'description' => 'استكشف تاريخ مصر العريق وزيارة الأهرامات',
                'price' => 1800.00,
                'duration' => 7,
                'start_date' => '2025-10-01',
                'end_date' => '2025-10-07',
                'max_participants' => 15,
                'image' => 'images/pyramids.png'
            ],
            [
                'destination_id' => 3,
                'title' => 'رحلة العمرة المباركة',
                'description' => 'رحلة روحانية لأداء العمرة في مكة المكرمة',
                'price' => 3200.00,
                'duration' => 10,
                'start_date' => '2025-11-01',
                'end_date' => '2025-11-10',
                'max_participants' => 30,
                'image' => 'images/kaaba.png'
            ]
        ];

        foreach ($trips as $trip) {
            \App\Models\Trip::create($trip);
        }

        // إنشاء توصيات
        $recommendations = [
            [
                'title' => 'أفضل وقت لزيارة دبي',
                'content' => 'أفضل وقت لزيارة دبي هو من نوفمبر إلى مارس حيث يكون الطقس معتدلاً ومناسباً للسياحة',
                'destination_id' => 1
            ],
            [
                'title' => 'نصائح للسفر إلى مصر',
                'content' => 'احرص على شرب المياه المعبأة وارتداء ملابس مناسبة للطقس الحار',
                'destination_id' => 2
            ]
        ];

        foreach ($recommendations as $recommendation) {
            \App\Models\Recommendation::create($recommendation);
        }
    }
}