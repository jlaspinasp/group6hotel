<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings.edit', [
            'heroTitle' => Setting::get('hero_title', Setting::DEFAULT_TITLE),
            'heroSubtitle' => Setting::get('hero_subtitle', Setting::DEFAULT_SUBTITLE),
            'heroImage' => Setting::imageUrl('hero_image', 'images/hero.jpg'),
            'loginImage' => Setting::imageUrl('login_image', 'images/login.jpg'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'max:10240'],
            'login_image' => ['nullable', 'image', 'max:10240'],
        ]);

        Setting::put('hero_title', $data['hero_title']);
        Setting::put('hero_subtitle', $data['hero_subtitle']);

        foreach (['hero_image', 'login_image'] as $key) {
            $old = Setting::get($key);

            if ($request->hasFile($key)) {
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($key, $request->file($key)->store('site', 'public'));
            } elseif ($request->boolean('remove_' . $key)) {
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($key, null);
            }
        }

        return back()->with('success', 'Site settings saved.');
    }
}