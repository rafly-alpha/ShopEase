<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getOrCreateForUser(int $userId): array
    {
        $cart = $this->where('user_id', $userId)->first();
        if (! $cart) {
            $id   = $this->insert(['user_id' => $userId], true);
            $cart = $this->find($id);
        }

        return $cart;
    }
}
