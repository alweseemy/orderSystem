<?php

namespace Database\Seeders;

use App\Core\Enums\ProductEnum;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title_en' => 'Wireless Bluetooth Headphones',
                'title_ar' => 'سماعات بلوتوث لاسلكية',
                'desc_en' => 'High-quality wireless headphones with noise cancellation and long battery life.',
                'desc_ar' => 'سماعات لاسلكية عالية الجودة مع خاصية إلغاء الضوضاء وعمر بطارية طويل.',
                'price' => 99.99,
                'old_price' => 129.99,
                'qty' => 50,
                'main_image' => 'https://cdn.pixabay.com/photo/2018/09/17/14/27/headphones-3683983_1280.jpg',
                'additional_images' => [
                    'https://cdn.pixabay.com/photo/2022/06/21/21/15/audio-7276511_1280.jpg',
                    'https://cdn.pixabay.com/photo/2022/10/06/21/49/headphones-7503631_1280.jpg',
                ],
                'sizes' => [
                    [
                        'title_en' => 'Small',
                        'title_ar' => 'صغير',
                        'qty' => 20,
                        'price' => 99.99,
                    ],
                    [
                        'title_en' => 'Medium',
                        'title_ar' => 'متوسط',
                        'qty' => 20,
                        'price' => 109.99,
                    ],
                    [
                        'title_en' => 'Large',
                        'title_ar' => 'كبير',
                        'qty' => 10,
                        'price' => 119.99,
                    ],
                ],
                'colors' => [
                    [
                        'title_en' => 'Black',
                        'title_ar' => 'أسود',
                        'color_code' => '#000000',
                    ],
                    [
                        'title_en' => 'White',
                        'title_ar' => 'أبيض',
                        'color_code' => '#FFFFFF',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Battery Life',
                        'title_ar' => 'عمر البطارية',
                        'description_en' => 'Up to 30 hours of continuous playback',
                        'description_ar' => 'حتى 30 ساعة من التشغيل المستمر',
                    ],
                    [
                        'title_en' => 'Connectivity',
                        'title_ar' => 'الاتصال',
                        'description_en' => 'Bluetooth 5.0 with NFC pairing',
                        'description_ar' => 'بلوتوث 5.0 مع الاقتران عبر NFC',
                    ],
                ],
            ],
            [
                'title_en' => 'Smart Watch Series 8',
                'title_ar' => 'ساعة ذكية الإصدار الثامن',
                'desc_en' => 'Modern smartwatch with heart rate monitoring, GPS, and water resistance.',
                'desc_ar' => 'ساعة ذكية حديثة مزودة بمستشعر نبضات القلب ونظام تحديد المواقع ومقاومة للماء.',
                'price' => 249.00,
                'old_price' => 299.00,
                'qty' => 40,
                'main_image' => 'https://cdn.pixabay.com/photo/2021/12/07/14/27/watch-6853385_1280.jpg',
                'additional_images' => [
                    'https://cdn.pixabay.com/photo/2023/10/07/14/24/smartwatch-8300238_1280.jpg',
                    'https://cdn.pixabay.com/photo/2021/12/07/14/27/watch-6853386_1280.jpg',
                ],
                'sizes' => [
                    [
                        'title_en' => '38mm',
                        'title_ar' => '38 ملم',
                        'qty' => 20,
                        'price' => 249.00,
                    ],
                    [
                        'title_en' => '42mm',
                        'title_ar' => '42 ملم',
                        'qty' => 20,
                        'price' => 279.00,
                    ],
                ],
                'colors' => [
                    [
                        'title_en' => 'Space Gray',
                        'title_ar' => 'رمادي فضائي',
                        'color_code' => '#8E8E93',
                    ],
                    [
                        'title_en' => 'Silver',
                        'title_ar' => 'فضي',
                        'color_code' => '#C7C7CC',
                    ],
                    [
                        'title_en' => 'Gold',
                        'title_ar' => 'ذهبي',
                        'color_code' => '#FFD700',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Water Resistance',
                        'title_ar' => 'مقاومة للماء',
                        'description_en' => 'Water resistant up to 50 meters',
                        'description_ar' => 'مقاومة للماء حتى 50 متر',
                    ],
                    [
                        'title_en' => 'Battery Life',
                        'title_ar' => 'عمر البطارية',
                        'description_en' => 'Up to 18 hours of battery life',
                        'description_ar' => 'حتى 18 ساعة من عمر البطارية',
                    ],
                ],
            ],
            [
                'title_en' => 'Gaming Laptop Pro 15',
                'title_ar' => 'لابتوب الألعاب برو 15',
                'desc_en' => 'Powerful gaming laptop with high-performance graphics and cooling system.',
                'desc_ar' => 'حاسوب محمول قوي للألعاب مزود برسومات عالية الأداء ونظام تبريد متطور.',
                'price' => 1299.00,
                'old_price' => 1499.00,
                'qty' => 20,
                'main_image' => 'https://cdn.pixabay.com/photo/2020/04/08/20/16/mac-pro-and-pro-display-xdr-5018763_1280.jpg',
                'additional_images' => [
                    'https://cdn.pixabay.com/photo/2017/08/10/18/25/home-2626039_960_720.jpg',
                    'https://cdn.pixabay.com/photo/2020/06/26/13/20/macbook-pro-5342709_1280.png',
                ],
                'sizes' => [
                    [
                        'title_en' => '15.6 inch',
                        'title_ar' => '15.6 بوصة',
                        'qty' => 10,
                        'price' => 1299.00,
                    ],
                    [
                        'title_en' => '17.3 inch',
                        'title_ar' => '17.3 بوصة',
                        'qty' => 10,
                        'price' => 1499.00,
                    ],
                ],
                'colors' => [
                    [
                        'title_en' => 'Black',
                        'title_ar' => 'أسود',
                        'color_code' => '#000000',
                    ],
                    [
                        'title_en' => 'Gray',
                        'title_ar' => 'رمادي',
                        'color_code' => '#808080',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Graphics Card',
                        'title_ar' => 'كارت الرسوميات',
                        'description_en' => 'NVIDIA RTX 3070 8GB',
                        'description_ar' => 'إنفيديا RTX 3070 8 جيجا',
                    ],
                    [
                        'title_en' => 'RAM',
                        'title_ar' => 'الذاكرة العشوائية',
                        'description_en' => '32GB DDR4 RAM',
                        'description_ar' => '32 جيجا ذاكرة عشوائية DDR4',
                    ],
                ],
            ],
            [
                'title_en' => 'Men Classic Leather Jacket',
                'title_ar' => 'جاكيت جلد رجالي كلاسيكي',
                'desc_en' => 'Stylish men\'s leather jacket made from genuine leather with modern fit.',
                'desc_ar' => 'جاكيت جلد أنيق للرجال مصنوع من الجلد الطبيعي بتصميم عصري.',
                'price' => 179.00,
                'old_price' => 199.00,
                'qty' => 30,
                'main_image' => 'https://cdn.pixabay.com/photo/2017/10/06/04/32/jacket-2821961_1280.jpg',
                'additional_images' => [
                    'https://cdn.pixabay.com/photo/2020/01/25/08/07/outdoors-4791955_1280.jpg',
                    'https://cdn.pixabay.com/photo/2016/11/29/01/34/man-1866572_1280.jpg',
                ],
                'sizes' => [
                    [
                        'title_en' => 'Small',
                        'title_ar' => 'صغير',
                        'qty' => 5,
                        'price' => 179.00,
                    ],
                    [
                        'title_en' => 'Medium',
                        'title_ar' => 'متوسط',
                        'qty' => 10,
                        'price' => 179.00,
                    ],
                    [
                        'title_en' => 'Large',
                        'title_ar' => 'كبير',
                        'qty' => 10,
                        'price' => 179.00,
                    ],
                    [
                        'title_en' => 'X-Large',
                        'title_ar' => 'كبير جداً',
                        'qty' => 5,
                        'price' => 189.00,
                    ],
                ],
                'colors' => [
                    [
                        'title_en' => 'Black',
                        'title_ar' => 'أسود',
                        'color_code' => '#000000',
                    ],
                    [
                        'title_en' => 'Brown',
                        'title_ar' => 'بني',
                        'color_code' => '#8B4513',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Material',
                        'title_ar' => 'المادة',
                        'description_en' => '100% Genuine Leather',
                        'description_ar' => 'جلد طبيعي 100%',
                    ],
                    [
                        'title_en' => 'Care Instructions',
                        'title_ar' => 'تعليمات العناية',
                        'description_en' => 'Dry clean only',
                        'description_ar' => 'تنظيف جاف فقط',
                    ],
                ],
            ],
            [
                'title_en' => 'Luxury Perfume for Women',
                'title_ar' => 'عطر فاخر للنساء',
                'desc_en' => 'Elegant fragrance with long-lasting floral notes, perfect for special occasions.',
                'desc_ar' => 'عطر أنيق بنفحات زهرية تدوم طويلاً، مثالي للمناسبات الخاصة.',
                'price' => 89.00,
                'old_price' => 110.00,
                'qty' => 60,
                'main_image' => 'https://cdn.pixabay.com/photo/2017/06/26/23/47/perfume-2445617_1280.jpg',
                'additional_images' => [
                    'https://cdn.pixabay.com/photo/2014/03/24/10/52/perfume-293865_1280.jpg',
                    'https://cdn.pixabay.com/photo/2023/01/11/12/36/perfume-7711552_1280.jpg',
                ],
                'sizes' => [
                    [
                        'title_en' => '30ml',
                        'title_ar' => '30 مل',
                        'qty' => 20,
                        'price' => 89.00,
                    ],
                    [
                        'title_en' => '50ml',
                        'title_ar' => '50 مل',
                        'qty' => 25,
                        'price' => 129.00,
                    ],
                    [
                        'title_en' => '100ml',
                        'title_ar' => '100 مل',
                        'qty' => 15,
                        'price' => 199.00,
                    ],
                ],
                'colors' => [
                    [
                        'title_en' => 'Floral',
                        'title_ar' => 'زهرية',
                        'color_code' => '#FFB6C1',
                    ],
                    [
                        'title_en' => 'Woody',
                        'title_ar' => 'خشبية',
                        'color_code' => '#8B4513',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Fragrance Notes',
                        'title_ar' => 'نوتات العطر',
                        'description_en' => 'Rose, Jasmine, Sandalwood',
                        'description_ar' => 'ورد، ياسمين، صندل',
                    ],
                    [
                        'title_en' => 'Longevity',
                        'title_ar' => 'الاستمرارية',
                        'description_en' => '8-12 hours lasting power',
                        'description_ar' => 'قوة استمرارية 8-12 ساعة',
                    ],
                ],
            ],
            [
                'title_en' => 'Digital Camera Lens 50mm',
                'title_ar' => 'عدسة كاميرا رقمية 50 ملم',
                'desc_en' => 'Professional camera lens with excellent image quality and fast autofocus.',
                'desc_ar' => 'عدسة كاميرا احترافية بجودة صورة ممتازة وتركيز تلقائي سريع.',
                'price' => 299.00,
                'old_price' => 349.00,
                'qty' => 25,
                'main_image' => 'https://images.pexels.com/photos/593324/pexels-photo-593324.jpeg',
                'additional_images' => [
                    'https://images.pexels.com/photos/403495/pexels-photo-403495.jpeg',
                    'https://images.pexels.com/photos/2229671/pexels-photo-2229671.jpeg',
                ],
                'attributes' => [
                    [
                        'title_en' => 'Focal Length',
                        'title_ar' => 'البعد البؤري',
                        'description_en' => '50mm fixed focal length',
                        'description_ar' => 'بعد بؤري ثابت 50 ملم',
                    ],
                    [
                        'title_en' => 'Aperture',
                        'title_ar' => 'فتحة العدسة',
                        'description_en' => 'f/1.8 maximum aperture',
                        'description_ar' => 'فتحة عدسة قصوى f/1.8',
                    ],
                ],
            ],
            [
                'title_en' => 'Wireless Mouse',
                'title_ar' => 'فأرة لاسلكية',
                'desc_en' => 'Ergonomic wireless mouse with precision tracking and long battery life.',
                'desc_ar' => 'فأرة لاسلكية مريحة مع تتبع دقيق وعمر بطارية طويل.',
                'price' => 29.99,
                'old_price' => 39.99,
                'qty' => 100,
                'main_image' => 'https://images.pexels.com/photos/34396238/pexels-photo-34396238.jpeg',
                'additional_images' => [
                    'https://images.pexels.com/photos/18441494/pexels-photo-18441494.jpeg',
                    'https://images.pexels.com/photos/7091923/pexels-photo-7091923.jpeg',
                ],
                'colors' => [
                    [
                        'title_en' => 'Black',
                        'title_ar' => 'أسود',
                        'color_code' => '#000000',
                    ],
                    [
                        'title_en' => 'White',
                        'title_ar' => 'أبيض',
                        'color_code' => '#FFFFFF',
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Connectivity',
                        'title_ar' => 'الاتصال',
                        'description_en' => 'USB receiver with 2.4GHz wireless',
                        'description_ar' => 'مستقبل USB مع لاسلكي 2.4 جيجا هرتز',
                    ],
                ],
            ],
            [
                'title_en' => 'Coffee Mug Set',
                'title_ar' => 'مجموعة أكواب قهوة',
                'desc_en' => 'Set of 4 ceramic coffee mugs with elegant design and comfortable grip.',
                'desc_ar' => 'مجموعة من 4 أكواب قهوة خزفية بتصميم أنيق وقبضة مريحة.',
                'price' => 24.99,
                'old_price' => 29.99,
                'qty' => 50,
                'main_image' => 'https://images.pexels.com/photos/16576804/pexels-photo-16576804.jpeg',
                'additional_images' => [
                    'https://images.pexels.com/photos/16545966/pexels-photo-16545966.jpeg',
                    'https://images.pexels.com/photos/16545933/pexels-photo-16545933.jpeg',
                ],
                'attributes' => [
                    [
                        'title_en' => 'Material',
                        'title_ar' => 'المادة',
                        'description_en' => 'High-quality ceramic',
                        'description_ar' => 'خزف عالي الجودة',
                    ],
                    [
                        'title_en' => 'Capacity',
                        'title_ar' => 'السعة',
                        'description_en' => '350ml per mug',
                        'description_ar' => '350 مل لكل كوب',
                    ],
                ],
            ],
            [
                'title_en' => 'Bluetooth Speaker',
                'title_ar' => 'مكبر صوت بلوتوث',
                'desc_en' => 'Portable Bluetooth speaker with 360-degree sound and waterproof design.',
                'desc_ar' => 'مكبر صوت بلوتوث محمول مع صوت 360 درجة وتصميم مقاوم للماء.',
                'price' => 79.99,
                'old_price' => 99.99,
                'qty' => 40,
                'main_image' => 'https://images.pexels.com/photos/1034653/pexels-photo-1034653.jpeg',
                'additional_images' => [
                    'https://images.pexels.com/photos/20802444/pexels-photo-20802444.jpeg',
                    'https://images.pexels.com/photos/1034651/pexels-photo-1034651.jpeg',
                ],
                'sizes' => [
                    [
                        'title_en' => 'Compact',
                        'title_ar' => 'مضغوط',
                        'qty' => 20,
                        'price' => 79.99,
                    ],
                    [
                        'title_en' => 'Large',
                        'title_ar' => 'كبير',
                        'qty' => 20,
                        'price' => 129.99,
                    ],
                ],
                'attributes' => [
                    [
                        'title_en' => 'Battery Life',
                        'title_ar' => 'عمر البطارية',
                        'description_en' => 'Up to 12 hours of playtime',
                        'description_ar' => 'حتى 12 ساعة من التشغيل',
                    ],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::inRandomOrder()->first();
            $subCategory = SubCategory::where('category_id', $category->id)->inRandomOrder()->first();

            // If product has sizes, set main qty to null
            $mainQty = isset($productData['sizes']) ? null : $productData['qty'];

            $product = Product::create([
                'title' => [
                    'en' => $productData['title_en'],
                    'ar' => $productData['title_ar'],
                ],
                'description' => [
                    'en' => $productData['desc_en'],
                    'ar' => $productData['desc_ar'],
                ],
                'price' => $productData['price'] * 10000,
                'old_price' => $productData['old_price'] * 10000,
                'qty' => $mainQty,
                'status' => 1,
                'category_id' => $category->id,
                'sub_category_id' => $subCategory?->id,
                'brand_id' => Brand::inRandomOrder()->first()->id,
                'best_offers' => fake()->boolean(),
                'new_arrival' => fake()->boolean(),
                'recommended' => fake()->boolean(),
                'most_selling' => fake()->boolean(),
                'video_url' => 'https://www.youtube.com/watch?v=03y1fMo2rcY',
            ]);

            $product->addMediaFromUrl($productData['main_image'])
                ->preservingOriginal()
                ->toMediaCollection(ProductEnum::MainImage->value);

            foreach ($productData['additional_images'] as $img) {
                $product->addMediaFromUrl($img)
                    ->preservingOriginal()
                    ->toMediaCollection(ProductEnum::AdditionalImage->value);
            }

            if (isset($productData['sizes'])) {
                foreach ($productData['sizes'] as $sizeData) {
                    ProductSize::create([
                        'product_id' => $product->id,
                        'title' => [
                            'en' => $sizeData['title_en'],
                            'ar' => $sizeData['title_ar'],
                        ],
                        'qty' => $sizeData['qty'],
                        'price' => $sizeData['price'] * 10000,
                        'sku' => 'SKU-'.Str::random(10),
                    ]);
                }
            }

            if (isset($productData['colors'])) {
                foreach ($productData['colors'] as $colorData) {
                    ProductColor::create([
                        'product_id' => $product->id,
                        'title' => [
                            'en' => $colorData['title_en'],
                            'ar' => $colorData['title_ar'],
                        ],
                        'color_code' => $colorData['color_code'],
                        'sku' => 'SKU-'.Str::random(10),
                    ]);
                }
            }

            if (isset($productData['attributes'])) {
                foreach ($productData['attributes'] as $attributeData) {
                    ProductAttribute::create([
                        'product_id' => $product->id,
                        'title' => [
                            'en' => $attributeData['title_en'],
                            'ar' => $attributeData['title_ar'],
                        ],
                        'description' => [
                            'en' => $attributeData['description_en'],
                            'ar' => $attributeData['description_ar'],
                        ],
                    ]);
                }
            }
        }
    }
}
