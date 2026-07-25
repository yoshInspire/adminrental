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
            'company_name'     => Setting::get('company_name', 'AdminRental'),
            'company_tagline'  => Setting::get('company_tagline', 'Прокат оборудования для кино- и телесъёмок'),
            'company_about'    => Setting::get('company_about', 'AdminRental — прокат административного оборудования для съёмочных площадок. Доставим на площадку и заберём после съёмки.'),
            'phone'            => Setting::get('phone', '+7 (926) 245-91-49'),
            'telegram'         => Setting::get('telegram', 'JoZaza'),
            'whatsapp'         => Setting::get('whatsapp', '+79262459149'),
            'email'            => Setting::get('email', 'vakho@vakho.ru'),
            'meta_title'       => Setting::get('meta_title', 'AdminRental — прокат оборудования для съёмочных площадок'),
            'meta_description' => Setting::get('meta_description', 'Прокат шатров, мебели, света и оборудования для кино- и телесъёмок. Доставка на площадку, заявка онлайн.'),
        ];

        return view('home', compact('categories', 'featuredProducts', 'settings'));
    }
}
