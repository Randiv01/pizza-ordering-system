<?php

namespace App\Controllers\Pages;

use App\Controllers\BaseController;

class About extends BaseController
{
    public function index()
    {
        return view('about');
    }
}
