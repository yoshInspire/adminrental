<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public function privacy()
    {
        return $this->page('privacy');
    }

    public function personalData()
    {
        return $this->page('personal_data');
    }

    public function terms()
    {
        return $this->page('terms');
    }

    private function page(string $key)
    {
        $page = config("legal.{$key}");
        abort_unless($page, 404);

        return view('legal', [
            'title' => $page['title'],
            'body' => $page['body'],
            'updated' => $page['updated'] ?? null,
        ]);
    }
}
