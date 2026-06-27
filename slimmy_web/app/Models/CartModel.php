<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'cart_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'product_id', 'quantity'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getForUser(int $userId): array
    {
        return $this->select('cart_items.*, products.name, products.slug, products.price, products.image_url, products.service_type, products.description, categories.name as category_name')
            ->join('products', 'products.id = cart_items.product_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('cart_items.user_id', $userId)
            ->where('products.status', 'active')
            ->orderBy('cart_items.created_at', 'DESC')
            ->findAll();
    }

    public function countForUser(int $userId): int
    {
        $result = $this->where('user_id', $userId)->selectSum('quantity')->first();

        return (int) ($result['quantity'] ?? 0);
    }

    public function addItem(int $userId, int $productId, int $quantity = 1): void
    {
        $existing = $this->where('user_id', $userId)->where('product_id', $productId)->first();

        if ($existing) {
            $this->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
        } else {
            $this->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
        }
    }

    public function clearForUser(int $userId): void
    {
        $this->where('user_id', $userId)->delete();
    }
}
