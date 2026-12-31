<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_subtitle' => ['required', 'string', 'max:200'],
            'footer_slogan' => ['required', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:500'],
            'hero_badge_text' => ['nullable', 'string', 'max:100'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'registration_banner_title' => ['required', 'string', 'max:255'],
            'registration_banner_description' => ['required', 'string', 'max:500'],
            'registration_banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'google_form_url' => ['nullable', 'url', 'max:500'],
            'office_address' => ['required', 'string', 'max:500'],
            'whatsapp_number' => ['required', 'string', 'max:50'],
            'service_hours' => ['required', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'map_embed_url' => ['nullable', 'url', 'max:1000'],
            'social_instagram' => ['nullable', 'url', 'max:300'],
            'social_tiktok' => ['nullable', 'url', 'max:300'],
            'social_facebook' => ['nullable', 'url', 'max:300'],
        ]);

        $textKeys = [
            'site_name', 'site_subtitle', 'footer_slogan',
            'hero_title', 'hero_description', 'hero_badge_text',
            'registration_banner_title', 'registration_banner_description', 'google_form_url',
            'office_address', 'whatsapp_number', 'service_hours', 'contact_email', 'map_embed_url',
            'social_instagram', 'social_tiktok', 'social_facebook',
        ];

        foreach ($textKeys as $key) {
            Setting::setValue($key, $validated[$key] ?? null);
        }

        if ($request->boolean('reset_hero_image')) {
            $oldHero = Setting::getValue('hero_image');
            if ($oldHero && ! str_starts_with($oldHero, 'images/')) {
                Storage::disk('public')->delete($oldHero);
            }
            Setting::setValue('hero_image', 'images/jembatan-muara-sabak.jpg');
        } elseif ($request->hasFile('hero_image')) {
            $oldHero = Setting::getValue('hero_image');
            if ($oldHero && ! str_starts_with($oldHero, 'images/')) {
                Storage::disk('public')->delete($oldHero);
            }
            $path = $request->file('hero_image')->store('settings', 'public');
            Setting::setValue('hero_image', $path);
        }

        if ($request->boolean('remove_registration_banner_image')) {
            $oldBanner = Setting::getValue('registration_banner_image');
            if ($oldBanner && ! str_starts_with($oldBanner, 'images/')) {
                Storage::disk('public')->delete($oldBanner);
            }
            Setting::setValue('registration_banner_image', null);
        } elseif ($request->hasFile('registration_banner_image')) {
            $oldBanner = Setting::getValue('registration_banner_image');
            if ($oldBanner && ! str_starts_with($oldBanner, 'images/')) {
                Storage::disk('public')->delete($oldBanner);
            }
            $path = $request->file('registration_banner_image')->store('settings', 'public');
            Setting::setValue('registration_banner_image', $path);
        }

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan website berhasil disimpan.');
    }
}
