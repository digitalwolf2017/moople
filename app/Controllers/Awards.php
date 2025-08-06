<?php

namespace App\Controllers;

class Awards extends BaseController
{
    public function index(): string
    {
        return view('awards');
    }
}