<?php

namespace App\Controllers;

use App\Models\UserModel;

class CustomerController extends BaseController
{
    public function dashboard(): string
    {
        $userModel = new UserModel();
        $user      = $userModel->find(session()->get('user_id'));

        return view('frontend/dashboard', [
            'title'      => 'Dashboard Pelanggan — ShopEase Online Store',
            'activePage' => 'dashboard',
            'user'       => $user,
        ]);
    }
}
