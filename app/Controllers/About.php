<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        //echo 'Hi i am About';
        return view('about');
    }
}
