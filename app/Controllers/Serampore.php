<?php

namespace App\Controllers;

class Serampore extends BaseController
{
    public function index(): string
    {
        return view('serampore');
    }
}