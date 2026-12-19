<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'address_id',
        'order_number',
        'order_date',
        'subtotal',
        'shipping_cost',
        'total',
        'order_status',
        'notes',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function withSummary()
    {
        return $this->select('orders.*, users.name as customer_name, users.email as customer_email, payments.payment_status, payments.proof_file, payments.method as payment_method, shipments.courier, shipments.tracking_number, shipments.shipment_status')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left');
    }
}
