<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\GoogleReview;
use App\Models\Room;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Admin User (change password after first login!)
        User::updateOrCreate(
            ['email' => 'admin@dhauladharheightsresort.com'],
            [
                'name' => 'Resort Admin',
                'username' => 'admin',
                'password' => Hash::make('Admin@Dhauladhar2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Categories
        $categories = [
            ['name' => 'Wedding', 'description' => 'Destination wedding planning, decor, and celebrations in Dharamshala.'],
            ['name' => 'Travel', 'description' => 'Explore Dharamshala, McLeod Ganj, tea gardens, and Himalayan trails.'],
            ['name' => 'Lifestyle', 'description' => 'Luxury stays, wellness, and mountain living experiences.'],
            ['name' => 'Food', 'description' => 'Authentic Himachali cuisine, Kangri Dham, and multi-cuisine dining.'],
            ['name' => 'Events', 'description' => 'Corporate retreats, banquets, conferences, and resort initiatives.'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $model = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'seo_title' => "{$cat['name']} Blog — Dhauladhar Heights Resort Dharamshala",
                    'seo_description' => $cat['description'],
                ]
            );
            $catMap[$cat['name']] = $model->id;
        }

        // 3. Rooms & Suites
        $rooms = [
            [
                'name' => 'Executive Room',
                'slug' => 'executive-room',
                'short_title' => 'Executive Room with Modern Comforts',
                'room_count_label' => '40 ROOMS',
                'description' => 'A perfect blend of comfort and functionality, our Executive Rooms are ideal for business and leisure travelers. Enjoy modern interiors, premium amenities, and a relaxing atmosphere after a day exploring Dharamshala.',
                'card_image' => 'images/Executive room .jpg',
                'hero_image' => 'images/Executive room .jpg',
                'gallery' => ['images/Executive room .jpg', 'images/DSC00197-Edit-scaled.jpg'],
                'amenities' => ['Free High-Speed Wi-Fi', 'LED / Smart TV with cable channels', 'Wardrobe', 'Mountain / Garden View', 'Cubical Shower', 'Tea & Coffee Maker', '24/7 Room Service'],
                'price_per_night' => 5500,
                'max_guests' => 2,
                'bed_type' => 'King Bed',
                'size_sqft' => '320 sq ft',
                'view_type' => 'Mountain / Garden View',
                'meta_title' => 'Executive Room in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Book Executive Rooms in Dharamshala with modern comforts, mountain views, high-speed Wi-Fi, and luxury hospitality at Dhauladhar Heights Resort.',
                'meta_keywords' => 'Executive room Dharamshala, luxury resort room Dharamshala, Dhauladhar Heights rooms',
                'display_order' => 1,
            ],
            [
                'name' => 'Executive Suite',
                'slug' => 'executive-suite',
                'short_title' => 'Executive Suite with Spacious Living Area',
                'room_count_label' => '24 ROOMS',
                'description' => 'Designed for those who prefer extra space and luxury, the Executive Suite offers a separate living area, elegant décor, and scenic views, making your stay both comfortable and memorable.',
                'card_image' => 'images/executivesuite.jpg',
                'hero_image' => 'images/executivesuite2.jpg',
                'gallery' => ['images/executivesuite.jpg', 'images/executivesuite2.jpg'],
                'amenities' => ['Separate Living Area', 'Free High-Speed Wi-Fi', 'Smart LED TV', 'Panoramic Mountain Balcony', 'Mini Bar', 'Premium Toiletries', 'Cubical Shower'],
                'price_per_night' => 8500,
                'max_guests' => 3,
                'bed_type' => 'King Bed + Living Area',
                'size_sqft' => '520 sq ft',
                'view_type' => 'Dhauladhar Mountain View',
                'meta_title' => 'Executive Suite in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Spacious Executive Suites with separate living area and stunning Dhauladhar mountain views at Dhauladhar Heights Resort, Dharamshala.',
                'meta_keywords' => 'Executive suite Dharamshala, family suite Dharamshala, luxury suite Himachal',
                'display_order' => 2,
            ],
            [
                'name' => 'Presidential Suite',
                'slug' => 'presidential-suite',
                'short_title' => 'Presidential Suite Offering Ultimate Luxury Stay',
                'room_count_label' => '2 ROOMS',
                'description' => 'Experience the finest luxury in Dharamshala with our Presidential Suite. Featuring spacious living areas, premium furnishings, and unmatched comfort, it’s perfect for guests seeking an exclusive and indulgent stay.',
                'card_image' => 'images/presidentialmain.jpg',
                'hero_image' => 'images/presidentialmain.jpg',
                'gallery' => ['images/presidentialmain.jpg', 'images/DSC09631-scaled.jpg'],
                'amenities' => ['Grand Living & Dining Lounge', 'Private Mountain Balcony', 'King Poster Bed', 'High-Speed Wi-Fi', 'Smart TV', 'Luxury Bath Amenities', 'Dedicated Butler Service'],
                'price_per_night' => 16000,
                'max_guests' => 4,
                'bed_type' => 'Master King Suite',
                'size_sqft' => '950 sq ft',
                'view_type' => 'Panoramic Himalayan Peaks',
                'meta_title' => 'Presidential Suite in Dharamshala | Ultimate Luxury Stay',
                'meta_description' => 'Indulge in the finest Presidential Suite in Dharamshala with grand living space, panoramic Himalayan views, and five-star hospitality.',
                'meta_keywords' => 'Presidential suite Dharamshala, 5 star suite Dharamshala, honeymoon suite Dharamshala',
                'display_order' => 3,
            ],
            [
                'name' => 'Twin Bedded Room',
                'slug' => 'twin-bed',
                'short_title' => 'Twin Bedded Room for Comfortable Shared Stay',
                'room_count_label' => '4 ROOMS',
                'description' => 'Our Twin Bedded Rooms are ideal for friends or colleagues traveling together. With two comfortable beds, modern amenities, and a peaceful ambiance, these rooms ensure a restful stay.',
                'card_image' => 'images/DSC00821-HDR-2-1-scaled.jpg',
                'hero_image' => 'images/DSC00821-HDR-2-1-scaled.jpg',
                'gallery' => ['images/DSC00821-HDR-2-1-scaled.jpg'],
                'amenities' => ['Two Twin Beds', 'Free High-Speed Wi-Fi', 'Smart TV', 'Work Desk', 'Wardrobe', 'Mountain / Garden View', 'Cubical Shower'],
                'price_per_night' => 5800,
                'max_guests' => 2,
                'bed_type' => 'Twin Beds',
                'size_sqft' => '340 sq ft',
                'view_type' => 'Garden / Tea Garden View',
                'meta_title' => 'Twin Bedded Room in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Comfortable Twin Bedded Rooms in Dharamshala ideal for friends and corporate travelers at Dhauladhar Heights Resort.',
                'meta_keywords' => 'Twin bed room Dharamshala, corporate stay Dharamshala, group resort Dharamshala',
                'display_order' => 4,
            ],
            [
                'name' => 'Deluxe Room',
                'slug' => 'deluxe-room',
                'short_title' => 'Deluxe Room with Elegant Interior Design',
                'room_count_label' => '3 ROOMS',
                'description' => 'Relax in style in our Deluxe Rooms, thoughtfully designed with warm interiors and modern comforts. Perfect for couples and families, these rooms offer a cozy retreat with beautiful surroundings.',
                'card_image' => 'images/deluxemain.jpg',
                'hero_image' => 'images/deluxemain.jpg',
                'gallery' => ['images/deluxemain.jpg'],
                'amenities' => ['Plush Queen / King Bed', 'Free High-Speed Wi-Fi', 'Smart LED TV', 'Cozy Seating Corner', 'Wardrobe', 'Tea & Coffee Maker', 'Cubical Shower'],
                'price_per_night' => 4800,
                'max_guests' => 2,
                'bed_type' => 'King Bed',
                'size_sqft' => '290 sq ft',
                'view_type' => 'Tea Garden & Hills View',
                'meta_title' => 'Deluxe Room in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Cozy and elegant Deluxe Rooms in Dharamshala surrounded by tea gardens and Himalayan peaks at Dhauladhar Heights Resort.',
                'meta_keywords' => 'Deluxe room Dharamshala, couple stay Dharamshala, best resort near Kunal Pathri',
                'display_order' => 5,
            ],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['slug' => $room['slug']], $room);
        }

        // 4. Blogs (with rich section-builder JSON matching Resort-Dhauladhar)
        $blogs = [
            [
                'title' => 'Dream Destination Weddings in Dharamshala at Dhauladhar Heights',
                'slug' => 'destination-wedding-in-dharamshala',
                'category' => 'Wedding',
                'excerpt' => 'Exchange your vows surrounded by the majestic Dhauladhar mountains. Discover how our luxury resort makes your dream hill-station wedding unforgettable.',
                'content' => '<p>Planning a destination wedding in the serene hills of Himachal Pradesh? Dhauladhar Heights Resort offers breathtaking mountain vistas, exquisite banquet halls, open lawn venues, and five-star hospitality for your special day.</p><p>From royal outdoor mandaps overlooking tea gardens to customized catering and lavish guest suites, we turn every wedding celebration into a lifelong memory.</p>',
                'featured_image' => 'images/sangeet1.jpg',
                'meta_title' => 'Destination Wedding in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Plan your dream destination wedding in Dharamshala with panoramic Dhauladhar views, grand banquet hall (500+ guests), open lawns, and luxury stays.',
                'meta_keywords' => 'destination wedding Dharamshala, wedding resort Himachal, banquet hall Dharamshala, Dhauladhar Heights wedding',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'A Royal Himalayan Celebration Above the Clouds',
                        'level' => 'h2',
                        'content' => "Planning a destination wedding in the serene hills of Himachal Pradesh? Dhauladhar Heights Resort offers breathtaking mountain vistas, exquisite banquet halls, open lawn venues, and five-star hospitality for your special day.\n\nFrom royal outdoor mandaps overlooking tea gardens to customized catering and lavish guest suites, we turn every wedding celebration into a lifelong memory.",
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'images/hs.jpg',
                        'caption' => 'Panoramic Mandap Setup & Lawn Banquets Facing the Dhauladhar Peaks',
                        'layout' => 'full',
                    ],
                    [
                        'type' => 'gallery_2col',
                        'image_1' => 'images/bridalshowernew (1).jpg',
                        'caption_1' => 'Grand Sangeet & Indoor Banquet Hall',
                        'image_2' => 'images/Copy of IMG_3836 (1).jpg',
                        'caption_2' => 'Open-Air Lawn & Twilight Ceremonies',
                    ],
                    [
                        'type' => 'quote',
                        'quote' => 'Under the shadow of the eternal snow-capped Himalayas, every vow spoken at Dhauladhar Heights carries a timeless grace.',
                        'author' => 'Wedding Concierge, Dhauladhar Heights Resort',
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'Wedding Inclusions & Banquet Highlights',
                        'items' => [
                            'Grand Indoor Banquet Hall with 500+ guest capacity',
                            'Expansive landscaped outdoor lawn with tea-garden horizon views',
                            'Executive Rooms & Presidential Suites for bridal families and VIP guests',
                            'Customized multi-cuisine wedding feasts prepared by executive chefs',
                            'Dedicated on-site decor, lighting and event coordination team',
                            'Valet parking, high-speed Wi-Fi, and 24/7 guest hospitality',
                        ],
                    ],
                    [
                        'type' => 'faq',
                        'heading' => 'Destination Wedding FAQs',
                        'items' => [
                            [
                                'question' => 'What is the guest capacity for weddings at Dhauladhar Heights Resort?',
                                'answer' => 'Our banquet hall and adjoining open lawns comfortably host up to 800 guests, with comprehensive dining, stage setups, and buffet stations.',
                            ],
                            [
                                'question' => 'Can the resort arrange catering for traditional Himachali Dham and multi-cuisine menus?',
                                'answer' => 'Yes! Our executive culinary team specializes in authentic Kangri Dham, North Indian, Mughlai, Continental, and Pan-Asian menus with live food counters.',
                            ],
                        ],
                    ],
                    [
                        'type' => 'cta',
                        'heading' => 'Plan Your Dream Destination Wedding in Dharamshala',
                        'body' => 'Let our dedicated wedding planners coordinate your mandap, catering, guest stays, and photography backdrop.',
                        'phone' => '+917018841900',
                        'whatsapp' => '917018841900',
                    ],
                ],
                'content_format' => 'sections',
                'views' => 145,
                'published_at' => now(),
            ],
            [
                'title' => 'Exploring Dharamshala: Top Attractions and Hill Station Experiences',
                'slug' => 'exploring-dharamshala-attractions',
                'category' => 'Travel',
                'excerpt' => 'From Kangra valley tea gardens to McLeod Ganj monasteries, discover the top places to visit during your stay at Dhauladhar Heights Resort.',
                'content' => '<p>Dharamshala is a sanctuary of peace, natural beauty, and vibrant culture. Located at the foothills of the Dhauladhar ranges, it offers everything from tranquil forest walks to historic temples and Tibetan heritage.</p><p>Key highlights include McLeod Ganj, Bhagsu Waterfall, Kunal Pathri Temple, and panoramic tea garden trails right outside our resort doors.</p>',
                'featured_image' => 'images/aboutbanner - Copy.jpg',
                'meta_title' => 'Top Places to Visit in Dharamshala | Travel Guide',
                'meta_description' => 'Discover McLeod Ganj, Bhagsu Waterfall, Kunal Pathri Temple, and tea gardens around Dhauladhar Heights Resort in Dharamshala.',
                'meta_keywords' => 'places to visit in Dharamshala, Dharamshala travel guide, McLeod Ganj resort, Kunal Pathri tea gardens',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'Sanctuary of Tranquility & Himalayan Heritage',
                        'level' => 'h2',
                        'content' => "Dharamshala is a sanctuary of peace, natural beauty, and vibrant culture. Located at the foothills of the Dhauladhar ranges, it offers everything from tranquil forest walks to historic temples and Tibetan heritage.\n\nKey highlights include McLeod Ganj, Bhagsu Waterfall, Kunal Pathri Temple, and panoramic tea garden trails right outside our resort doors.",
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'images/DSC09631-scaled.jpg',
                        'caption' => 'Resort View and Mountain Slopes Overlooking Dharamshala',
                        'layout' => 'full',
                    ],
                    [
                        'type' => 'quote',
                        'quote' => 'Dharamshala is not just a place to visit—it is an experience that awakens the senses and restores the soul.',
                        'author' => 'Himachal Tourism Magazine',
                    ],
                ],
                'content_format' => 'sections',
                'views' => 98,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Luxury Accommodation Guide: Executive Suites & Presidential Living',
                'slug' => 'luxury-accommodation-guide-dharamshala',
                'category' => 'Lifestyle',
                'excerpt' => 'Experience ultimate luxury, mountain views, and modern comforts in our signature suites and executive rooms at Dhauladhar Heights.',
                'content' => '<p>Whether traveling for business or leisure, choosing the right room enhances your mountain getaway. Our resort features Executive Rooms, Executive Suites with separate living spaces, and exclusive Presidential Suites equipped with top-tier amenities, smart TVs, high-speed Wi-Fi, and private balconies facing the snow-capped peaks.</p>',
                'featured_image' => 'images/presidentialmain.jpg',
                'meta_title' => 'Luxury Rooms & Suites Guide | Dhauladhar Heights Resort',
                'meta_description' => 'Compare Executive Rooms, Executive Suites, Deluxe Rooms, Twin Bedded Rooms, and Presidential Suites in Dharamshala.',
                'meta_keywords' => 'luxury resort Dharamshala rooms, presidential suite Himachal, best stay in Dharamshala',
                'content_format' => 'html',
                'views' => 112,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Culinary Journey: Authentic Himachali & International Flavors',
                'slug' => 'authentic-himachali-food-guide',
                'category' => 'Food',
                'excerpt' => 'Indulge in delicious multi-cuisine dining, traditional Himachali specialties, and soothing teas served at our hill-view restaurant.',
                'content' => '<p>At Dhauladhar Heights Resort, dining is an extraordinary experience. Enjoy freshly prepared North Indian, Continental, and local Himachali delicacies crafted by our executive chefs using organic regional ingredients.</p>',
                'featured_image' => 'images/DSC09149-scaled.jpg',
                'meta_title' => 'Himachali Food & Multi-Cuisine Dining in Dharamshala',
                'meta_description' => 'Savor authentic Kangri Dham, North Indian, and Continental dishes at our mountain-view restaurant in Dharamshala.',
                'meta_keywords' => 'best restaurant Dharamshala, Himachali food, Kangri Dham, resort dining Dharamshala',
                'content_format' => 'html',
                'views' => 76,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Corporate Retreats & Event Venues in the Himalayas',
                'slug' => 'corporate-retreats-event-venues-dharamshala',
                'category' => 'Events',
                'excerpt' => 'Host high-impact corporate conferences, annual meets, and private celebrations in our versatile event venues with state-of-the-art facilities.',
                'content' => "<p>Combine business with nature's tranquility. Our resort provides spacious conference halls, high-speed connectivity, break-out zones, and curated team-building activities set against the backdrop of Dharamshala's mountain wilderness.</p>",
                'featured_image' => 'images/DSC09631-scaled.jpg',
                'meta_title' => 'Corporate Retreats & Event Venues in Dharamshala',
                'meta_description' => 'Plan corporate offsites, conferences, and celebrations at Dhauladhar Heights Resort event venues in Dharamshala.',
                'meta_keywords' => 'corporate retreat Dharamshala, conference hall Himachal, event venue Dharamshala',
                'content_format' => 'html',
                'views' => 64,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'World Environment Day 2026: Dhauladhar Heights Resort Leads a Cleanliness Drive for a Greener Dharamshala',
                'slug' => 'world-environment-day-2026-dhauladhar-heights-resort-leads-a-cleanliness-drive-for-a-greener-dharamshala',
                'category' => 'Events',
                'excerpt' => 'Celebrating World Environment Day 2026 with an inspiring eco-drive across Dharamshala and tea garden trails surrounding Dhauladhar Heights Resort.',
                'content' => '<p>In celebration of World Environment Day 2026, Dhauladhar Heights Resort organized a major eco-cleanliness drive and tree plantation campaign across Kangra valley tea gardens and local trail routes in Dharamshala.</p><p>Guests, resort team members, and local volunteers gathered to spread awareness on eco-tourism, plastic waste reduction, and preserving the serene Himalayan ecosystem for future generations.</p>',
                'featured_image' => 'images/DSC09631-scaled.jpg',
                'meta_title' => 'World Environment Day 2026 Eco-Drive | Dhauladhar Heights Resort',
                'meta_description' => 'See how Dhauladhar Heights Resort led a cleanliness and plantation drive in Dharamshala for World Environment Day 2026.',
                'meta_keywords' => 'eco tourism Dharamshala, World Environment Day 2026, Dhauladhar Heights Resort green drive',
                'content_format' => 'html',
                'views' => 184,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($blogs as $b) {
            Blog::updateOrCreate(
                ['slug' => $b['slug']],
                array_merge($b, [
                    'category_id' => $catMap[$b['category']] ?? null,
                    'author' => 'Admin',
                    'status' => 'published',
                ])
            );
        }

        // 5. Google Reviews
        $reviews = [
            ['reviewer_name' => 'Karan M.', 'rating' => 5, 'review_text' => 'The Resort has a great location and the rooms were very clean and spacious. It has an old English charm and the staff is very cooperative.', 'guest_type' => 'Holiday | Family', 'days' => 14, 'order' => 1],
            ['reviewer_name' => 'Pooja S.', 'rating' => 5, 'review_text' => 'Excellent location in the heart of Dharamshala with easy access to amenities. Warm and calm place to stay with beautiful views of the tea gardens.', 'guest_type' => 'Holiday | Couple', 'days' => 30, 'order' => 2],
            ['reviewer_name' => 'Ravi T.', 'rating' => 5, 'review_text' => 'Staff was courteous and the food was amazing, especially the butter chicken! Most of the food is Indian style and really yummy. Highly recommended.', 'guest_type' => 'Holiday | Friends', 'days' => 60, 'order' => 3],
            ['reviewer_name' => 'Neha G.', 'rating' => 5, 'review_text' => 'Resort Dhauladhar Dharamshala is one of the best accommodations when visiting Dharamshala. Situated near the market, very convenient and peaceful.', 'guest_type' => 'Business | Solo', 'days' => 90, 'order' => 4],
            ['reviewer_name' => 'Vikram J.', 'rating' => 5, 'review_text' => 'Overall I had a very good and pleasant stay. The Resort staff and services were all convenient, and the location near the tea gardens is perfect for a morning walk.', 'guest_type' => 'Holiday | Family', 'days' => 120, 'order' => 5],
        ];

        foreach ($reviews as $r) {
            GoogleReview::updateOrCreate(
                ['reviewer_name' => $r['reviewer_name']],
                [
                    'rating' => $r['rating'],
                    'review_text' => $r['review_text'],
                    'review_source' => 'Google',
                    'review_date' => now()->subDays($r['days'])->toDateString(),
                    'guest_type' => $r['guest_type'],
                    'status' => true,
                    'display_order' => $r['order'],
                ]
            );
        }

        // 6. SEO Settings
        $seoSettings = [
            ['key' => 'site_title', 'value' => 'Dhauladhar Heights Resort | Best Luxury Resort in Dharamshala Himachal Pradesh', 'group' => 'global', 'label' => 'Default Site Title'],
            ['key' => 'site_description', 'value' => 'Experience luxury at Dhauladhar Heights Resort in Dharamshala, Himachal Pradesh. Panoramic Dhauladhar mountain views, executive rooms, presidential suites, destination weddings, banquet halls, and authentic Himachali dining.', 'group' => 'global', 'label' => 'Default Meta Description'],
            ['key' => 'site_keywords', 'value' => 'Dhauladhar Heights Resort, best luxury resort in Dharamshala, destination wedding Dharamshala, resorts near Kunal Pathri, hotels in Dharamshala Himachal Pradesh, tea garden resort Dharamshala', 'group' => 'global', 'label' => 'Default Meta Keywords'],
            ['key' => 'og_image', 'value' => 'images/DSC09631-scaled.jpg', 'group' => 'global', 'label' => 'Default OG Share Image'],
            ['key' => 'google_verification', 'value' => '', 'group' => 'verification', 'label' => 'Google Search Console Meta Token'],
            ['key' => 'ga_measurement_id', 'value' => '', 'group' => 'analytics', 'label' => 'Google Analytics 4 ID (G-XXXXXXXXXX)'],
        ];

        foreach ($seoSettings as $s) {
            SeoSetting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
