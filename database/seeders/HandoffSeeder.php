<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Safe handoff updates: branding, SEO, contacts — does NOT wipe catalog.
 */
class HandoffSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'company_name'             => 'AdminRental',
            'company_tagline'          => 'Прокат оборудования для кино- и телесъёмок',
            'company_about'            => 'AdminRental — прокат административного оборудования для съёмочных площадок: шатры, мебель, свет, связь, грим, костюм и буфет. Доставим на площадку и заберём после съёмки. Заявки обрабатываем в течение часа в рабочее время.',
            'phone'                    => '+7 (926) 245-91-49',
            'telegram'                 => 'JoZaza',
            'whatsapp'                 => '+79262459149',
            'email'                    => 'vakho@vakho.ru',
            'meta_title'               => 'AdminRental — прокат оборудования для съёмочных площадок',
            'meta_description'         => 'Прокат шатров, мебели, света, связи и оборудования для кино- и телесъёмок. Доставка на площадку, гибкие сроки, заявка онлайн. Москва и регионы.',
            'catalog_meta_title'       => 'Каталог проката — AdminRental',
            'catalog_meta_description' => 'Каталог оборудования AdminRental для съёмочных площадок: шатры, столы, стулья, генераторы, свет, грим и буфет. Актуальные цены за смену.',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        Product::query()->each(function (Product $product) {
            $product->update([
                'meta_title' => $product->name . ' — аренда | AdminRental',
            ]);
        });
    }
}
