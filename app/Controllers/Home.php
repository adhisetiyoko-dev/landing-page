<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('layout/header') .
            view('home') .
            view('layout/footer');
    }

    public function workflow(): string
    {
        return view('layout/header') .
            view('workflow') .
            view('layout/footer');
    }

    public function about(): string
    {
        return view('layout/header') .
            view('about') .
            view('layout/footer');
    }
    
    public function contact(): string
    {
        return view('layout/header') .
            view('contact') .
            view('layout/footer');
    }
    public function layanan(): string
    {
        return view('layout/header') .
            view('layanan') .
            view('layout/footer');
    }
    public function detail(): string
    {
        return view('layout/header') .
            view('detail_layanan') .
            view('layout/footer');
    }
}
