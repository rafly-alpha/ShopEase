<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;

class CheckoutController extends BaseController
{
    private const FLAT_SHIPPING_COST = 15000.00;

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $cart   = (new CartModel())->getOrCreateForUser($userId);
        $items  = (new CartItemModel())->getItemsWithProduct((int) $cart['id']);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        $addresses = (new AddressModel())
            ->where('user_id', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('frontend/checkout', [
            'title'        => 'Checkout Pesanan — ShopEase Online Store',
            'activePage'   => 'cart',
            'items'        => $items,
            'addresses'    => $addresses,
            'subtotal'     => $subtotal,
            'shippingCost' => self::FLAT_SHIPPING_COST,
            'total'        => $subtotal + self::FLAT_SHIPPING_COST,
        ]);
    }

    public function storeAddress()
    {
        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[100]',
            'phone'          => 'required|min_length[9]|max_length[25]',
            'address'        => 'required|min_length[8]|max_length[500]',
            'city'           => 'required|min_length[2]|max_length[100]',
            'province'       => 'required|min_length[2]|max_length[100]',
            'postal_code'    => 'required|min_length[4]|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId       = (int) session()->get('user_id');
        $addressModel = new AddressModel();

        $addressModel->insert([
            'user_id'        => $userId,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address'        => trim((string) $this->request->getPost('address')),
            'city'           => trim((string) $this->request->getPost('city')),
            'province'       => trim((string) $this->request->getPost('province')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => 1,
        ]);

        return redirect()->to('/checkout')->with('success', 'Alamat pengiriman baru berhasil disimpan.');
    }

    public function process()
    {
        $userId    = (int) session()->get('user_id');
        $addressId = (int) $this->request->getPost('address_id');
        $notes     = trim((string) $this->request->getPost('notes')) ?: null;

        $address = (new AddressModel())
            ->where('id', $addressId)
            ->where('user_id', $userId)
            ->first();

        if (! $address) {
            return redirect()->to('/checkout')->with('error', 'Silakan pilih atau tambahkan alamat pengiriman yang valid.');
        }

        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();
        $cartItems     = $cartItemModel->where('cart_id', $cart['id'])->findAll();

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        // BR-010: Pembuatan order, order_items, dan pengurangan stok berada dalam database transaction
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $productModel   = new ProductModel();
            $orderModel     = new OrderModel();
            $orderItemModel = new OrderItemModel();
            $paymentModel   = new PaymentModel();
            $shipmentModel  = new ShipmentModel();

            $subtotal      = 0.0;
            $preparedItems = [];

            // Validasi ulang stok & status produk di backend + hitung ulang subtotal dari harga DB (BR-003, BR-004, BR-005)
            foreach ($cartItems as $ci) {
                $product = $productModel->find($ci['product_id']);
                $qty     = (int) $ci['quantity'];

                if (! $product || $product['status'] !== 'active') {
                    throw new \RuntimeException('Salah satu produk di keranjang sudah tidak aktif.');
                }
                if ($qty < 1 || $qty > (int) $product['stock']) {
                    throw new \RuntimeException("Stok produk '{$product['name']}' tidak mencukupi (tersisa {$product['stock']} unit).");
                }

                $unitPrice    = (float) $product['price'];
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $preparedItems[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'], // Snapshot nama
                    'price'        => $unitPrice,       // Snapshot harga
                    'quantity'     => $qty,
                    'subtotal'     => $itemSubtotal,
                    'new_stock'    => (int) $product['stock'] - $qty,
                ];
            }

            $shippingCost = self::FLAT_SHIPPING_COST;
            $total        = $subtotal + $shippingCost;
            $orderNumber  = 'SE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            $orderId = $orderModel->insert([
                'user_id'       => $userId,
                'address_id'    => $addressId,
                'order_number'  => $orderNumber,
                'order_date'    => date('Y-m-d H:i:s'),
                'subtotal'      => $subtotal,
                'shipping_cost' => $shippingCost,
                'total'         => $total,
                'order_status'  => 'pending_payment',
                'notes'         => $notes,
            ], true);

            foreach ($preparedItems as $pi) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $pi['product_id'],
                    'product_name' => $pi['product_name'],
                    'price'        => $pi['price'],
                    'quantity'     => $pi['quantity'],
                    'subtotal'     => $pi['subtotal'],
                ]);

                // BR-009: Pengurangan stok setelah validasi
                $productModel->update($pi['product_id'], ['stock' => $pi['new_stock']]);
            }

            $paymentModel->insert([
                'order_id'       => $orderId,
                'method'         => 'Transfer Bank Manual',
                'amount'         => $total,
                'payment_status' => 'unpaid',
            ]);

            $shipmentModel->insert([
                'order_id'        => $orderId,
                'shipment_status' => 'pending',
            ]);

            // Kosongkan keranjang
            $cartItemModel->where('cart_id', $cart['id'])->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal disimpan.');
            }

            $db->transCommit();

            return redirect()
                ->to('/orders/' . $orderId)
                ->with('success', "Pesanan {$orderNumber} berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.");
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/checkout')->with('error', $e->getMessage());
        }
    }
}
