<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\GoogleReview;
use App\Models\SeoSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductionDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        $catMap = [];
        foreach (['Wedding', 'Travel', 'Food', 'Events', 'Lifestyle'] as $name) {
            $cat = Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
            $catMap[strtolower($name)] = $cat->id;
        }

        // Remove old placeholder sample reviews so real production reviews shine cleanly
        GoogleReview::query()->whereIn('reviewer_name', [
            'Karan M.', 'Pooja S.', 'Ravi T.', 'Neha G.', 'Vikram J.'
        ])->delete();

        // 1. REAL PRODUCTION GOOGLE REVIEWS (6 Verified Guest Reviews)
        $realReviews = [
            [
                'reviewer_name' => 'Vishal Jamnwal',
                'reviewer_image' => 'uploads/reviews/1779268833_6a0d7ce12b429.png',
                'rating' => 5,
                'review_text' => 'Exceptional Experience at Dhauladhar Heights Resort, Dharamshala. As professional event organisers, we highly recommend this property for destination weddings, corporate events, conferences, and social gatherings. Nestled amidst the serene beauty of the Dhauladhar range, the resort offers breathtaking panoramic views, elegant infrastructure, spacious rooms, outstanding food quality, and highly cooperative staff.',
                'review_source' => 'Website',
                'review_date' => '2026-05-20',
                'guest_type' => 'Business | Family',
                'status' => true,
                'display_order' => 1,
            ],
            [
                'reviewer_name' => 'Rita Dadwal',
                'reviewer_image' => 'uploads/reviews/1779340921_6a0e967986ebc.png',
                'rating' => 5,
                'review_text' => "The wedding ceremony of our son Abheyjit with Sarah Hacking was held at the DHR on 21st Feb 2026. Our outstation guests and Bride's family from Canada stayed at DHR from 17th Feb to 25th Feb. The floral decorations against the mighty Dhauladhars created a breathtaking aura. The ambience and grandeur of Amaltas hall was very impressive, and the cuisine was awesome. Thank you team DHR led by Mr Nahariya.",
                'review_source' => 'Website',
                'review_date' => '2026-05-21',
                'guest_type' => 'Friends',
                'status' => true,
                'display_order' => 2,
            ],
            [
                'reviewer_name' => 'Abhishek',
                'reviewer_image' => 'uploads/reviews/1779340976_6a0e96b0b350f.png',
                'rating' => 5,
                'review_text' => 'We had a really lovely time here with our group of family friends. Everyone enjoyed the stay and the kids had best times. The food quality was consistently maintained with variety. The property is well maintained, surrounded by nature, with stunning snow mountains right in front. Staff was very friendly and always ready to help.',
                'review_source' => 'Website',
                'review_date' => '2026-05-21',
                'guest_type' => 'Holiday | Friends',
                'status' => true,
                'display_order' => 3,
            ],
            [
                'reviewer_name' => 'Riya Naryal',
                'reviewer_image' => 'uploads/reviews/1779341107_6a0e973364794.png',
                'rating' => 5,
                'review_text' => 'A special appreciation to the Housekeeping Team for their excellent work and attention to detail. The F&B Team was highly professional with delicious, fresh food served on time. The Sales Team ensured smooth coordination and guest handling. Overall, it was a perfect 5-star experience.',
                'review_source' => 'Website',
                'review_date' => '2026-05-21',
                'guest_type' => 'Holiday | Family',
                'status' => true,
                'display_order' => 4,
            ],
            [
                'reviewer_name' => 'Divya Gautam',
                'reviewer_image' => 'uploads/reviews/1779341196_6a0e978c4a05c.png',
                'rating' => 5,
                'review_text' => 'We had an absolutely wonderful stay at Dhauladhar Heights Resort. The room was spacious, comfortable, and very well maintained. At the reception, Ekta was extremely warm and helpful. A special thanks to Randhir, the manager, who went out of his way to ensure everything was perfect. Highly recommended!',
                'review_source' => 'Website',
                'review_date' => '2026-05-21',
                'guest_type' => 'Family',
                'status' => true,
                'display_order' => 5,
            ],
            [
                'reviewer_name' => 'Paramjeet Kaur',
                'reviewer_image' => 'uploads/reviews/1779341622_6a0e9936714df.png',
                'rating' => 5,
                'review_text' => "Had a wonderful stay at Dhauladhar Heights, Dharamshala! The ambiance was awesome and very relaxing. The kids' play area was a big plus. The sunset view with the majestic Dhauladhar mountains in the backdrop was breathtaking. Special thanks to Chef Sunny and his team for the delicious food.",
                'review_source' => 'Website',
                'review_date' => '2026-05-21',
                'guest_type' => 'Holiday | Friends',
                'status' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($realReviews as $rev) {
            GoogleReview::updateOrCreate(['reviewer_name' => $rev['reviewer_name']], $rev);
        }

        // Remove old placeholder sample blogs so only real production blogs appear
        Blog::query()->whereIn('slug', [
            'destination-wedding-in-dharamshala',
            'exploring-dharamshala-attractions',
            'luxury-accommodation-guide-dharamshala',
            'authentic-himachali-food-guide',
            'corporate-retreats-event-venues-dharamshala',
        ])->delete();

        // 2. REAL PRODUCTION BLOGS (with clean section-builder blocks & merged FAQ accordion!)
        $realBlogs = [
            [
                'title' => '5 Reasons to Choose Dharamshala for Your Destination Wedding',
                'slug' => '5-reasons-to-choose-dharamshala-for-your-destination-wedding',
                'category' => 'Wedding',
                'author' => 'DHR Editorial Team',
                'featured_image' => 'uploads/1797857460_6b2920b4d05e7.webp',
                'excerpt' => 'Discover 5 reasons why Dharamshala is the perfect destination for your dream wedding — breathtaking mountain views, pleasant weather, outdoor venues, easy connectivity, and 74+ rooms under one roof.',
                'meta_title' => '5 Reasons to Choose Dharamshala for Your Destination Wedding',
                'meta_description' => 'Thinking about a destination wedding in Dharamshala? Here are 5 real reasons couples love the hills—plus how Dhauladhar Heights Resort makes it effortless.',
                'meta_keywords' => 'Destination wedding in Dharamshala, wedding venues Himachal Pradesh, Dhauladhar Heights Resort wedding',
                'views' => 133,
                'published_at' => '2026-12-21 12:51:00',
                'content_format' => 'sections',
                'content' => '5 Reasons to Choose Dharamshala for Your Destination Wedding at Dhauladhar Heights Resort.',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'Introduction',
                        'content' => "If you have ever attended a typical city wedding in Delhi, Chandigarh, or Ludhiana, you already know how it goes. You spend an hour stuck in traffic, stand in line for ten minutes to click one photo on stage, grab dinner, and head home. Even the bride and groom barely get time to breathe, let alone talk to their own cousins. That is a big reason why so many couples are moving away from city banquet halls and planning a destination wedding in Dharamshala instead. You get two or three proper days with the people you actually care about, fresh mountain air, and a setting that feels like a mini-vacation for everyone. If you are comparing the best places for destination weddings in Himachal Pradesh and still shortlisting destination wedding venues in Himachal Pradesh, here are five very real reasons why Dharamshala makes so much sense.",
                    ],
                    [
                        'type' => 'text',
                        'heading' => '1. The Dhauladhar Mountains Do Half Your Décor Work',
                        'content' => "Most hill stations give you distant views of hills. In Dharamshala, the Dhauladhar range sits right behind the town—massive, dramatic, and snow-capped for much of the year. Add the surrounding tea gardens and pine trees, and you honestly do not need to spend a fortune on heavy artificial sets or oversized floral walls. When you tour wedding venues in Dharamshala and destination wedding venues near Dharamshala, you quickly realize that simple, tasteful décor works much better here. A clean mandap set against the mountains looks far better in person (and in your wedding album) than a crowded indoor stage. Plus, the natural morning and late-afternoon light in the hills is a gift for wedding photographers.",
                    ],
                    [
                        'type' => 'text',
                        'heading' => '2. The Weather Actually Lets You Enjoy Outdoor Functions',
                        'content' => "One of the best things about a mountain destination wedding in Dharamshala is that the climate is far more forgiving than deeper, higher-altitude hill stations. You don't have to worry about extreme freezes or sudden roadblocks during the main wedding months. From March to May and again from September to November, the days are sunny and pleasant. Guests can sit comfortably outside at outdoor wedding venues in Himachal Pradesh for a morning Haldi or a relaxed afternoon Mehendi without sweating through their outfits. And when the evening gets a bit crisp, shifting indoors for the Sangeet or cocktail night feels cozy rather than inconvenient—making a destination wedding in Himachal Pradesh genuinely enjoyable for guests of all ages.",
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'uploads/1797857976_6b2922b847222.webp',
                        'caption' => 'Panoramic Himalayan backdrop for destination weddings in Dharamshala',
                    ],
                    [
                        'type' => 'text',
                        'heading' => '3. Guests Can Actually Get Here Without Exhausting Travel',
                        'content' => "Among all destination wedding locations in North India, Dharamshala beats most other hill stations on pure convenience. If you have elderly grandparents or relatives flying in from other cities, a six-hour winding mountain drive is a dealbreaker. Dharamshala has its own airport—Kangra Airport (Gaggal)—just a short drive from the main town. For families driving in from Chandigarh, Punjab, Haryana, or Delhi NCR, the highways are smooth and straightforward. Your guests arrive fresh and ready to celebrate, not drained from a long journey.",
                    ],
                    [
                        'type' => 'text',
                        'heading' => '4. Your Wedding Doubles as a Holiday for Family and Friends',
                        'content' => "When people travel to Dharamshala for a wedding, they don't just show up for the pheras. They wake up to quiet mornings, drink Kangra tea on their balconies, and actually have time to catch up with relatives they haven't seen in years. Between functions, guests can take a walk, relax by the pool, or head out to explore nearby cafés and sights around wedding venues near McLeod Ganj. When you focus on thoughtful wedding planning in Dharamshala and prioritize comfortable wedding accommodation in Dharamshala, your celebration stops feeling like a formal obligation and becomes a trip your family will talk about for years.",
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'uploads/1797857976_6b2922b848eae.webp',
                        'caption' => 'Luxury wedding venue & hospitality at Dhauladhar Heights Resort',
                    ],
                    [
                        'type' => 'text',
                        'heading' => "5. You Don't Have to Compromise on Space at Dhauladhar Heights Resort",
                        'content' => "Here is the honest truth about most hill-station resorts: they look pretty in photos, but they are tough for Indian weddings. When you look at the real things to consider when booking a destination wedding resort—room count, indoor backup space, and parking—many mountain properties fall short. They only have 20 or 30 rooms, tiny indoor halls, and almost no parking, forcing you to split guests across three different hotels. Located on Tea Garden Road in Kunal Pathri, Dhauladhar Heights Resort solves those exact headaches, making it a practical, well-equipped wedding resort in Dharamshala:",
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'Why Couples Choose Dhauladhar Heights Resort',
                        'items' => [
                            "The Region’s Largest Banqueting & Events Facility: You get a genuinely large indoor banquet space for your Sangeet, musical nights, and reception. And if the mountain weather decides to surprise you with rain or chilly winds, your indoor backup plan is just as grand as your main plan.",
                            "Big Open-Air Landscaped Garden & Lawn: Expansive garden lawn gives you plenty of room for a sunlit Haldi, a lively Mehendi, a proper Baraat entry, and open-air pheras with the Dhauladhar Hills right behind you.",
                            "74+ Rooms & Suites Under One Roof: With Presidential Suites, Executive Suites, Executive Rooms, and Luxury Rooms, your whole family stays together. Elders can slip back to their rooms for an afternoon nap, and makeup artists don't waste time commuting between hotels.",
                            "Ample Parking for Approx. 135+ Vehicles: Secure, on-site parking for around 135+ vehicles means self-driving families and large Baraat convoys can pull in without any chaos.",
                            "Thoughtful Extras for Guests: In-house multicuisine dining, infinity-style swimming pool overlooking the mountains, dedicated Kids Zone, and high-speed Wi-Fi across the resort.",
                        ],
                    ],
                    [
                        'type' => 'faq',
                        'heading' => 'Frequently Asked Questions',
                        'items' => [
                            [
                                'question' => 'How to plan a destination wedding in Dharamshala without travel or room stress?',
                                'answer' => 'Start by locking in your dates 9 to 12 months early, choose a venue where all your guests can stay under one roof, and coordinate group pickups from Kangra Airport (Gaggal) or highway routes for guests driving from Delhi NCR, Chandigarh, Punjab, and Haryana.',
                            ],
                            [
                                'question' => 'Which months are best for a wedding in Dharamshala?',
                                'answer' => 'March to May and September to November are the most popular for pleasant daytime weather and clear mountain views. Winter works well too if you prefer cozy indoor celebrations and crisp mountain air.',
                            ],
                            [
                                'question' => 'How much does a destination wedding in Himachal Pradesh cost?',
                                'answer' => 'Wedding costs depend on your guest count, number of nights, season, room categories, menu choices, and décor scale. Ask your shortlisted resort for an itemized written quote covering room tariffs, per-plate meal rates, and venue terms.',
                            ],
                            [
                                'question' => 'How can we check dates and venue details at Dhauladhar Heights Resort?',
                                'answer' => 'Visit www.dhauladharheightsresort.com, write to reservation@dhauladharheightsresort.com, or call +91 80915-08200 / +91 70188-41900 to speak directly with the resort team.',
                            ],
                        ],
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'Ready to Plan Your Mountain Wedding?',
                        'content' => 'A good wedding isn\'t about how big the stage is—it is about how relaxed and happy everyone feels while celebrating with you. Get in touch with the team at Dhauladhar Heights Resort to see how our banquet halls, open-air lawn, and rooms fit your guest list.',
                    ],
                    [
                        'type' => 'cta',
                        'heading' => 'Book Your Destination Wedding in Dharamshala',
                        'body' => 'Speak directly with our wedding desk for availability, banquet packages, and room blocks.',
                        'phone' => '+918091508200',
                        'whatsapp' => '917018841900',
                    ],
                ],
            ],
            [
                'title' => 'Hosting a National Conference in Dharamshala: Where Important Conversations Meet Exceptional Hospitality',
                'slug' => 'national-conference-dhauladhar-heights-resort-dharamshala',
                'category' => 'Events',
                'author' => 'Admin User',
                'featured_image' => 'uploads/1795773937_6b0955f15951a.png',
                'excerpt' => 'Dhauladhar Heights Resort Dharamshala successfully hosted a National Conference with spacious event venues, comfortable arrangements, ample parking, and warm hospitality amidst the Dhauladhar Mountains.',
                'meta_title' => 'National Conference Venue in Dharamshala | Dhauladhar Heights Resort',
                'meta_description' => 'Dhauladhar Heights Resort Dharamshala successfully hosted a National Conference. Discover spacious venues, warm hospitality, and mountain views for your event.',
                'meta_keywords' => 'Conference Venue in Dharamshala, Corporate Event Venue in Himachal Pradesh, Conference Resort in Dharamshala',
                'views' => 302,
                'published_at' => '2026-11-27 09:59:20',
                'content_format' => 'sections',
                'content' => 'Dhauladhar Heights Resort Dharamshala hosted a successful National Conference amidst the scenic Dhauladhar Mountains.',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'Where Important Conversations Meet Exceptional Hospitality',
                        'content' => 'When professionals, thought leaders, and organizations come together for a national-level gathering, the setting plays a decisive role. Recently, Dhauladhar Heights Resort Dharamshala hosted a successful National Conference set against the calm, scenic backdrop of the Dhauladhar Mountains.',
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'Bringing People and Ideas Together',
                        'content' => 'At the heart of every successful conference is creating space for important conversations, fresh perspectives, and productive collaboration in a focused, distraction-free setting while every logistical detail works smoothly in the background.',
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'uploads/1795773892_6b0955c47a1c7.png',
                        'caption' => 'National Conference hosted inside the spacious banquet hall at Dhauladhar Heights Resort',
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'Highlights of the Conference',
                        'items' => [
                            'Spacious Event Venues comfortably accommodating conference setups and networking',
                            'Thoughtful, comfortable seating layouts and seamless event flow',
                            'Effortless access and ample on-site parking for delegates and organizers',
                            'Focused, productive atmosphere surrounded by crisp Himalayan mountain air',
                        ],
                    ],
                    [
                        'type' => 'image',
                        'image_url' => 'uploads/1795773892_6b0955c47b0b2.png',
                        'caption' => 'Delegates enjoying warm hospitality during the National Conference in Dharamshala',
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'A Premier Destination for Conferences and Corporate Events in Himachal Pradesh',
                        'content' => 'From business meetings and conferences in Dharamshala to corporate retreats, institutional seminars, and grand events, Dhauladhar Heights Resort offers the versatility, space, and service needed to host gatherings of varying scales with confidence.',
                    ],
                    [
                        'type' => 'cta',
                        'heading' => 'Plan Your Next Conference or Corporate Event with Us',
                        'body' => 'Tea Garden Road, Kunal Pathri, Dharamshala, Himachal Pradesh 176217',
                        'phone' => '+917018841900',
                        'whatsapp' => '917018841900',
                    ],
                ],
            ],
            [
                'title' => 'World Environment Day 2026: Dhauladhar Heights Resort Leads a Cleanliness Drive for a Greener Dharamshala',
                'slug' => 'world-environment-day-2026-dhauladhar-heights-resort-leads-a-cleanliness-drive-for-a-greener-dharamshala',
                'category' => 'Events',
                'author' => 'Admin User',
                'featured_image' => 'uploads/1780665365_6a22cc15a1357.jpg',
                'excerpt' => 'On World Environment Day 2026, the team at Dhauladhar Heights Resort conducted a cleanliness drive in the nearby Kunal Pathri area as part of its CSR initiative.',
                'meta_title' => 'World Environment Day 2026 Cleanliness Drive | Dhauladhar Heights Resort',
                'meta_description' => 'Dhauladhar Heights Resort marked World Environment Day with a cleanliness drive at Kunal Pathri, promoting sustainability and CSR values.',
                'meta_keywords' => 'WorldEnvironmentDay, CleanlinessDrive, SustainableTourism Dharamshala, CSRActivity',
                'views' => 1347,
                'published_at' => '2026-06-05 13:16:05',
                'content_format' => 'sections',
                'content' => 'World Environment Day 2026 cleanliness drive at Kunal Pathri led by Dhauladhar Heights Resort.',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'One Earth. One Chance. Let’s Protect It Together.',
                        'content' => 'Nestled amidst the breathtaking landscapes of Dharamshala and surrounded by the majestic Dhauladhar mountain range, Dhauladhar Heights Resort has always believed that true luxury goes hand in hand with environmental responsibility. On World Environment Day 2026, our team organized a cleanliness drive in the Kunal Pathri area.',
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'A Cleanliness Drive at Kunal Pathri',
                        'content' => 'Armed with gloves, waste collection bags, and a strong sense of responsibility, our team collected plastic waste, discarded wrappers, bottles, and litter from nearby roadsides and public spaces—spreading awareness that keeping our environment clean is everyone\'s responsibility.',
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'Promoting Sustainable Tourism in Dharamshala',
                        'items' => [
                            'Avoiding littering in natural areas',
                            'Reducing plastic usage',
                            'Respecting local Himalayan ecosystems',
                            'Supporting environmentally responsible businesses',
                            'Participating in community conservation efforts',
                        ],
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'Conclusion',
                        'content' => 'Through our cleanliness drive and ongoing CSR initiatives, Dhauladhar Heights Resort reaffirms its commitment to environmental stewardship, sustainable tourism, and community well-being. Together, let us work towards a cleaner, greener, and healthier future.',
                    ],
                ],
            ],
            [
                'title' => 'Explore Dharamshala: A Luxury Stay at Dhauladhar Heights Resort',
                'slug' => 'explore-dharamshala-a-luxury-stay-at-dhauladhar-heights-resort',
                'category' => 'Travel',
                'author' => 'Admin',
                'featured_image' => 'uploads/blogs/1774341056_69c24bc085f5d.jpg',
                'excerpt' => 'Discover Dharamshala with a perfect staycation—serene landscapes, spiritual charm, and Himalayan beauty paired with 74+ luxury rooms and tea garden views.',
                'meta_title' => 'Explore Dharamshala: A Luxury Stay at Dhauladhar Heights Resort',
                'meta_description' => 'Discover McLeod Ganj, Bhagsu Waterfall, HPCA Stadium, Kangra Tea Gardens, and Dal Lake while staying at Dhauladhar Heights Resort.',
                'meta_keywords' => 'luxury staycation Dharamshala, places to visit in Dharamshala, Dhauladhar Heights Resort',
                'views' => 1538,
                'published_at' => '2026-03-24 08:30:56',
                'content_format' => 'sections',
                'content' => 'Explore Dharamshala with a luxury staycation at Dhauladhar Heights Resort.',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'Your Luxury Base in the Heart of Dharamshala',
                        'content' => 'Nestled amidst lush tea gardens with breathtaking views of the Dhauladhar range, Dhauladhar Heights Resort is the perfect base to explore the region while enjoying refined comfort and warm hospitality.',
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'Must-Visit Places in Dharamshala',
                        'items' => [
                            'McLeod Ganj & Tsuglagkhang Complex',
                            'Bhagsunag Temple & Bhagsu Waterfall',
                            'HPCA Cricket Stadium',
                            'Kangra Tea Gardens',
                            'Dal Lake Dharamshala & Naddi View Point',
                            'Dharamshala Skyway Ropeway & War Memorial',
                        ],
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'Stay in Luxury at Dhauladhar Heights Resort',
                        'content' => 'Spread across 4 acres amidst tea gardens, the resort offers 74+ elegantly designed rooms and suites—truly "Elevating Hospitality in the Heart of the Himalayas."',
                    ],
                ],
            ],
            [
                'title' => 'Leading Above the Clouds: LIC All India Conference at Dhauladhar Heights, Dharamshala',
                'slug' => 'leading-above-the-clouds-lic-all-india-conference-at-dhauladhar-heights-dharamshala',
                'category' => 'Events',
                'author' => 'Admin',
                'featured_image' => 'uploads/blogs/1774338340_69c241240716f.jpg',
                'excerpt' => 'Set against the breathtaking backdrop of the Dhauladhar mountain range, LIC All India Meet—an inspiring blend of leadership, strategy, and serene luxury.',
                'meta_title' => 'LIC All India Conference at Dhauladhar Heights Resort Dharamshala',
                'meta_description' => 'See how Dhauladhar Heights Resort hosted the LIC All India Conference with the largest banqueting and conference facility in Dharamshala.',
                'meta_keywords' => 'corporate offsite Himachal Pradesh, luxury conference venue Dharamshala, LIC conference Dharamshala',
                'views' => 1250,
                'published_at' => '2026-03-24 07:45:40',
                'content_format' => 'sections',
                'content' => 'LIC All India Conference hosted at Dhauladhar Heights Resort, Dharamshala.',
                'sections' => [
                    [
                        'type' => 'text',
                        'heading' => 'Why Dharamshala is Emerging as a Corporate Conference Destination',
                        'content' => 'Dharamshala is rapidly becoming a preferred destination for corporate offsites in Himachal Pradesh, offering the perfect blend of productivity, luxury, and natural serenity. At Dhauladhar Heights Resort, organizations experience the largest banqueting and conference facility in the region.',
                    ],
                    [
                        'type' => 'features',
                        'heading' => 'The LIC All India Meet Experience',
                        'items' => [
                            'Well-curated meeting sessions in state-of-the-art banquet spaces',
                            'Engaging strategic discussions complemented by serene mountain views',
                            'Networking experiences in a calm and luxurious setting',
                            'Leisure moments amidst nature creating the ideal work-life balance',
                        ],
                    ],
                    [
                        'type' => 'text',
                        'heading' => 'Host Your Next Conference with Us',
                        'content' => 'If you are planning a luxury corporate conference in Dharamshala, Dhauladhar Heights Resort offers the perfect setting where professionalism meets the tranquility of the Himalayas.',
                    ],
                ],
            ],
        ];

        foreach ($realBlogs as $b) {
            Blog::updateOrCreate(
                ['slug' => $b['slug']],
                array_merge($b, [
                    'category_id' => $catMap[strtolower($b['category'])] ?? null,
                    'status' => 'published',
                ])
            );
        }

        // 3. Update Site / SEO settings with exact values from production dump
        SeoSetting::setValue('site_name', 'Dhauladhar Heights Resort', 'global', 'Site Name');
        SeoSetting::setValue('contact_email', 'reservation@dhauladharheightsresort.com', 'contact', 'Contact Email');
        SeoSetting::setValue('contact_phone', '+91 80915-08200', 'contact', 'Contact Phone');
        SeoSetting::setValue('contact_address', 'Tea Garden Road, Kunal Pathri, Dharamshala, Himachal Pradesh 176217', 'contact', 'Address');
    }
}
