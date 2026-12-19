<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();

        // BR-006: Customer hanya dapat melihat pesanan yang dimilikinya
        $orders = $orderModel->withSummary()
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC')
            ->paginate(10, 'my_orders');

        return view('frontend/orders/index', [
            'title'      => 'Riwayat Pesanan — ShopEase Online Store',
            'activePage' => 'orders',
            'orders'     => $orders,
            'pager'      => $orderModel->pager,
        ]);
    }

    public function show(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();

        // BR-006: Validasi kepemilikan pesanan
        $order = $orderModel->withSummary()
            ->where('orders.id', $id)
            ->where('orders.user_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan atau bukan milik akun Anda.');
        }

        $items    = (new OrderItemModel())->where('order_id', $id)->findAll();
        $address  = (new AddressModel())->find($order['address_id']);
        $payment  = (new PaymentModel())->where('order_id', $id)->first();
        $shipment = (new ShipmentModel())->where('order_id', $id)->first();

        return view('frontend/orders/show', [
            'title'      => 'Detail Pesanan ' . $order['order_number'] . ' — ShopEase',
            'activePage' => 'orders',
            'order'      => $order,
            'items'      => $items,
            'address'    => $address,
            'payment'    => $payment,
            'shipment'   => $shipment,
        ]);
    }

    public function uploadPayment(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)) {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan ini tidak lagi menerima unggahan bukti pembayaran.');
        }

        $rules = [
            'method'     => 'required|max_length[60]',
            'proof_file' => 'uploaded[proof_file]|mime_in[proof_file,image/jpg,image/jpeg,image/png,application/pdf]|max_size[proof_file,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file      = $this->request->getFile('proof_file');
        $targetDir = FCPATH . 'uploads/payments';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('order_id', $id)->first();

        if ($payment) {
            if (! empty($payment['proof_file']) && is_file($targetDir . DIRECTORY_SEPARATOR . $payment['proof_file'])) {
                @unlink($targetDir . DIRECTORY_SEPARATOR . $payment['proof_file']);
            }
            $paymentModel->update($payment['id'], [
                'method'         => trim((string) $this->request->getPost('method')),
                'proof_file'     => $newName,
                'payment_status' => 'submitted',
            ]);
        }

        $orderModel->update($id, ['order_status' => 'waiting_verification']);

        return redirect()->to('/orders/' . $id)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi dari Administrator.');
    }

    public function complete(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (! $order || $order['order_status'] !== 'shipped') {
            return redirect()->to('/orders/' . $id)->with('error', 'Hanya pesanan berstatus Dikirim yang dapat diselesaikan.');
        }

        $orderModel->update($id, ['order_status' => 'completed']);
        $shipmentModel = new ShipmentModel();
        $shipment      = $shipmentModel->where('order_id', $id)->first();
        if ($shipment) {
            $shipmentModel->update($shipment['id'], [
                'shipment_status' => 'delivered',
                'delivered_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/orders/' . $id)
            ->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
    }
}
