<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));
        $user = (new UserModel())->findById((int) session('id'));
        if (! $user) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }

        return view('user/index', ['user' => $user]);
    }

    public function profile()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));

        $user = (new UserModel())->findById((int) session('id'));
        if (! $user) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate([
                'nickname' => 'required|min_length[3]|max_length[16]|alpha_numeric_punct',
                'language' => 'required|in_list[es,en]',
            ])) {
                return view('user/profile', ['user' => $user, 'validation' => $this->validator]);
            }

            $nickname = trim((string) $this->request->getPost('nickname'));
            $language = (string) $this->request->getPost('language');
            $db = db_connect();

            if ($db->table('users')->where('nickname', $nickname)->where('id !=', (int) $user->id)->countAllResults() > 0) {
                return redirect()->back()->withInput()->with('error', 'Ese nombre público ya está en uso.');
            }

            $db->table('users')->where('id', (int) $user->id)->update([
                'nickname' => $nickname,
                'language' => $language,
            ]);
            session()->set(['nickname' => $nickname, 'language' => $language]);
            return redirect()->to(site_url('user/profile'))->with('success', 'Perfil actualizado.');
        }

        return view('user/profile', ['user' => $user]);
    }
}
