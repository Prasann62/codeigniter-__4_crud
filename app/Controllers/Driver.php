<?php

namespace App\Controllers;

class Driver extends BaseController
{
    public function index()
    {
        $model = new \App\Models\DriverModel();
        $data['drivers'] = $model->findAll();
        return view('driver', $data);
    }

    public function add()
    {
        return view('add_driver');
    }

    public function store()
    {
        $model = new \App\Models\DriverModel();

        // Handle Vehicle Image
        $vehicleFile = $this->request->getFile('vehicle_image');
        $vehicleImageName = null;
        if ($vehicleFile && $vehicleFile->isValid() && !$vehicleFile->hasMoved()) {
            $vehicleImageName = $vehicleFile->getRandomName();
            $vehicleFile->move(ROOTPATH . 'public/uploads/vehicles', $vehicleImageName);
        }

        // Handle Driver Image
        $driverFile = $this->request->getFile('driver_image');
        $driverImageName = null;
        if ($driverFile && $driverFile->isValid() && !$driverFile->hasMoved()) {
            $driverImageName = $driverFile->getRandomName();
            $driverFile->move(ROOTPATH . 'public/uploads/drivers', $driverImageName);
        }

        $data = [
            'driver_name' => $this->request->getPost('driver_name'),
            'contact_number' => $this->request->getPost('contact_number'),
            'vehicle_type' => $this->request->getPost('vehicle_type'),
            'vehicle_number' => $this->request->getPost('vehicle_number'),
            'vehicle_image' => $vehicleImageName,
            'driver_image' => $driverImageName,
        ];

        $model->save($data);

        return redirect()->to('driver/view')->with('success', 'Driver added successfully');
    }
}
