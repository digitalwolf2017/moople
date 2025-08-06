<?php

namespace App\Controllers;

class Bardhaman extends BaseController
{
    public function index(): string
    {
        return view('bardhaman');
    }
}