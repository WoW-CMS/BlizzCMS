<?php

namespace App\Controllers;

/**
 * First CI4 endpoint. The original CI3 home controller depends on CI3 models,
 * the HMVC loader and Template library; those are not copied blindly.
 */
class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }
}
