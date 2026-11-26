<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings');
    }

    public function update(Request $request)
    {
        $text = ['nullable', 'string', 'max:300'];
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:120'],
            'school_tagline' => ['nullable', 'string', 'max:150'],
            'school_npsn' => ['nullable', 'string', 'max:20'],
            'school_accreditation' => ['nullable', 'string', 'max:5'],
            'school_founded' => ['nullable', 'digits:4'],
            'school_address' => $text,
            'school_city' => ['nullable', 'string', 'max:80'],
            'school_phone' => ['nullable', 'string', 'max:40'],
            'school_whatsapp' => ['nullable', 'regex:/^[0-9]{8,16}$/'],
            'school_email' => ['nullable', 'email', 'max:120'],
            'headmaster_name' => ['nullable', 'string', 'max:120'],
            'headmaster_nip' => ['nullable', 'string', 'max:30'],
            'headmaster_greeting' => ['nullable', 'string', 'max:800'],
            'vision' => ['nullable', 'string', 'max:500'],
            'mission' => ['nullable', 'string', 'max:1500'],
            'running_text' => $text,
            'social_facebook' => ['nullable', 'url', 'max:200'],
            'social_instagram' => ['nullable', 'url', 'max:200'],
            'social_youtube' => ['nullable', 'url', 'max:200'],
            'map_embed' => ['nullable', 'url', 'max:600', 'starts_with:https://www.google.com/maps/embed,https://maps.google.com/maps/embed'],
            'per_page' => ['required', 'integer', 'min:5', 'max:100'],
            'ppdb_weight_rapor' => ['required', 'integer', 'min:0', 'max:100'],
            'ppdb_weight_test' => ['required', 'integer', 'min:0', 'max:100'],
            'ppdb_waitlist_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'ppdb_info' => ['nullable', 'string', 'max:500'],
            'library_loan_days' => ['required', 'integer', 'min:1', 'max:60'],
            'library_max_items' => ['required', 'integer', 'min:1', 'max:20'],
            'library_max_renew' => ['required', 'integer', 'min:0', 'max:10'],
            'library_fine_per_day' => ['required', 'integer', 'min:0', 'max:1000000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], ['map_embed.starts_with' => 'Gunakan tautan "Sematkan peta" (embed) dari Google Maps.'], [
            'school_name' => 'nama sekolah', 'school_whatsapp' => 'nomor WhatsApp', 'per_page' => 'baris per halaman',
        ]);
        if ((int) $data['ppdb_weight_rapor'] + (int) $data['ppdb_weight_test'] <= 0) {
            return back()->withInput()->withErrors(['ppdb_weight_rapor' => 'Jumlah bobot rapor dan tes harus lebih dari 0.']);
        }

        unset($data['logo']);
        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }
        Setting::put('ppdb_open', $request->boolean('ppdb_open') ? '1' : '0');
        Setting::put('ppdb_require_fee_verify', $request->boolean('ppdb_require_fee_verify') ? '1' : '0');

        if ($request->hasFile('logo')) {
            delete_upload(setting('logo'));
            Setting::put('logo', upload_image($request->file('logo'), 'branding'));
        } elseif ($request->boolean('remove_logo')) {
            delete_upload(setting('logo'));
            Setting::put('logo', null);
        }

        activity('update', 'Mengubah pengaturan sekolah');

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
