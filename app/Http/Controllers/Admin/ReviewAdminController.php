<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GoogleReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReviewAdminController extends Controller
{
    public function index(): View
    {
        $reviews = GoogleReview::orderBy('display_order')->latest('created_at')->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        return view('admin.reviews.form', ['review' => new GoogleReview(['rating' => 5, 'status' => true, 'review_source' => 'Google', 'review_date' => now()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateReview($request);
        if ($request->hasFile('reviewer_image')) {
            $data['reviewer_image'] = $this->uploadImage($request);
        }
        GoogleReview::create($data);
        return redirect()->route('admin.reviews.index')->with('success', 'Review added successfully!');
    }

    public function edit(GoogleReview $review): View
    {
        return view('admin.reviews.form', compact('review'));
    }

    public function update(Request $request, GoogleReview $review): RedirectResponse
    {
        $data = $this->validateReview($request);
        if ($request->hasFile('reviewer_image')) {
            $data['reviewer_image'] = $this->uploadImage($request);
        } else {
            unset($data['reviewer_image']);
        }
        $review->update($data);
        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully!');
    }

    public function destroy(GoogleReview $review): RedirectResponse
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted.');
    }

    protected function validateReview(Request $request): array
    {
        $data = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string', 'max:2000'],
            'review_source' => ['nullable', 'string', 'max:100'],
            'review_date' => ['nullable', 'date'],
            'guest_type' => ['nullable', 'string', 'max:100'],
            'display_order' => ['nullable', 'integer'],
            'status' => ['nullable', 'boolean'],
            'reviewer_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['status'] = $request->boolean('status', true);
        $data['review_source'] = $data['review_source'] ?: 'Google';
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        return $data;
    }

    protected function uploadImage(Request $request): string
    {
        $file = $request->file('reviewer_image');
        $dir = public_path('uploads/reviews');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return 'uploads/reviews/' . $name;
    }
}
