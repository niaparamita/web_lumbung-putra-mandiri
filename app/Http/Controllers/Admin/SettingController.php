<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\BusinessHours;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $groups = collect(Setting::FIELDS)->groupBy(fn ($f) => $f[2], preserveKeys: true);

        return view('admin.settings', ['groups' => $groups, 'values' => Setting::allValues()]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (Setting::FIELDS as $key => [$label, $type]) {
            $rules[$key] = ['nullable', 'string', $type === 'textarea' ? 'max:5000' : 'max:500'];
        }
        $rules['email'][] = 'email';
        $rules['maps_url'][] = 'url:https';
        $rules['maps_embed_url'][] = 'url:https';
        $rules['whatsapp'][] = 'regex:/^62[0-9]{8,13}$/';
        $rules['whatsapp_2'][] = 'regex:/^62[0-9]{8,13}$/';
        foreach (['hours_weekday', 'hours_saturday', 'hours_sunday'] as $key) {
            $rules[$key][] = 'regex:'.BusinessHours::PATTERN;
        }

        $messages = [
            'whatsapp.regex' => 'Nomor WhatsApp harus diawali 62 dan hanya angka, mis. 6281234567890.',
            'whatsapp_2.regex' => 'Nomor WhatsApp kedua harus diawali 62 dan hanya angka, mis. 6281234567890.',
            'hours_*.regex' => ':attribute harus berformat 08:30-16:30.',
        ];

        $data = $request->validate($rules, $messages,
            collect(Setting::FIELDS)->map(fn ($f) => strtolower($f[0]))->all());

        Setting::setMany($data);

        return back()->with('success', 'Konten website diperbarui.');
    }
}
