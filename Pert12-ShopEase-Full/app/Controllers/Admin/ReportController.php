<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class ReportController extends BaseController
{
    public function index(): string
    {
        $orderModel = new OrderModel();

        $startDate = (string) $this->request->getGet('start_date');
        $endDate   = (string) $this->request->getGet('end_date');
        $status    = (string) $this->request->getGet('status');

        $query = $orderModel->withSummary();

        if ($startDate !== '') {
            $query->where('DATE(orders.order_date) >=', $startDate);
        }
        if ($endDate !== '') {
            $query->where('DATE(orders.order_date) <=', $endDate);
        }
        if (in_array($status, ['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $query->where('orders.order_status', $status);
        }

        $orders = $query->orderBy('orders.order_date', 'DESC')->findAll();

        $totalRevenue  = 0.0;
        $verifiedCount = 0;
        foreach ($orders as $o) {
            if ($o['order_status'] !== 'cancelled' && ($o['payment_status'] ?? '') === 'verified') {
                $totalRevenue += (float) $o['total'];
                $verifiedCount++;
            }
        }

        return view('admin/reports/index', [
            'title'         => 'Laporan Penjualan — Admin ShopEase',
            'activePage'    => 'admin_reports',
            'orders'        => $orders,
            'totalOrders'   => count($orders),
            'verifiedCount' => $verifiedCount,
            'totalRevenue'  => $totalRevenue,
            'filters'       => [
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'status'     => $status,
            ],
        ]);
    }
}
