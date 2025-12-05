<?php

namespace App\Controllers;

class Enquiry extends BaseController
{
    public function view()
    {
        $model = new \App\Models\EnquiryModel();
        $data['enquiries'] = $model->findAll();
        return view('view_enquiry', $data);
    }

    public function add()
    {
        return view('add_enquiry');
    }

    public function store()
    {
        $model = new \App\Models\EnquiryModel();

        $file = $this->request->getFile('image');
        $imageName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/enquiries', $imageName);
        }

        $data = [
            'date_of_contact' => $this->request->getPost('date_of_contact'),
            'name' => $this->request->getPost('name'),
            'contact_1' => $this->request->getPost('contact_1'),
            'contact_2' => $this->request->getPost('contact_2'),
            'email' => $this->request->getPost('email'),
            'itinerary' => $this->request->getPost('itinerary'),
            'program_start_date' => $this->request->getPost('program_start_date'),
            'program_end_date' => $this->request->getPost('program_end_date'),
            'vehicle_type' => $this->request->getPost('vehicle_type'),
            'fare' => $this->request->getPost('fare'),
            'image' => $imageName,
        ];

        $model->save($data);

        return redirect()->to('enquiry/view')->with('success', 'Enquiry added successfully');
    }
}
