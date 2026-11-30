<?php

namespace App\Controllers;

class Pages extends BaseController
{
    // Landing page: /
    public function index(): string
    {
        return view('pages/home', ['title' => 'Home']);
    }

    // About page: /about
    public function about(): string
    {
        return view('pages/about', ['title' => 'About']);
    }
}
