<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Trip;
use Carbon\Carbon;

class DestinationsAndTripsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الوجهات السياحية - مصرية وسعودية وأجنبية
        $destinations = [
            // الوجهات المصرية
            [
                'name' => 'القاهرة',
                'description' => 'عاصمة مصر التاريخية، موطن الأهرامات وأبو الهول والمتحف المصري',
                'country' => 'مصر',
                'city' => 'القاهرة',
                'rating' => 4.5,
                'image' => 'images/trips/cairo_pyramids.jpg'
            ],
            [
                'name' => 'الأقصر',
                'description' => 'متحف مفتوح للحضارة الفرعونية، تضم معابد الكرنك ووادي الملوك',
                'country' => 'مصر',
                'city' => 'الأقصر',
                'rating' => 4.8,
                'image' => 'images/trips/luxor_temples.jpg'
            ],
            [
                'name' => 'شرم الشيخ',
                'description' => 'جنة الغوص في البحر الأحمر، شواطئ رملية ومياه صافية',
                'country' => 'مصر',
                'city' => 'شرم الشيخ',
                'rating' => 4.7,
                'image' => 'images/trips/sharm_diving.jpg'
            ],
            
            // الوجهات السعودية
            [
                'name' => 'الرياض',
                'description' => 'عاصمة المملكة العربية السعودية، مركز الأعمال والثقافة',
                'country' => 'السعودية',
                'city' => 'الرياض',
                'rating' => 4.4,
                'image' => 'images/trips/riyadh_city.jpg'
            ],
            [
                'name' => 'جدة',
                'description' => 'عروس البحر الأحمر، البلدة التاريخية وكورنيش جدة',
                'country' => 'السعودية',
                'city' => 'جدة',
                'rating' => 4.6,
                'image' => 'images/trips/jeddah_historic.jpg'
            ],
            [
                'name' => 'العلا',
                'description' => 'متحف مفتوح للتاريخ والطبيعة، مدائن صالح والحجر',
                'country' => 'السعودية',
                'city' => 'العلا',
                'rating' => 4.9,
                'image' => 'images/trips/alula_heritage.jpg'
            ],
            [
                'name' => 'أبها',
                'description' => 'عروس الجبال، مناخ معتدل وطبيعة خلابة',
                'country' => 'السعودية',
                'city' => 'أبها',
                'rating' => 4.5,
                'image' => 'images/trips/abha_mountains.jpg'
            ],
            
            // الوجهات الأجنبية
            [
                'name' => 'دبي',
                'description' => 'مدينة المستقبل، برج خليفة ونافورة دبي والتسوق الفاخر',
                'country' => 'الإمارات',
                'city' => 'دبي',
                'rating' => 4.8,
                'image' => 'dubai.jpg'
            ],
            [
                'name' => 'إسطنبول',
                'description' => 'ملتقى القارات، آيا صوفيا والمسجد الأزرق والبوسفور',
                'country' => 'تركيا',
                'city' => 'إسطنبول',
                'rating' => 4.7,
                'image' => 'istanbul.jpg'
            ],
            [
                'name' => 'باريس',
                'description' => 'مدينة النور، برج إيفل ومتحف اللوفر وقوس النصر',
                'country' => 'فرنسا',
                'city' => 'باريس',
                'rating' => 4.9,
                'image' => 'paris.jpg'
            ],
            [
                'name' => 'لندن',
                'description' => 'العاصمة البريطانية، بيج بن وعين لندن والمتحف البريطاني',
                'country' => 'بريطانيا',
                'city' => 'لندن',
                'rating' => 4.6,
                'image' => 'london.jpg'
            ],
            [
                'name' => 'بالي',
                'description' => 'جنة استوائية، شواطئ رملية ومعابد هندوسية وطبيعة خلابة',
                'country' => 'إندونيسيا',
                'city' => 'بالي',
                'rating' => 4.8,
                'image' => 'bali.jpg'
            ]
        ];

        foreach ($destinations as $destinationData) {
            $destination = Destination::create($destinationData);

            // إنشاء رحلات لكل وجهة
            $this->createTripsForDestination($destination);
        }
    }

    private function createTripsForDestination(Destination $destination)
    {
        $trips = [];
        
        switch ($destination->name) {
            // الرحلات المصرية
            case 'القاهرة':
                $trips = [
                    [
                        'title' => 'رحلة الأهرامات والمتحف المصري',
                        'description' => 'زيارة أهرامات الجيزة وأبو الهول والمتحف المصري مع مرشد سياحي متخصص',
                        'price' => 1500.00,
                        'duration' => 3,
                        'max_participants' => 25,
                        'image' => 'images/trips/cairo_pyramids.jpg'
                    ],
                    [
                        'title' => 'جولة القاهرة الإسلامية',
                        'description' => 'استكشاف مساجد وآثار القاهرة الإسلامية وخان الخليلي',
                        'price' => 800.00,
                        'duration' => 2,
                        'max_participants' => 20,
                        'image' => 'images/trips/islamic_cairo.jpg'
                    ]
                ];
                break;
                
            case 'الأقصر':
                $trips = [
                    [
                        'title' => 'رحلة معابد الأقصر ووادي الملوك',
                        'description' => 'زيارة معبد الكرنك ومعبد الأقصر ووادي الملوك مع جولة بالفلوكة',
                        'price' => 2200.00,
                        'duration' => 4,
                        'max_participants' => 30,
                        'image' => 'images/trips/luxor_temples.jpg'
                    ]
                ];
                break;
                
            case 'شرم الشيخ':
                $trips = [
                    [
                        'title' => 'رحلة الغوص في البحر الأحمر',
                        'description' => 'رحلة غوص لمدة 3 أيام مع تعلم الغوص للمبتدئين',
                        'price' => 3500.00,
                        'duration' => 5,
                        'max_participants' => 15,
                        'image' => 'images/trips/sharm_diving.jpg'
                    ]
                ];
                break;
                
            // الرحلات السعودية
            case 'الرياض':
                $trips = [
                    [
                        'title' => 'جولة الرياض التاريخية والحديثة',
                        'description' => 'زيارة المتحف الوطني وقصر المصمك وبرج المملكة ومركز الملك عبدالعزيز التاريخي',
                        'price' => 1800.00,
                        'duration' => 3,
                        'max_participants' => 20,
                        'image' => 'images/trips/riyadh_city.jpg'
                    ]
                ];
                break;
                
            case 'جدة':
                $trips = [
                    [
                        'title' => 'رحلة جدة التاريخية والكورنيش',
                        'description' => 'استكشاف البلدة التاريخية وكورنيش جدة ونافورة الملك فهد',
                        'price' => 1600.00,
                        'duration' => 2,
                        'max_participants' => 25,
                        'image' => 'images/trips/jeddah_historic.jpg'
                    ]
                ];
                break;
                
            case 'العلا':
                $trips = [
                    [
                        'title' => 'رحلة العلا ومدائن صالح',
                        'description' => 'استكشاف مدائن صالح والحجر وجبل الفيل مع مرشد أثري متخصص',
                        'price' => 4500.00,
                        'duration' => 4,
                        'max_participants' => 15,
                        'image' => 'alula_heritage.jpg'
                    ]
                ];
                break;
                
            case 'أبها':
                $trips = [
                    [
                        'title' => 'رحلة أبها وجبال السروات',
                        'description' => 'استكشاف مدينة أبها وقرية رجال ألمع وجبل السودة',
                        'price' => 2200.00,
                        'duration' => 3,
                        'max_participants' => 18,
                        'image' => 'abha_mountains.jpg'
                    ]
                ];
                break;
                
            // الرحلات الأجنبية
            case 'دبي':
                $trips = [
                    [
                        'title' => 'رحلة دبي الفاخرة',
                        'description' => 'زيارة برج خليفة ودبي مول وجزيرة النخلة مع إقامة فندقية فاخرة',
                        'price' => 8500.00,
                        'duration' => 5,
                        'max_participants' => 12,
                        'image' => 'dubai_luxury.jpg'
                    ],
                    [
                        'title' => 'سفاري الصحراء في دبي',
                        'description' => 'مغامرة في صحراء دبي مع العشاء البدوي والعروض التراثية',
                        'price' => 2500.00,
                        'duration' => 1,
                        'max_participants' => 20,
                        'image' => 'dubai_safari.jpg'
                    ]
                ];
                break;
                
            case 'إسطنبول':
                $trips = [
                    [
                        'title' => 'رحلة إسطنبول التاريخية',
                        'description' => 'زيارة آيا صوفيا والمسجد الأزرق وقصر توب كابي مع جولة بالبوسفور',
                        'price' => 6500.00,
                        'duration' => 6,
                        'max_participants' => 16,
                        'image' => 'istanbul_historic.jpg'
                    ]
                ];
                break;
                
            case 'باريس':
                $trips = [
                    [
                        'title' => 'رحلة باريس الرومانسية',
                        'description' => 'زيارة برج إيفل ومتحف اللوفر وقوس النصر مع جولة في نهر السين',
                        'price' => 12000.00,
                        'duration' => 7,
                        'max_participants' => 14,
                        'image' => 'paris_romantic.jpg'
                    ]
                ];
                break;
                
            case 'لندن':
                $trips = [
                    [
                        'title' => 'رحلة لندن الملكية',
                        'description' => 'زيارة قصر باكنغهام وبيج بن والمتحف البريطاني مع جولة في عين لندن',
                        'price' => 11500.00,
                        'duration' => 6,
                        'max_participants' => 12,
                        'image' => 'london_royal.jpg'
                    ]
                ];
                break;
                
            case 'بالي':
                $trips = [
                    [
                        'title' => 'رحلة بالي الاستوائية',
                        'description' => 'استكشاف معابد بالي والشواطئ الاستوائية مع جلسات السبا والاسترخاء',
                        'price' => 9500.00,
                        'duration' => 8,
                        'max_participants' => 10,
                        'image' => 'bali_tropical.jpg'
                    ]
                ];
                break;
        }

        foreach ($trips as $tripData) {
            Trip::create([
                'destination_id' => $destination->id,
                'title' => $tripData['title'],
                'description' => $tripData['description'],
                'price' => $tripData['price'],
                'duration' => $tripData['duration'],
                'start_date' => Carbon::now()->addDays(rand(7, 30)),
                'end_date' => Carbon::now()->addDays(rand(7, 30) + $tripData['duration']),
                'max_participants' => $tripData['max_participants'],
                'image' => $tripData['image'],
                'status' => 'active'
            ]);
        }
    }
}
