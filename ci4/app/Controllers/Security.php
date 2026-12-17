<?php

namespace App\Controllers;

use App\Models\AuthService;

class Security extends BaseController
{
    public function index()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));
        return view('user/security');
    }

    public function email()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));
        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate(['new_email' => 'required|valid_email|max_length[255]', 'password' => 'required'])) {
                return view('user/change_email', ['validation' => $this->validator]);
            }
            $result = (new AuthService())->changeEmail(
                strtolower(trim((string) $this->request->getPost('new_email'))),
                (string) $this->request->getPost('password')
            );
            if ($result === true) return redirect()->to(site_url('user/security'))->with('success', 'Correo actualizado.');
            return redirect()->back()->withInput()->with('error', $result);
        }
        return view('user/change_email');
    }

    public function password()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));
        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate([
                'current_password' => 'required',
                'new_password' => 'required|min_length[8]|max_length[72]',
                'confirm_password' => 'required|matches[new_password]',
            ])) {
                return view('user/change_password', ['validation' => $this->validator]);
            }
            $result = (new AuthService())->changePassword(
                (string) $this->request->getPost('current_password'),
                (string) $this->request->getPost('new_password')
            );
            if ($result === true) return redirect()->to(site_url('user/security'))->with('success', 'Contraseña actualizada.');
            return redirect()->back()->with('error', $result);
        }
        return view('user/change_password');
    }
}
