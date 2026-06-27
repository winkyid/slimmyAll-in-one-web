<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class Home extends BaseController
{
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

    protected function guestRedirect()
    {
        if (session()->get('logged_in')) {
            return session()->get('role') === 'admin'
                ? redirect()->to('/admin')
                : redirect()->to('/dashboard');
        }

        return null;
    }

    protected function guestViewData(): array
    {
        $categoryModel = new CategoryModel();
        $catalog       = $categoryModel->getCatalogWithProducts();
        $productCount  = 0;

        foreach ($catalog as $hub) {
            $productCount += $categoryModel->countProductsRecursive($hub);
        }

        return [
            'settings'     => $this->loadSettings(),
            'catalog'      => $catalog,
            'productCount' => $productCount,
        ];
    }

    public function index()
    {
        if ($redirect = $this->guestRedirect()) {
            return $redirect;
        }

        return view('home/index', $this->guestViewData());
    }

    public function layanan()
    {
        if ($redirect = $this->guestRedirect()) {
            return $redirect;
        }

        return view('home/layanan', $this->guestViewData());
    }

    public function kontak()
    {
        if ($redirect = $this->guestRedirect()) {
            return $redirect;
        }

        return view('home/kontak', $this->guestViewData());
    }

    public function product(string $slug)
    {
        $productModel = new ProductModel();
        $product      = $productModel->findBySlug($slug);

        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $categoryModel = new CategoryModel();
        $breadcrumb    = $categoryModel->getBreadcrumb((int) $product['category_id']);

        return view('product/detail', [
            'settings'    => $this->loadSettings(),
            'catalog'     => $categoryModel->getTopLevel(),
            'product'     => $product,
            'breadcrumb'  => $breadcrumb,
        ]);
    }

    public function checkout($id)
    {
        if (! session()->get('logged_in')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silakan login terlebih dahulu untuk melakukan checkout.',
            ]);
        }

        $productModel = new ProductModel();
        $product      = $productModel->where('id', $id)->where('status', 'active')->first();

        if ($product === null) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan atau tidak tersedia.',
            ]);
        }

        $verificationCode = strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));

        $orderModel = new OrderModel();
        $orderModel->insert([
            'user_id'           => session()->get('user_id'),
            'product_id'        => $product['id'],
            'order_status'      => 'pending',
            'verification_code' => $verificationCode,
        ]);

        return $this->response->setJSON([
            'status'            => 'success',
            'message'           => 'Pesanan berhasil dikonfirmasi! Kode verifikasi: ' . $verificationCode,
            'verification_code' => $verificationCode,
        ]);
    }
}
