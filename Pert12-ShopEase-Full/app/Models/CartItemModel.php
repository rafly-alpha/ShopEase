<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table            = 'cart_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['cart_id', 'product_id', 'quantity'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getItemsWithProduct(int $cartId): array
    {
        return $this->select('cart_items.*, products.name, products.slug, products.price, products.stock, products.image, products.status, categories.name as category_name')
            ->join('products', 'products.id = cart_items.product_id', 'inner')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('cart_items.cart_id', $cartId)
            ->orderBy('cart_items.id', 'DESC')
            ->findAll();
    }

    public function getTotalQuantityForUser(int $userId): int
    {
        $row = $this->selectSum('cart_items.quantity', 'total_qty')
            ->join('carts', 'carts.id = cart_items.cart_id', 'inner')
            ->where('carts.user_id', $userId)
            ->first();

        return (int) ($row['total_qty'] ?? 0);
    }
}
