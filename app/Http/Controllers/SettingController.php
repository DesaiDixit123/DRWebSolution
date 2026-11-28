<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('Admin.Pages.Settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            'site_title', 'site_description', 'site_email', 'site_phone', 'site_address',
            'years_experience', 'projects_completed_override',
            'facebook_url', 'twitter_url', 'instagram_url', 'linkedin_url',
            'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption'
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
            }
        }

        // Handle Logo Upload separately
        if ($request->hasFile('site_logo')) {
            $currentLogo = Setting::where('key', 'site_logo')->value('value');
             if (!empty($currentLogo) && file_exists(public_path($currentLogo))) {
                @unlink(public_path($currentLogo));
            }
            
            $file = $request->file('site_logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('storage/settings');
             if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => 'storage/settings/' . $fileName]);
        }

        // Handle Favicon Upload separately if needed

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
