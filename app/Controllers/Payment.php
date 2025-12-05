<?php

namespace App\Controllers;

class Payment extends BaseController
{
    public function view()
    {
        return view('payment/view');
    }

    public function add()
    {
        return view('payment/add');
    }
}
