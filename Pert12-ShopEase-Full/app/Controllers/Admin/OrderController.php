<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AddressModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orderModel = new OrderModel();
        $status     = (string) $this->request->getGet('status');

        $query = $orderModel->withSummary();
        if (in_array($status, ['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $query->where('orders.order_status', $status);
        }

        $orders = $query->orderBy('orders.id', 'DESC')->paginate(10, 'orders');

        return view('admin/orders/index', [
            'title'      => 'Manajemen Pesanan — ShopEase',
            'activePage' => 'admin_orders',
            'orders'     => $orders,
            'pager'      => $orderModel->pager,
            'status'     => $status,
        ]);
    }

    public function show(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->withSummary()->where('orders.id', $id)->first();

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items    = (new OrderItemModel())->where('order_id', $id)->findAll();
        $address  = (new AddressModel())->find($order['address_id']);
        $payment  = (new PaymentModel())->where('order_id', $id)->first();
        $shipment = (new ShipmentModel())->where('order_id', $id)->first();

        return view('admin/orders/show', [
            'title'      => 'Detail Pesanan ' . $order['order_number'] . ' — ShopEase',
            'activePage' => 'admin_orders',
            'order'      => $order,
            'items'      => $items,
            'address'    => $address,
            'payment'    => $payment,
            'shipment'   => $shipment,
        ]);
    }

    // Verifikasi Pembayaran (Hanya Admin — BR-007)
    public function verifyPayment(int $id)
    {
        $action = (string) $this->request->getPost('action');
        if (! in_array($action, ['approve', 'reject'], true)) {
            return redirect()->back()->with('error', 'Aksi verifikasi tidak valid.');
        }

        $orderModel   = new OrderModel();
        $paymentModel = new PaymentModel();
        $order        = $orderModel->find($id);
        $payment      = $paymentModel->where('order_id', $id)->first();

        if (! $order || ! $payment) {
            return redirect()->to('/admin/orders')->with('error', 'Data pesanan/pembayaran tidak ditemukan.');
        }

        $now = date('Y-m-d H:i:s');

        if ($action === 'approve') {
            $paymentModel->update($payment['id'], [
                'payment_status' => 'verified',
                'verified_by'    => session()->get('user_id'),
                'verified_at'    => $now,
            ]);
            $orderModel->update($id, ['order_status' => 'processing']);

            return redirect()->to('/admin/orders/' . $id)
                ->with('success', 'Pembayaran berhasil diverifikasi. Status pesanan diperbarui menjadi Diproses.');
        }

        $paymentModel->update($payment['id'], [
            'payment_status' => 'rejected',
            'verified_by'    => session()->get('user_id'),
            'verified_at'    => $now,
        ]);
        $orderModel->update($id, ['order_status' => 'pending_payment']);

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang bukti pembayaran.');
    }

    // Pembaruan Pengiriman & Status Pesanan (Admin & Operator — FR-016)
    public function updateShipment(int $id)
    {
        $orderModel    = new OrderModel();
        $shipmentModel = new ShipmentModel();
        $order         = $orderModel->find($id);
        $shipment      = $shipmentModel->where('order_id', $id)->first();

        if (! $order || ! $shipment) {
            return redirect()->to('/admin/orders')->with('error', 'Data pesanan tidak ditemukan.');
        }

        $rules = [
            'courier'         => 'permit_empty|max_length[60]',
            'tracking_number' => 'permit_empty|max_length[80]',
            'shipment_status' => 'required|in_list[pending,packing,shipped,delivered]',
            'order_status'    => 'required|in_list[pending_payment,waiting_verification,processing,shipped,completed,cancelled]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newOrderStatus    = (string) $this->request->getPost('order_status');
        $newShipmentStatus = (string) $this->request->getPost('shipment_status');
        $courier           = trim((string) $this->request->getPost('courier')) ?: null;
        $trackingNumber    = trim((string) $this->request->getPost('tracking_number')) ?: null;
        $now               = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Jika dibatalkan dari status non-cancelled, kembalikan stok produk
            if ($newOrderStatus === 'cancelled' && $order['order_status'] !== 'cancelled') {
                $items        = (new OrderItemModel())->where('order_id', $id)->findAll();
                $productModel = new ProductModel();
                foreach ($items as $item) {
                    $prod = $productModel->find($item['product_id']);
                    if ($prod) {
                        $productModel->update($prod['id'], [
                            'stock' => (int) $prod['stock'] + (int) $item['quantity'],
                        ]);
                    }
                }
            }

            $shipmentUpdate = [
                'courier'         => $courier,
                'tracking_number' => $trackingNumber,
                'shipment_status' => $newShipmentStatus,
            ];
            if ($newShipmentStatus === 'shipped' && empty($shipment['shipped_at'])) {
                $shipmentUpdate['shipped_at'] = $now;
            }
            if ($newShipmentStatus === 'delivered' && empty($shipment['delivered_at'])) {
                $shipmentUpdate['delivered_at'] = $now;
            }

            $shipmentModel->update($shipment['id'], $shipmentUpdate);
            $orderModel->update($id, ['order_status' => $newOrderStatus]);

            $db->transCommit();

            return redirect()->to('/admin/orders/' . $id)
                ->with('success', 'Status pesanan dan informasi pengiriman berhasil diperbarui.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}
