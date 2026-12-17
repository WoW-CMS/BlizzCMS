<?php

namespace App\Controllers;

use App\Models\PermissionService;
use App\Models\ShopProduct;
use CodeIgniter\Exceptions\PageForbiddenException;

class AdminStore extends BaseController
{
    private function authorize(): void
    {
        if (! session('logged_in')) {
            redirect()->to(site_url('login'))->send();
            exit;
        }
        if (! (new PermissionService())->allows('manage.store', 'admin')) {
            throw PageForbiddenException::forPageForbidden();
        }
    }

    public function products()
    {
        $this->authorize();
        return view('admin/store_products', [
            'products' => (new ShopProduct())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function createProduct()
    {
        $this->authorize();
        if ($this->request->getMethod() === 'POST') {
            if (! $this->validate([
                'name' => 'required|min_length[2]|max_length[120]',
                'item_entry' => 'required|is_natural',
                'dp_price' => 'required|is_natural',
                'vp_price' => 'required|is_natural',
                'description' => 'permit_empty|max_length[5000]',
                'image' => 'permit_empty|max_length[255]',
            ])) {
                return view('admin/store_product_form', ['validation' => $this->validator]);
            }

            (new ShopProduct())->insert([
                'name' => trim((string) $this->request->getPost('name')),
                'description' => trim((string) $this->request->getPost('description')),
                'item_entry' => (int) $this->request->getPost('item_entry'),
                'dp_price' => (int) $this->request->getPost('dp_price'),
                'vp_price' => (int) $this->request->getPost('vp_price'),
                'image' => trim((string) $this->request->getPost('image')),
                'enabled' => $this->request->getPost('enabled') ? 1 : 0,
            ]);
            return redirect()->to(site_url('admin/store/products'))->with('success', 'Producto guardado.');
        }

        return view('admin/store_product_form');
    }

    public function deleteProduct(int $id)
    {
        $this->authorize();
        if ($this->request->getMethod() !== 'POST') return redirect()->to(site_url('admin/store/products'));
        (new ShopProduct())->delete($id);
        return redirect()->to(site_url('admin/store/products'))->with('success', 'Producto eliminado.');
    }

    public function orders()
    {
        $this->authorize();
        $orders = db_connect()->table('shop_orders')
            ->select('shop_orders.*, users.nickname, users.username')
            ->join('users', 'users.id = shop_orders.user_id', 'left')
            ->orderBy('shop_orders.id', 'DESC')->get()->getResult();

        return view('admin/store_orders', ['orders' => $orders]);
    }

    public function reviewOrder(int $id)
    {
        $this->authorize();
        if ($this->request->getMethod() !== 'POST') return redirect()->to(site_url('admin/store/orders'));

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['approved', 'cancelled'], true)) {
            return redirect()->back()->with('error', 'Estado no válido.');
        }

        db_connect()->table('shop_orders')->where('id', $id)->where('status', 'pending')->update([
            'status' => $status,
            'staff_note' => trim((string) $this->request->getPost('staff_note')),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/store/orders'))->with('success', 'Pedido actualizado. El cambio de estado no entrega objetos dentro del juego.');
    }
}
