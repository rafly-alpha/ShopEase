<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\UserModel;

class CustomerController extends BaseController
{
    public function dashboard(): string
    {
        $userId       = (int) session()->get('user_id');
        $user         = (new UserModel())->find($userId);
        $recentOrders = (new OrderModel())->withSummary()
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC')
            ->findAll(5);

        return view('frontend/dashboard', [
            'title'        => 'Dashboard Pelanggan — ShopEase Online Store',
            'activePage'   => 'dashboard',
            'user'         => $user,
            'recentOrders' => $recentOrders,
        ]);
    }
}
