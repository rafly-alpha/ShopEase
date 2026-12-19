<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();

        $stats = [
            'total_users'     => $userModel->countAllResults(),
            'total_customers' => $userModel->countByRole('customer'),
            'total_operators' => $userModel->countByRole('operator'),
            'total_admins'    => $userModel->countByRole('admin'),
        ];

        $recentUsers = $userModel->orderBy('created_at', 'DESC')->findAll(6);

        return view('admin/dashboard', [
            'title'       => 'Panel ' . ucfirst((string) session()->get('user_role')) . ' — ShopEase Online Store',
            'activePage'  => 'admin_dashboard',
            'stats'       => $stats,
            'recentUsers' => $recentUsers,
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

        $label = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->to('/admin/users')
            ->with('success', "Status akun {$user['name']} berhasil {$label}.");
    }
}
