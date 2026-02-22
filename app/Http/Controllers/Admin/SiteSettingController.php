<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    /**
     * Display all site settings grouped by group name.
     */
    public function index()
    {
        $settingsGroups = SiteSetting::all()->groupBy('group_name');

        return view('admin.site-settings.index', compact('settingsGroups'));
    }

    /**
     * Update site settings.
     */
    public function update(Request $request)
    {
        $settings = $request->input('settings', []);

        foreach ($settings as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }

        // Handle image file uploads
        $files = $request->file('settings_files', []);
        foreach ($files as $key => $file) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);
                }
                $path = $file->store('uploads/settings', 'public');
                $setting->update(['value' => $path]);
            }
        }

        Cache::forget('site_settings');

        return redirect()->route('admin.site-settings.index')->with('success', 'Site settings updated successfully.');
    }
}
