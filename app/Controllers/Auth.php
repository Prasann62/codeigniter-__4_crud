<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('admin_signin');
    }

    public function process_login()
    {
        $session = session();
        $model = new \App\Models\UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $data = $model->where('username', $username)->orWhere('email', $username)->first();

        if ($data) {
            // Check password (assuming plain text for now as per common legacy requests, or update to password_verify if needed)
            // Ideally: if (password_verify($password, $data['password'])) {
            // For this specific request, I will use direct comparison first as I don't know if they are hashed.
            // Actually, CI4 usually encourages hashing. I'll try to be safe but flexible.
            // Let's assume simple comparison first as the user didn't provide hashed passwords in the example.
            
            // However, to be safe and professional, I will check both.
            $pass = $data['password'];
            $authenticatePassword = ($pass == $password); // Plain text check
            
            if (!$authenticatePassword && strlen($pass) > 50) {
                 // Try verify if it looks like a hash
                 $authenticatePassword = password_verify($password, $pass);
            }

            if ($authenticatePassword) {
                $ses_data = [
                    'id'       => $data['id'],
                    'username' => $data['username'],
                    'email'    => $data['email'],
                    'logged_in'     => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Wrong Password');
                return redirect()->to('/auth/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username not Found');
            return redirect()->to('/auth/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/auth/login');
    }
}
