<?php

namespace App\Http\Controllers;

use App\Mail\InquiryAdminNotification;
use App\Mail\InquiryGuestConfirmation;
use App\Mail\NewsletterWelcome;
use App\Models\Blog;
use App\Models\GoogleReview;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $latestBlogs = Blog::published()->latest('published_at')->latest('id')->take(3)->get();
        $rooms = Room::active()->orderBy('display_order')->take(5)->get();
        $reviews = GoogleReview::active()->orderBy('display_order')->latest('review_date')->take(6)->get();
        $reviewStats = GoogleReview::active()
            ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 5) as avg_rating')
            ->first();

        return view('pages.home', compact('latestBlogs', 'rooms', 'reviews', 'reviewStats'));
    }

    public function about(): View
    {
        $reviews = GoogleReview::active()->orderBy('display_order')->latest('review_date')->take(6)->get();
        $latestBlogs = Blog::published()->latest('published_at')->latest('id')->take(3)->get();
        return view('pages.about', compact('reviews', 'latestBlogs'));
    }

    public function rooms(): View
    {
        $rooms = Room::active()->orderBy('display_order')->get();
        return view('pages.rooms', compact('rooms'));
    }

    public function roomDetail(string $slug): View
    {
        $room = Room::active()->where('slug', $slug)->firstOrFail();
        $allRooms = Room::active()->orderBy('display_order')->get();
        return view('pages.room-detail', compact('room', 'allRooms'));
    }

    public function destinationWedding(): View
    {
        $weddingBlogs = Blog::published()->latest('published_at')->latest('id')->take(3)->get();
        return view('pages.destination-wedding', compact('weddingBlogs'));
    }

    public function events(): View
    {
        $latestBlogs = Blog::published()->latest('published_at')->latest('id')->take(3)->get();
        return view('pages.events', compact('latestBlogs'));
    }

    public function gallery(): View
    {
        $images = [
            ['src' => 'images/DSC09631-scaled.jpg', 'alt' => 'Dhauladhar Heights Resort panoramic exterior view in Dharamshala', 'cat' => 'resort'],
            ['src' => 'images/aboutbanner - Copy.jpg', 'alt' => 'Dhauladhar Heights Resort reception and Himalayan facade', 'cat' => 'resort'],
            ['src' => 'images/presidentialmain.jpg', 'alt' => 'Presidential Suite luxury bedroom in Dharamshala', 'cat' => 'rooms'],
            ['src' => 'images/executivesuite.jpg', 'alt' => 'Executive Suite spacious living area', 'cat' => 'rooms'],
            ['src' => 'images/Executive room .jpg', 'alt' => 'Executive Room modern comforts', 'cat' => 'rooms'],
            ['src' => 'images/deluxemain.jpg', 'alt' => 'Deluxe Room elegant interior', 'cat' => 'rooms'],
            ['src' => 'images/DSC00821-HDR-2-1-scaled.jpg', 'alt' => 'Twin Bedded Room overlooking tea gardens', 'cat' => 'rooms'],
            ['src' => 'images/sangeet1.jpg', 'alt' => 'Grand Sangeet celebration at Dhauladhar Heights Resort', 'cat' => 'weddings'],
            ['src' => 'images/hs.jpg', 'alt' => 'Destination wedding mandap setup in Dharamshala', 'cat' => 'weddings'],
            ['src' => 'images/bridalshowernew (1).jpg', 'alt' => 'Bridal shower and wedding banquet setup', 'cat' => 'weddings'],
            ['src' => 'images/Copy of IMG_3836 (1).jpg', 'alt' => 'Outdoor twilight lawn ceremony in Dharamshala', 'cat' => 'weddings'],
            ['src' => 'images/DSC09149-scaled.jpg', 'alt' => 'Multi-cuisine restaurant dining at Dhauladhar Heights', 'cat' => 'dining'],
        ];

        return view('pages.gallery', compact('images'));
    }

    public function contact(): View
    {
        $rooms = Room::active()->orderBy('display_order')->get(['id', 'name', 'slug']);
        return view('pages.contact', compact('rooms'));
    }

    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    public function submitInquiry(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:contact,booking,wedding,event'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
            'check_in' => ['nullable', 'date'],
            'check_out' => ['nullable', 'date', 'after_or_equal:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'room_type' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
        ]);

        $validated['type'] = $validated['type'] ?? 'contact';
        $validated['ip_address'] = $request->ip();

        $inquiry = Inquiry::create($validated);

        try {
            $adminEmail = config('resort.email', 'reservation@dhauladharheightsresort.com');
            Mail::to($adminEmail)->send(new InquiryAdminNotification($inquiry));
            Mail::to($inquiry->email)->send(new InquiryGuestConfirmation($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Inquiry email could not be sent: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your inquiry has been received. Our team will contact you shortly.',
            ]);
        }

        return back()->with('success', 'Thank you! Your inquiry has been received. Our team will contact you shortly.');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:180'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($validated['email'])],
            ['is_active' => true, 'ip_address' => $request->ip()]
        );

        if ($subscriber->wasRecentlyCreated) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterWelcome($subscriber->email));
            } catch (\Throwable $e) {
                Log::warning('Newsletter welcome email failed: ' . $e->getMessage());
            }
        }

        $message = $subscriber->wasRecentlyCreated
            ? 'Thank you for subscribing to Dhauladhar Heights Resort!'
            : 'You are already subscribed to our newsletter.';

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('newsletter_success', $message);
    }

    public function sitemap(): Response
    {
        $rooms = Room::active()->get();
        $blogs = Blog::published()->latest('updated_at')->get();

        $xml = view('seo.sitemap', compact('rooms', 'blogs'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            '',
            "Sitemap: {$sitemapUrl}",
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
