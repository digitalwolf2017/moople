<?php

namespace App\Controllers;

class Dunlop extends BaseController
{
    public function index(): string
    {
        return view('dunlop');
    }
}