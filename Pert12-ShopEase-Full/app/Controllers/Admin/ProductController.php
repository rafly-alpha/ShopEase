<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = (string) $this->request->getGet('category_id');
        $status     = (string) $this->request->getGet('status');

        $query = $productModel->withCategory();

        if ($keyword !== '') {
            $query->like('products.name', $keyword);
        }
        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $query->where('products.category_id', (int) $categoryId);
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('products.status', $status);
        }

        $products = $query->orderBy('products.id', 'DESC')->paginate(8, 'products');

        return view('admin/products/index', [
            'title'      => 'Manajemen Produk — Admin ShopEase',
            'activePage' => 'admin_products',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'filters'    => [
                'q'           => $keyword,
                'category_id' => $categoryId,
                'status'      => $status,
            ],
        ]);
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/products/form', [
            'title'      => 'Tambah Produk — Admin ShopEase',
            'activePage' => 'admin_products',
            'product'    => null,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'description' => 'permit_empty|max_length[2000]',
            'image'       => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $name         = trim((string) $this->request->getPost('name'));
        $imageName    = $this->handleImageUpload();

        $productModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $this->generateUniqueSlug($productModel, $name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', "Produk '{$name}' berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $product       = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'      => 'Edit Produk — Admin ShopEase',
            'activePage' => 'admin_products',
            'product'    => $product,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'description' => 'permit_empty|max_length[2000]',
            'image'       => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name      = trim((string) $this->request->getPost('name'));
        $imageName = $this->handleImageUpload($product['image']);
        $slug      = $name !== $product['name']
            ? $this->generateUniqueSlug($productModel, $name, $id)
            : $product['slug'];

        $productModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', "Produk '{$name}' berhasil diperbarui.");
    }

    public function delete(int $id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        // Lindungi produk yang sudah direferensikan oleh transaksi (PRD 11.1)
        $orderItemModel = new OrderItemModel();
        if ($orderItemModel->where('product_id', $id)->countAllResults() > 0) {
            $productModel->update($id, ['status' => 'inactive']);

            return redirect()->to('/admin/products')
                ->with('success', "Produk '{$product['name']}' sudah tercatat pada riwayat transaksi, sehingga statusnya diubah menjadi Nonaktif.");
        }

        if (! empty($product['image'])) {
            $oldPath = FCPATH . 'uploads/products/' . $product['image'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $productModel->delete($id);

        return redirect()->to('/admin/products')->with('success', "Produk '{$product['name']}' berhasil dihapus.");
    }

    private function handleImageUpload(?string $existingImage = null): ?string
    {
        $file = $this->request->getFile('image');
        if (! $file || ! $file->isValid() || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $existingImage;
        }

        $targetDir = FCPATH . 'uploads/products';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        if ($existingImage) {
            $oldPath = $targetDir . DIRECTORY_SEPARATOR . $existingImage;
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        return $newName;
    }

    private function generateUniqueSlug(ProductModel $model, string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'produk';
        $slug = $base;
        $i    = 1;

        while (true) {
            $builder = $model->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
