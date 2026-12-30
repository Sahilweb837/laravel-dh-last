<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\GoogleReview;
use App\Models\Room;
use Illuminate\Support\Str;

class SeoHelper
{
    public static function resortSchema(): array
    {
        $reviewStats = null;
        try {
            $reviewStats = GoogleReview::active()
                ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 5) as avg_rating')
                ->first();
        } catch (\Throwable $e) {
            $reviewStats = null;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Resort',
            'name' => config('resort.name', 'Dhauladhar Heights Resort'),
            'description' => 'Luxury mountain resort in Dharamshala, Himachal Pradesh overlooking the majestic Dhauladhar ranges and Kangra Valley tea gardens. Executive rooms, presidential suites, destination weddings, banquet halls, and multi-cuisine dining.',
            'url' => url('/'),
            'telephone' => config('resort.phone_primary', '+91 80915-08200'),
            'email' => config('resort.email', 'reservation@dhauladharheightsresort.com'),
            'priceRange' => '₹₹₹',
            'starRating' => [
                '@type' => 'Rating',
                'ratingValue' => '4.8',
            ],
            'image' => [
                asset('images/DSC09631-scaled.jpg'),
                asset('images/presidentialmain.jpg'),
                asset('images/sangeet1.jpg'),
            ],
            'logo' => asset('images/dhr_logo_icon.png'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Tea Garden Road, Kunal Pathri',
                'addressLocality' => 'Dharamshala',
                'addressRegion' => 'Himachal Pradesh',
                'postalCode' => '176217',
                'addressCountry' => 'IN',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => config('resort.geo.lat', 32.2266),
                'longitude' => config('resort.geo.lng', 76.3144),
            ],
            'sameAs' => array_values(array_filter(config('resort.social', []))),
            'amenityFeature' => [
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Free High-Speed Wi-Fi', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Mountain View Balconies', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Destination Wedding Banquet Hall', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Open Lawn Event Venue', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Multi-Cuisine Restaurant', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Valet Parking', 'value' => true],
            ],
            'checkinTime' => '14:00',
            'checkoutTime' => '11:00',
        ];

        if ($reviewStats && $reviewStats->total > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $reviewStats->avg_rating, 1),
                'reviewCount' => (int) $reviewStats->total,
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }

        return $schema;
    }

    public static function blogSchema(Blog $blog): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $blog->meta_title ?: $blog->title,
            'description' => $blog->meta_description ?: Str::limit(strip_tags($blog->excerpt ?: $blog->content), 160),
            'image' => $blog->og_image ? asset($blog->og_image) : $blog->image_url,
            'author' => [
                '@type' => 'Person',
                'name' => $blog->author ?: 'Dhauladhar Heights Resort',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('resort.name', 'Dhauladhar Heights Resort'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/dhr_logo_icon.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $blog->canonical_url ?: $blog->url,
            ],
            'datePublished' => ($blog->published_at ?: $blog->created_at)?->toIso8601String(),
            'dateModified' => $blog->updated_at?->toIso8601String(),
            'articleSection' => $blog->category ?: 'General',
            'keywords' => $blog->meta_keywords ?: 'Dharamshala resort, Dhauladhar Heights Resort, luxury stay Himachal',
        ];
    }

    public static function roomSchema(Room $room): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'HotelRoom',
            'name' => $room->name . ' - ' . config('resort.name'),
            'description' => $room->meta_description ?: $room->description,
            'image' => $room->hero_image_url,
            'occupancy' => [
                '@type' => 'QuantitativeValue',
                'maxValue' => $room->max_guests ?: 2,
            ],
            'url' => $room->url,
        ];

        if ($room->price_per_night) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'priceCurrency' => 'INR',
                'price' => (string) $room->price_per_night,
                'availability' => 'https://schema.org/InStock',
                'url' => $room->booking_url ?: config('resort.booking_url'),
            ];
        }

        return $schema;
    }

    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        $pos = 1;
        foreach ($items as $name => $url) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $name,
                'item' => $url,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function faqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            if (empty($faq['question']) || empty($faq['answer'])) {
                continue;
            }
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }
}
