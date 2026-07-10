<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['activeProducts'])
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::where('is_active', true)
            ->with(['prices', 'category'])
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $settings = [
            'company_name'     => Setting::get('company_name', 'РентПро'),
            'company_tagline'  => Setting::get('company_tagline', 'Аренда оборудования для мероприятий'),
            'company_about'    => Setting::get('company_about', 'Мы предоставляем высококачественное оборудование в аренду для любых мероприятий — от небольших корпоративов до масштабных фестивалей.'),
            'phone'            => Setting::get('phone', '+7 (999) 000-00-00'),
            'telegram'         => Setting::get('telegram', ''),
            'whatsapp'         => Setting::get('whatsapp', ''),
            'email'            => Setting::get('email', 'info@rentpro.ru'),
            'meta_title'       => Setting::get('meta_title', 'РентПро — Аренда палаток, мебели, оборудования для мероприятий'),
            'meta_description' => Setting::get('meta_description', 'Аренда палаток, столов, стульев, лавок и другого оборудования для мероприятий. Выгодные тарифы, быстрая доставка.'),
        ];

        return view('home', compact('categories', 'featuredProducts', 'settings'));
    }
}
