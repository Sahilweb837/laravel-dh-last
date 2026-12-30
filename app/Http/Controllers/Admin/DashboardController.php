<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\GoogleReview;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_blogs' => Blog::count(),
            'published_blogs' => Blog::where('status', 'published')->count(),
            'draft_blogs' => Blog::where('status', 'draft')->count(),
            'total_views' => (int) Blog::sum('views'),
            'total_reviews' => GoogleReview::count(),
            'avg_rating' => number_format((float) (GoogleReview::active()->avg('rating') ?? 5), 1),
            'total_rooms' => Room::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'total_inquiries' => Inquiry::count(),
            'subscribers' => NewsletterSubscriber::where('is_active', true)->count(),
        ];

        $recentBlogs = Blog::latest('created_at')->take(5)->get();
        $recentInquiries = Inquiry::latest('created_at')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBlogs', 'recentInquiries'));
    }
}
