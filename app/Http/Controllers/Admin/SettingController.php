<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $keys = [
            'company_name', 'company_tagline', 'company_about',
            'phone', 'telegram', 'whatsapp', 'email',
            'meta_title', 'meta_description',
            'catalog_meta_title', 'catalog_meta_description',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = \App\Models\Setting::get($key, '');
        }

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name'            => 'required|string|max:255',
            'company_tagline'         => 'nullable|string|max:255',
            'company_about'           => 'nullable|string',
            'phone'                   => 'nullable|string|max:30',
            'telegram'                => 'nullable|string|max:100',
            'whatsapp'                => 'nullable|string|max:30',
            'email'                   => 'nullable|email|max:255',
            'meta_title'              => 'nullable|string|max:255',
            'meta_description'        => 'nullable|string|max:500',
            'catalog_meta_title'      => 'nullable|string|max:255',
            'catalog_meta_description'=> 'nullable|string|max:500',
        ]);

        foreach ($data as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }

        return back()->with('success', 'Настройки сохранены');
    }
}
