<?php

namespace App\Controllers;

class Vehicle extends BaseController
{
    public function index()
    {
        return view('view_vehicle');
    }

    public function create()
    {
        return view('add_vehicle');
    }
}
