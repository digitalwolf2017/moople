<?php

namespace App\Controllers;

class Demo extends BaseController
{
    public function index(): string
    {
        return view('demo');
    }
}