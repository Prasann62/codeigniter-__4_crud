<?php

namespace App\Controllers;

class AssignVehicle extends BaseController
{
    public function index()
    {
        return view('view_assign');
    }

    public function create()
    {
        return view('add_assign');
    }
}
