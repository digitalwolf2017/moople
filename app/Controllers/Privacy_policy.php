<?php

namespace App\Controllers;

class Privacy_policy extends BaseController
{
    public function index(): string
    {
        return view('privacy_policy');
    }
    
}