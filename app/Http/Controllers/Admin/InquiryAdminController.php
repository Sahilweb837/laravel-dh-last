<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $inquiries = Inquiry::query()
            ->when(in_array($status, ['new', 'read', 'replied', 'archived']), fn ($q) => $q->where('status', $status))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'status'));
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied,archived'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry->update($validated);
        return back()->with('success', 'Inquiry status updated.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();
        return back()->with('success', 'Inquiry deleted.');
    }

    public function subscribers(): View
    {
        $subscribers = NewsletterSubscriber::latest('created_at')->paginate(30);
        return view('admin.inquiries.subscribers', compact('subscribers'));
    }
}
