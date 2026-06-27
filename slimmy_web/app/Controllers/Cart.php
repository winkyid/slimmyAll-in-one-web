<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class Cart extends BaseController
{
    protected function requireLogin()
    {
        if (! session()->get('logged_in')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silakan login terlebih dahulu.',
            ]);
        }

        return null;
    }

    public function add($productId)
    {
        if ($response = $this->requireLogin()) {
            return $response;
        }

        $productModel = new ProductModel();
        $product      = $productModel->where('id', $productId)->where('status', 'active')->first();

        if ($product === null) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan.',
            ]);
        }

        $cartModel = new CartModel();
        $cartModel->addItem((int) session()->get('user_id'), (int) $productId);

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Produk ditambahkan ke keranjang.',
            'cart_count' => $cartModel->countForUser((int) session()->get('user_id')),
        ]);
    }

    public function remove($itemId)
    {
        if ($response = $this->requireLogin()) {
            return $response;
        }

        $cartModel = new CartModel();
        $item      = $cartModel->where('id', $itemId)->where('user_id', session()->get('user_id'))->first();

        if ($item === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Item tidak ditemukan.']);
        }

        $cartModel->delete($itemId);

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Item dihapus dari keranjang.',
            'cart_count' => $cartModel->countForUser((int) session()->get('user_id')),
        ]);
    }

    public function checkout()
    {
        if ($response = $this->requireLogin()) {
            return $response;
        }

        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $items     = $cartModel->getForUser($userId);

        if (empty($items)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Keranjang masih kosong.',
            ]);
        }

        $orderModel = new OrderModel();
        $codes      = [];

        foreach ($items as $item) {
            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $code = strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));
                $orderModel->insert([
                    'user_id'           => $userId,
                    'product_id'        => $item['product_id'],
                    'order_status'      => 'pending',
                    'verification_code' => $code,
                ]);
                $codes[] = $code;
            }
        }

        $cartModel->clearForUser($userId);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => count($codes) . ' pesanan berhasil dibuat. Kode: ' . implode(', ', $codes),
        ]);
    }

    public function checkoutItem($itemId)
    {
        if ($response = $this->requireLogin()) {
            return $response;
        }

        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $items     = $cartModel->getForUser($userId);
        $item      = null;

        foreach ($items as $row) {
            if ((int) $row['id'] === (int) $itemId) {
                $item = $row;
                break;
            }
        }

        if ($item === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Item tidak ditemukan.']);
        }

        $orderModel = new OrderModel();
        $codes      = [];

        for ($i = 0; $i < (int) $item['quantity']; $i++) {
            $code = strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));
            $orderModel->insert([
                'user_id'           => $userId,
                'product_id'        => $item['product_id'],
                'order_status'      => 'pending',
                'verification_code' => $code,
            ]);
            $codes[] = $code;
        }

        $cartModel->delete((int) $itemId);

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Checkout berhasil. Kode: ' . implode(', ', $codes),
            'cart_count' => $cartModel->countForUser($userId),
        ]);
    }

    public function list()
    {
        if ($response = $this->requireLogin()) {
            return $response;
        }

        helper('slimmy');

        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $items     = array_map(static function (array $item): array {
            return [
                'id'              => (int) $item['id'],
                'product_id'      => (int) $item['product_id'],
                'slug'            => $item['slug'] ?? '',
                'name'            => $item['name'],
                'description'     => $item['description'] ?? '',
                'service_type'    => $item['service_type'] ?? '',
                'category_name'   => $item['category_name'] ?? '-',
                'quantity'        => (int) $item['quantity'],
                'price'           => (float) $item['price'],
                'price_formatted' => format_price($item['price']),
                'image_url'       => product_image($item['image_url'] ?? null),
            ];
        }, $cartModel->getForUser($userId));

        return $this->response->setJSON([
            'status'     => 'success',
            'cart_count' => $cartModel->countForUser($userId),
            'items'      => $items,
        ]);
    }
}
