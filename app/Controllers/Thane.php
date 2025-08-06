<?php

namespace App\Controllers;

class Thane extends BaseController
{
    public function index(): string
    {
        return view('thane');
    }
}