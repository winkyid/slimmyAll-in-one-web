<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['parent_id', 'name', 'slug', 'description'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getTree(): array
    {
        $all = $this->orderBy('name', 'ASC')->findAll();
        $map = [];

        foreach ($all as $cat) {
            $cat['children'] = [];
            $map[$cat['id']] = $cat;
        }

        $tree = [];
        foreach ($map as $id => $cat) {
            if ($cat['parent_id'] && isset($map[$cat['parent_id']])) {
                $map[$cat['parent_id']]['children'][] = &$map[$id];
            } else {
                $tree[] = &$map[$id];
            }
        }

        return $tree;
    }

    public function getTopLevel(): array
    {
        return $this->where('parent_id', null)->orderBy('id', 'ASC')->findAll();
    }

    public function getDepth(int $categoryId): int
    {
        $depth = 1;
        $current = $this->find($categoryId);

        while ($current && $current['parent_id']) {
            $depth++;
            $current = $this->find($current['parent_id']);
        }

        return $depth;
    }

    public function getBreadcrumb(int $categoryId): array
    {
        $trail = [];
        $current = $this->find($categoryId);

        while ($current) {
            array_unshift($trail, $current);
            $current = $current['parent_id'] ? $this->find($current['parent_id']) : null;
        }

        return $trail;
    }

    public function getFlatForSelect(int $maxDepth = 3): array
    {
        $tree = $this->getTree();
        $flat = [];
        $this->flattenTree($tree, $flat, 0, $maxDepth);

        return $flat;
    }

    protected function flattenTree(array $nodes, array &$flat, int $depth, int $maxDepth): void
    {
        foreach ($nodes as $node) {
            if ($depth < $maxDepth) {
                $flat[] = [
                    'id'    => $node['id'],
                    'name'  => str_repeat('— ', $depth) . $node['name'],
                    'depth' => $depth + 1,
                ];
            }

            if (! empty($node['children']) && $depth + 1 < $maxDepth) {
                $this->flattenTree($node['children'], $flat, $depth + 1, $maxDepth);
            }
        }
    }

    public function getCatalogWithProducts(): array
    {
        $productModel = new ProductModel();
        $tree = $this->getTree();
        $this->attachProducts($tree, $productModel);

        return $tree;
    }

    protected function attachProducts(array &$nodes, ProductModel $productModel): void
    {
        foreach ($nodes as &$node) {
            if (empty($node['children'])) {
                $node['products'] = $productModel
                    ->where('category_id', $node['id'])
                    ->where('status', 'active')
                    ->orderBy('name', 'ASC')
                    ->findAll();
            } else {
                $node['products'] = [];
                $this->attachProducts($node['children'], $productModel);
            }
        }
    }

    public function countProductsRecursive(array $node): int
    {
        if (empty($node['children'])) {
            return count($node['products'] ?? []);
        }

        $total = 0;
        foreach ($node['children'] as $child) {
            $total += $this->countProductsRecursive($child);
        }

        return $total;
    }

    public function deleteRecursive(int $id): void
    {
        $children = $this->where('parent_id', $id)->findAll();
        foreach ($children as $child) {
            $this->deleteRecursive((int) $child['id']);
        }

        $productModel = new ProductModel();
        $productModel->where('category_id', $id)->delete();
        $this->delete($id);
    }
}
