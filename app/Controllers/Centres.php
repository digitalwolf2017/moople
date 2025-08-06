<?php

namespace App\Controllers;

class Centres extends BaseController
{
    public function index(): string
    {
        //echo 'Hi i am About';
        return view('centres');
    }
}