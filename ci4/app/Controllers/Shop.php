<?php

namespace App\Controllers;

use App\Models\ShopProduct;
use CodeIgniter\Exceptions\PageNotFoundException;

class Shop extends BaseController
{
    public function index()
    {
        return view('shop/index', [
            'products' => (new ShopProduct())->activeCatalog(),
            'cartCount' => array_sum(session('shop_cart') ?? []),
        ]);
    }

    public function add(int $productId)
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to(site_url('store'));
        }

        $product = (new ShopProduct())->where('enabled', 1)->find($productId);
        if (! $product) throw PageNotFoundException::forPageNotFound();

        $cart = session('shop_cart') ?? [];
        $cart[$productId] = min(99, (int) ($cart[$productId] ?? 0) + 1);
        session()->set('shop_cart', $cart);

        return redirect()->to(site_url('store'))->with('success', 'Producto añadido al carrito.');
    }

    public function cart()
    {
        $cart = session('shop_cart') ?? [];
        $products = [];
        $totalDp = 0;
        $totalVp = 0;

        if ($cart !== []) {
            $catalog = (new ShopProduct())->whereIn('id', array_map('intval', array_keys($cart)))
                ->where('enabled', 1)->findAll();
            foreach ($catalog as $product) {
                $qty = max(1, min(99, (int) ($cart[$product->id] ?? 1)));
                $products[] = ['product' => $product, 'qty' => $qty];
                $totalDp += (int) $product->dp_price * $qty;
                $totalVp += (int) $product->vp_price * $qty;
            }
        }

        return view('shop/cart', compact('products', 'totalDp', 'totalVp'));
    }

    public function remove(int $productId)
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to(site_url('store/cart'));
        }

        $cart = session('shop_cart') ?? [];
        unset($cart[$productId]);
        session()->set('shop_cart', $cart);

        return redirect()->to(site_url('store/cart'));
    }

    public function checkout()
    {
        if (! session('logged_in')) {
            return redirect()->to(site_url('login'))->with('error', 'Inicia sesión para enviar un pedido.');
        }

        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to(site_url('store/cart'));
        }

        $cart = session('shop_cart') ?? [];
        if ($cart === []) {
            return redirect()->to(site_url('store'))->with('error', 'Tu carrito está vacío.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $catalog = (new ShopProduct())->whereIn('id', array_map('intval', array_keys($cart)))
                ->where('enabled', 1)->findAll();
            if (count($catalog) !== count($cart)) {
                throw new \RuntimeException('Uno o más productos ya no están disponibles.');
            }

            $items = [];
            $totalDp = 0;
            $totalVp = 0;
            foreach ($catalog as $product) {
                $qty = max(1, min(99, (int) ($cart[$product->id] ?? 1)));
                $items[] = [
                    'product_id' => (int) $product->id,
                    'name' => (string) $product->name,
                    'item_entry' => (int) $product->item_entry,
                    'quantity' => $qty,
                    'dp_each' => (int) $product->dp_price,
                    'vp_each' => (int) $product->vp_price,
                ];
                $totalDp += (int) $product->dp_price * $qty;
                $totalVp += (int) $product->vp_price * $qty;
            }

            // Orders remain pending: balances are not charged until the delivery
            // workflow and character ownership verification are ported.
            $db->table('shop_orders')->insert([
                'user_id' => (int) session('id'),
                'items' => json_encode($items, JSON_THROW_ON_ERROR),
                'total_dp' => $totalDp,
                'total_vp' => $totalVp,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('No se pudo guardar el pedido.');
            }

            $db->transCommit();
            session()->remove('shop_cart');
            return redirect()->to(site_url('store'))->with('success', 'Pedido enviado para revisión. No se han descontado puntos.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Shop checkout failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('store/cart'))->with('error', $e->getMessage());
        }
    }
}
