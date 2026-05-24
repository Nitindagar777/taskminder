<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\ActivityLogger;
use App\Models\User;

class SettingsController extends Controller
{
    /**
     * Display the settings edit form.
     */
    public function edit()
    {
        $user = Auth::user();

        // High quality list of timezones grouped by region
        $timezones = [
            'UTC' => [
                'UTC' => 'UTC (GMT+0)'
            ],
            'North America' => [
                'America/New_York' => 'New York (EST/EDT)',
                'America/Chicago' => 'Chicago (CST/CDT)',
                'America/Denver' => 'Denver (MST/MDT)',
                'America/Los_Angeles' => 'Los Angeles (PST/PDT)',
                'America/Toronto' => 'Toronto (EST/EDT)',
                'America/Vancouver' => 'Vancouver (PST/PDT)',
            ],
            'Europe' => [
                'Europe/London' => 'London (GMT/BST)',
                'Europe/Paris' => 'Paris (CET/CEST)',
                'Europe/Berlin' => 'Berlin (CET/CEST)',
                'Europe/Rome' => 'Rome (CET/CEST)',
                'Europe/Moscow' => 'Moscow (MSK)',
                'Europe/Kiev' => 'Kyiv (EET/EEST)',
            ],
            'Asia & Middle East' => [
                'Asia/Kolkata' => 'Kolkata (IST)',
                'Asia/Dubai' => 'Dubai (GST)',
                'Asia/Singapore' => 'Singapore (SGT)',
                'Asia/Tokyo' => 'Tokyo (JST)',
                'Asia/Seoul' => 'Seoul (KST)',
                'Asia/Shanghai' => 'Shanghai (CST)',
            ],
            'Oceania' => [
                'Australia/Sydney' => 'Sydney (AEST/AEDT)',
                'Australia/Melbourne' => 'Melbourne (AEST/AEDT)',
                'Pacific/Auckland' => 'Auckland (NZST/NZDT)',
            ]
        ];

        return view('profile.edit', compact('user', 'timezones'));
    }

    /**
     * Update the user settings.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($user->id)],
            'timezone' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'theme' => 'required|in:dark,light,system',
            'email_enabled' => 'boolean',
            'browser_enabled' => 'boolean',
            'quiet_hours' => 'boolean',
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
        ]);

        // Process avatar if present
        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        // Construct notification preferences JSON payload
        $prefs = [
            'theme' => $request->input('theme', 'dark'),
            'email' => $request->boolean('email_enabled'),
            'browser' => $request->boolean('browser_enabled'),
            'quiet_hours' => $request->boolean('quiet_hours'),
            'quiet_hours_start' => $request->input('quiet_hours_start'),
            'quiet_hours_end' => $request->input('quiet_hours_end'),
        ];

        $user->fill([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'timezone' => $request->input('timezone'),
            'avatar' => $avatarPath,
            'notification_preferences' => $prefs,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        ActivityLogger::log(
            $user->id,
            null,
            'settings_updated',
            "User profile and settings were updated.",
            ['timezone' => $user->timezone, 'avatar' => $avatarPath !== $user->avatar]
        );

        return redirect()->route('profile.edit')->with('success', 'Profile and settings updated successfully.');
    }
}
