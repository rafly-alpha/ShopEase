<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index(): string
    {
        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $items         = (new CartItemModel())->getItemsWithProduct((int) $cart['id']);

        $subtotal = 0.0;
        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        return view('frontend/cart', [
            'title'      => 'Keranjang Belanja — ShopEase Online Store',
            'activePage' => 'cart',
            'items'      => $items,
            'subtotal'   => $subtotal,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) $this->request->getPost('quantity'));

        $product = (new ProductModel())->find($productId);
        if (! $product || $product['status'] !== 'active') {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau sedang nonaktif.');
        }

        if ((int) $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Stok produk sedang habis.');
        }

        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $existing = $cartItemModel
            ->where('cart_id', $cart['id'])
            ->where('product_id', $productId)
            ->first();

        $newQty = $existing ? ((int) $existing['quantity'] + $qty) : $qty;

        // BR-003: Kuantitas tidak boleh melebihi stok tersedia
        if ($newQty > (int) $product['stock']) {
            return redirect()->back()->with('error', "Kuantitas melebihi stok tersedia ({$product['stock']} unit).");
        }

        if ($existing) {
            $cartItemModel->update($existing['id'], ['quantity' => $newQty]);
        } else {
            $cartItemModel->insert([
                'cart_id'    => $cart['id'],
                'product_id' => $productId,
                'quantity'   => $newQty,
            ]);
        }

        return redirect()->to('/cart')->with('success', "'{$product['name']}' berhasil ditambahkan ke keranjang.");
    }

    public function update(int $itemId)
    {
        $qty = (int) $this->request->getPost('quantity');
        if ($qty < 1) {
            return redirect()->to('/cart')->with('error', 'Kuantitas minimal 1.');
        }

        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $item = $cartItemModel
            ->where('id', $itemId)
            ->where('cart_id', $cart['id'])
            ->first();

        if (! $item) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = (new ProductModel())->find($item['product_id']);
        if (! $product || $product['status'] !== 'active') {
            $cartItemModel->delete($itemId);

            return redirect()->to('/cart')->with('error', 'Produk sudah nonaktif dan dihapus dari keranjang.');
        }

        if ($qty > (int) $product['stock']) {
            return redirect()->to('/cart')->with('error', "Stok maksimal untuk '{$product['name']}' adalah {$product['stock']} unit.");
        }

        $cartItemModel->update($itemId, ['quantity' => $qty]);

        return redirect()->to('/cart')->with('success', 'Kuantitas keranjang berhasil diperbarui.');
    }

    public function remove(int $itemId)
    {
        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $cartItemModel->where('id', $itemId)->where('cart_id', $cart['id'])->delete();

        return redirect()->to('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
