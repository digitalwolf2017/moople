<?php

namespace App\Controllers;

class Sonarpur extends BaseController
{
    public function index(): string
    {
        return view('sonarpur');
    }
}