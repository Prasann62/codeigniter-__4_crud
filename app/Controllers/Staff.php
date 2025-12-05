<?php

namespace App\Controllers;

class Staff extends BaseController
{
    public function view()
    {
        $model = new \App\Models\StaffModel();
        $data['staffs'] = $model->findAll();
        return view('view_staff', $data);
    }

    public function add()
    {
        return view('add_staff');
    }

    public function store()
    {
        $model = new \App\Models\StaffModel();

        $data = [
            'staff_name' => $this->request->getPost('staff_name'),
            'staff_role' => $this->request->getPost('staff_role'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // Ideally hash this
            'mobile_number' => $this->request->getPost('mobile_number'),
            'address' => $this->request->getPost('address'),
        ];

        $model->save($data);

        return redirect()->to('staff/view')->with('success', 'Staff added successfully');
    }
}
