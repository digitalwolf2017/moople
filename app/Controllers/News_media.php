<?php

namespace App\Controllers;

class News_media extends BaseController
{
    public function index(): string
    {
        return view('news_media');
    }
}