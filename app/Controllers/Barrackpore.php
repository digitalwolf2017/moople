<?php

namespace App\Controllers;

class Barrackpore extends BaseController
{
    public function index(): string
    {
        return view('barrackpore');
    }
}