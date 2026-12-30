<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoAdminController extends Controller
{
    public function index(): View
    {
        $settings = SeoSetting::orderBy('id')->get();
        return view('admin.seo.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach ($data['settings'] as $key => $value) {
            SeoSetting::setValue($key, $value);
        }

        return back()->with('success', 'SEO settings saved successfully!');
    }
}
