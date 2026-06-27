<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\CartModel;

class Dashboard extends BaseController
{
    protected function requireUser()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session()->get('role') === 'admin') {
            return redirect()->to('/admin');
        }

        return null;
    }

    protected function loadSettings(): array
    {
        $settingModel = new SettingModel();
        $settingsRaw  = $settingModel->findAll();
        $settings     = [];

        foreach ($settingsRaw as $s) {
            $settings[$s['key_name']] = $s['value'];
        }

        return $settings;
    }

    public function index()
    {
        if ($redirect = $this->requireUser()) {
            return $redirect;
        }

        $userId        = (int) session()->get('user_id');
        $orderModel    = new OrderModel();
        $cartModel     = new CartModel();
        $categoryModel = new CategoryModel();

        $orders = $orderModel->select('orders.*, products.name as product_name, products.slug as product_slug, products.image_url, products.price')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

        return view('dashboard/index', [
            'settings'     => $this->loadSettings(),
            'catalog'        => $categoryModel->getCatalogWithProducts(),
            'orders'         => $orders,
            'cartItems'      => $cartModel->getForUser($userId),
            'cartCount'      => $cartModel->countForUser($userId),
            'activeSection'  => 'overview',
        ]);
    }

    public function orders()
    {
        if (! session()->get('logged_in') || session()->get('role') === 'admin') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $orders     = $orderModel->select('orders.*, products.name as product_name, products.slug as product_slug, products.image_url, products.price')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

        helper('slimmy');

        $mapped = array_map(static fn (array $order): array => [
            'id'                => (int) $order['id'],
            'product_id'        => (int) $order['product_id'],
            'product_name'      => $order['product_name'],
            'product_slug'      => $order['product_slug'] ?? '',
            'image_url'         => product_image($order['image_url'] ?? null),
            'price_formatted'   => format_price($order['price'] ?? 0),
            'verification_code' => $order['verification_code'],
            'order_status'      => $order['order_status'],
            'created_at'        => $order['created_at'],
        ], $orders);

        return $this->response->setJSON([
            'status' => 'success',
            'orders' => $mapped,
            'recent' => array_slice($mapped, 0, 5),
        ]);
    }

    public function cancelOrder($id)
    {
        if (! session()->get('logged_in') || session()->get('role') === 'admin') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if ($order === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
        }

        if ($order['order_status'] !== 'pending') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Hanya pesanan pending yang bisa dibatalkan.']);
        }

        $orderModel->update($id, ['order_status' => 'cancelled']);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pesanan berhasil dibatalkan.',
        ]);
    }
}
