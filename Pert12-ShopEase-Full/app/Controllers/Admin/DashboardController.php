<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userModel     = new UserModel();
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $orderModel    = new OrderModel();

        $salesRow = $orderModel->selectSum('orders.total', 'total_sales')
            ->join('payments', 'payments.order_id = orders.id', 'inner')
            ->where('payments.payment_status', 'verified')
            ->where('orders.order_status !=', 'cancelled')
            ->first();

        $stats = [
            'total_products'   => $productModel->countAllResults(),
            'active_products'  => $productModel->where('status', 'active')->countAllResults(),
            'total_categories' => $categoryModel->countAllResults(),
            'total_customers'  => $userModel->countByRole('customer'),
            'total_orders'     => $orderModel->countAllResults(),
            'waiting_verify'   => $orderModel->where('order_status', 'waiting_verification')->countAllResults(),
            'total_sales'      => (float) ($salesRow['total_sales'] ?? 0),
        ];

        $recentOrders = $orderModel->withSummary()
            ->orderBy('orders.id', 'DESC')
            ->findAll(6);

        return view('admin/dashboard', [
            'title'        => 'Dashboard ' . ucfirst((string) session()->get('user_role')) . ' — ShopEase',
            'activePage'   => 'admin_dashboard',
            'stats'        => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function users(): string
    {
        $userModel = new UserModel();
        $users     = $userModel->orderBy('id', 'ASC')->findAll();

        return view('admin/users', [
            'title'      => 'Manajemen Pengguna — Admin ShopEase',
            'activePage' => 'admin_users',
            'users'      => $users,
        ]);
    }

    public function toggleStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $newStatus = (int) $user['is_active'] === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        return redirect()
            ->to('/admin/users')
            ->with('success', "Status akun {$user['name']} berhasil diperbarui.");
    }
}
