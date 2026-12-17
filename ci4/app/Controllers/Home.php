<?php

namespace App\Controllers;

use App\Models\News;
use App\Models\Realm;
use App\Models\Slide;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'articles' => (new News())->latest(),
            'slides'   => (new Slide())->orderBy('sort', 'ASC')->findAll(),
            'realms'   => (new Realm())->findAll(),
            'appName'  => (string) env('app.name', 'BlizzCMS'),
        ];

        return view('home', $data);
    }

    public function lang(string $locale = 'en')
    {
        if (! in_array($locale, ['en', 'es'], true)) {
            return redirect()->back();
        }

        session()->set('locale', $locale);
        return redirect()->back();
    }
}
