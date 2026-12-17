<?php

namespace App\Controllers;

use App\Models\AuthService;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CI4 authentication endpoints ported from the original BlizzCMS Auth controller.
 */
class Auth extends BaseController
{
    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to(site_url('/'));
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'username' => 'required|min_length[2]|max_length[255]',
                'password' => 'required|min_length[1]|max_length[255]',
            ];

            if (! $this->validate($rules)) {
                return view('auth/login', ['validation' => $this->validator]);
            }

            $service = new AuthService();
            $result  = $service->login(
                trim((string) $this->request->getPost('username')),
                (string) $this->request->getPost('password'),
                (bool) $this->request->getPost('remember')
            );

            if ($result === true) {
                return redirect()->to(site_url('/'))->with('success', 'Has iniciado sesión correctamente.');
            }

            return redirect()->back()->withInput()->with('error', $result);
        }

        return view('auth/login');
    }

    public function logout()
    {
        if (session('logged_in')) {
            (new AuthService())->logout();
        }

        return redirect()->to(site_url('/'))->with('success', 'Sesión cerrada.');
    }

    public function register()
    {
        if (session('logged_in')) {
            return redirect()->to(site_url('/'));
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'nickname'         => 'required|min_length[3]|max_length[15]|alpha_numeric_punct',
                'username'         => 'required|min_length[4]|max_length[15]|alpha_numeric',
                'email'            => 'required|valid_email|max_length[255]',
                'password'         => 'required|min_length[8]|max_length[72]',
                'confirm_password' => 'required|matches[password]',
                'terms'            => 'required|in_list[1,on,true]',
            ];

            if (! $this->validate($rules)) {
                return view('auth/register', ['validation' => $this->validator]);
            }

            $service = new AuthService();
            $result  = $service->register([
                'nickname' => trim((string) $this->request->getPost('nickname')),
                'username' => strtoupper(trim((string) $this->request->getPost('username'))),
                'email'    => strtolower(trim((string) $this->request->getPost('email'))),
                'password' => (string) $this->request->getPost('password'),
            ]);

            if ($result === true) {
                return redirect()->to(site_url('login'))->with('success', 'Cuenta creada. Ya puedes iniciar sesión.');
            }

            return redirect()->back()->withInput()->with('error', $result);
        }

        return view('auth/register');
    }

    public function forgotPassword()
    {
        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate(['email' => 'required|valid_email|max_length[255]'])) {
                return view('auth/forgot_password', ['validation' => $this->validator]);
            }

            // Do not reveal whether an account exists.
            (new AuthService())->requestPasswordReset(strtolower(trim((string) $this->request->getPost('email'))));

            return redirect()->to(site_url('forgot-password'))
                ->with('success', 'Si el correo está registrado, recibirás instrucciones para restablecer tu contraseña.');
        }

        return view('auth/forgot_password');
    }

    public function resetPassword()
    {
        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate([
                'token'            => 'required',
                'password'         => 'required|min_length[8]|max_length[72]',
                'confirm_password' => 'required|matches[password]',
            ])) {
                return view('auth/reset_password', ['validation' => $this->validator]);
            }

            $result = (new AuthService())->resetPassword(
                (string) $this->request->getPost('token'),
                (string) $this->request->getPost('password')
            );

            if ($result === true) {
                return redirect()->to(site_url('login'))->with('success', 'Contraseña actualizada.');
            }

            return redirect()->back()->with('error', $result);
        }

        return view('auth/reset_password', ['token' => (string) $this->request->getGet('token')]);
    }
}
