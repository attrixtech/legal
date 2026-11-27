<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $user = auth()->user();

        return view('settings.index', compact('settings', 'user'));
    }

    public function updateFirm(Request $request)
    {
        $validated = $request->validate([
            'advocate_name' => ['required', 'string', 'max:150'],
            'firm_name' => ['required', 'string', 'max:200'],
            'enrollment_number' => ['nullable', 'string', 'max:100'],
            'office_address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'website' => ['nullable', 'string', 'max:150'],
            'currency_symbol' => ['required', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:10'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'receipt_prefix' => ['required', 'string', 'max:20'],
            'receipt_footer_note' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048', 'mimes:png,jpg,jpeg,svg'],
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('firm_branding', 'public');
            Setting::set('firm_logo', $path, 'branding');
        }

        foreach ($validated as $key => $value) {
            if ($key !== 'logo') {
                Setting::set($key, $value, 'firm');
            }
        }

        ActivityLog::record('settings_updated', 'Firm and advocate profile settings updated');

        return back()->with('success', 'Firm profile & practice settings updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::record('password_changed', 'User password updated', $user);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($validated);

        ActivityLog::record('profile_updated', 'User profile information updated', $user);

        return back()->with('success', 'Personal profile updated successfully.');
    }
}
