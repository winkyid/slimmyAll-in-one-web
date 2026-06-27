<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\CartModel;

class Admin extends BaseController
{
    protected function requireAdmin()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda bukan admin.');
        }

        return null;
    }

    protected function resolveProductImage(): ?string
    {
        $url = trim((string) $this->request->getPost('image_url'));

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/products', $newName);

            return 'uploads/products/' . $newName;
        }

        return $url !== '' ? $url : null;
    }

    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $orderModel    = new OrderModel();
        $cartModel     = new CartModel();

        return view('admin/dashboard', [
            'categoryTree'    => $categoryModel->getTree(),
            'categoryOptions' => $categoryModel->getFlatForSelect(3),
            'products'        => $productModel->select('products.*, categories.name as cat_name')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->orderBy('products.created_at', 'DESC')
                ->findAll(),
            'orders'          => $orderModel->getWithDetails(),
            'stats'           => [
                'products'   => $productModel->countAllResults(),
                'categories' => $categoryModel->countAllResults(),
                'orders'     => $orderModel->countAllResults(),
                'carts'      => $cartModel->countAllResults(),
            ],
        ]);
    }

    public function storeProduct()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $name = $this->request->getPost('name');
        $productModel = new ProductModel();
        $productModel->insert([
            'category_id'  => $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => generate_unique_slug($name, 'products'),
            'description'  => $this->request->getPost('description'),
            'image_url'    => $this->resolveProductImage(),
            'price'        => $this->request->getPost('price') ?: 0,
            'service_type' => $this->request->getPost('service_type') ?: 'custom_request',
            'status'       => $this->request->getPost('status') ?: 'active',
        ]);

        return redirect()->to('/admin?tab=products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function updateProduct($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $name = $this->request->getPost('name');
        $productModel = new ProductModel();
        $existing = $productModel->find($id);

        $imageUrl = $this->resolveProductImage();
        if ($imageUrl === null && $existing) {
            $imageUrl = $existing['image_url'] ?? null;
        }

        $productModel->update($id, [
            'category_id'  => $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => generate_unique_slug($name, 'products', (int) $id),
            'description'  => $this->request->getPost('description'),
            'image_url'    => $imageUrl,
            'price'        => $this->request->getPost('price') ?: 0,
            'service_type' => $this->request->getPost('service_type'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin?tab=products')->with('success', 'Produk berhasil diupdate!');
    }

    public function deleteProduct($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $productModel = new ProductModel();
        $productModel->delete($id);

        return redirect()->to('/admin?tab=products')->with('success', 'Produk berhasil dihapus!');
    }

    public function storeCategory()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $name     = $this->request->getPost('name');
        $parentId = $this->request->getPost('parent_id');
        $categoryModel = new CategoryModel();

        if ($parentId) {
            $depth = $categoryModel->getDepth((int) $parentId);
            if ($depth >= 3) {
                return redirect()->to('/admin?tab=categories')->with('error', 'Maksimal 3 tingkat kategori. Tidak bisa menambah sub-kategori lagi.');
            }
        }

        $categoryModel->insert([
            'parent_id'   => $parentId ?: null,
            'name'        => $name,
            'slug'        => generate_unique_slug($name, 'categories'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin?tab=categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function deleteCategory($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $categoryModel = new CategoryModel();
        $categoryModel->deleteRecursive((int) $id);

        return redirect()->to('/admin?tab=categories')->with('success', 'Kategori dan sub-kategorinya berhasil dihapus!');
    }

    public function updateOrderStatus($id)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $orderModel = new OrderModel();
        $orderModel->update($id, [
            'order_status' => $this->request->getPost('order_status'),
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Status pesanan diperbarui!',
            ]);
        }

        return redirect()->to('/admin?tab=orders')->with('success', 'Status pesanan diperbarui!');
    }

    public function ordersList()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        helper('slimmy');
        $orderModel = new OrderModel();
        $orders     = $orderModel->select('orders.*, products.name as product_name, products.slug as product_slug, products.image_url, products.price, users.s_account_prefix, users.email')
            ->join('products', 'products.id = orders.product_id', 'left')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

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
            's_account_prefix'  => $order['s_account_prefix'] ?? '',
            'email'             => $order['email'] ?? '',
        ], $orders);

        return $this->response->setJSON([
            'status' => 'success',
            'orders' => $mapped,
        ]);
    }
}
