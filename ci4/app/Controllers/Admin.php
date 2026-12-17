<?php

namespace App\Controllers;

use App\Models\PermissionService;

class Admin extends BaseController
{
    public function index()
    {
        if (! session('logged_in')) return redirect()->to(site_url('login'));
        if (! (new PermissionService())->allows('view.admin', 'admin')) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageForbidden();
        }

        $db = db_connect();
        return view('admin/index', [
            'users' => $db->table('users')->countAllResults(),
            'news' => $db->table('news')->countAllResults(),
            'realms' => $db->table('realms')->countAllResults(),
            'pendingOrders' => $db->table('shop_orders')->where('status', 'pending')->countAllResults(),
        ]);
    }
}
