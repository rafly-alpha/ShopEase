<?php

use App\Models\CartItemModel;

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string $amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        return match ($status) {
            'pending_payment'      => '<span class="badge bg-warning text-dark">Menunggu Pembayaran</span>',
            'waiting_verification' => '<span class="badge bg-info text-dark">Menunggu Verifikasi</span>',
            'processing'           => '<span class="badge bg-primary">Diproses</span>',
            'shipped'              => '<span class="badge bg-indigo text-white" style="background:#4f46e5;">Dikirim</span>',
            'completed'            => '<span class="badge bg-success">Selesai</span>',
            'cancelled'            => '<span class="badge bg-danger">Dibatalkan</span>',
            default                => '<span class="badge bg-secondary">' . esc($status) . '</span>',
        };
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(?string $status): string
    {
        return match ($status) {
            'unpaid'    => '<span class="badge bg-secondary">Belum Dibayar</span>',
            'submitted' => '<span class="badge bg-info text-dark">Bukti Diunggah</span>',
            'verified'  => '<span class="badge bg-success">Terverifikasi</span>',
            'rejected'  => '<span class="badge bg-danger">Ditolak</span>',
            default     => '<span class="badge bg-secondary">-</span>',
        };
    }
}

if (! function_exists('shipment_status_badge')) {
    function shipment_status_badge(?string $status): string
    {
        return match ($status) {
            'pending'   => '<span class="badge bg-light text-dark border">Menunggu</span>',
            'packing'   => '<span class="badge bg-warning text-dark">Dikemas</span>',
            'shipped'   => '<span class="badge bg-primary">Dalam Pengiriman</span>',
            'delivered' => '<span class="badge bg-success">Terkirim</span>',
            default     => '<span class="badge bg-light text-dark border">-</span>',
        };
    }
}

if (! function_exists('category_visual')) {
    function category_visual(?string $slug): array
    {
        return match ($slug) {
            'elektronik'   => ['icon' => 'bi-laptop', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
            'fashion'      => ['icon' => 'bi-bag-check', 'bg' => '#fee2e2', 'color' => '#dc2626'],
            'aksesoris'    => ['icon' => 'bi-smartwatch', 'bg' => '#ede9fe', 'color' => '#7c3aed'],
            'rumah-tangga' => ['icon' => 'bi-house-heart', 'bg' => '#fef3c7', 'color' => '#d97706'],
            'kecantikan'   => ['icon' => 'bi-stars', 'bg' => '#fce7f3', 'color' => '#db2777'],
            default        => ['icon' => 'bi-box-seam', 'bg' => '#e2e8f0', 'color' => '#334155'],
        };
    }
}

if (! function_exists('current_cart_count')) {
    function current_cart_count(): int
    {
        if (! session()->get('isLoggedIn') || session()->get('user_role') !== 'customer') {
            return 0;
        }

        try {
            $cartItemModel = new CartItemModel();

            return $cartItemModel->getTotalQuantityForUser((int) session()->get('user_id'));
        } catch (\Throwable) {
            return 0;
        }
    }
}
