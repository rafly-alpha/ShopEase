<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->select('categories.*, COUNT(products.id) as product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.id', 'DESC')
            ->findAll();

        return view('admin/categories/index', [
            'title'      => 'Manajemen Kategori — Admin ShopEase',
            'activePage' => 'admin_categories',
            'categories' => $categories,
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/form', [
            'title'      => 'Tambah Kategori — Admin ShopEase',
            'activePage' => 'admin_categories',
            'category'   => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'is_active'   => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $name          = trim((string) $this->request->getPost('name'));
        $slug          = $this->generateUniqueSlug($categoryModel, $name);

        $categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to('/admin/categories')->with('success', "Kategori '{$name}' berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'      => 'Edit Kategori — Admin ShopEase',
            'activePage' => 'admin_categories',
            'category'   => $category,
        ]);
    }

    public function update(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'is_active'   => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = $name !== $category['name']
            ? $this->generateUniqueSlug($categoryModel, $name, $id)
            : $category['slug'];

        $categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to('/admin/categories')->with('success', "Kategori '{$name}' berhasil diperbarui.");
    }

    public function delete(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $productModel = new ProductModel();
        if ($productModel->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk terkait. Nonaktifkan kategori sebagai gantinya.');
        }

        $categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', "Kategori '{$category['name']}' berhasil dihapus.");
    }

    private function generateUniqueSlug(CategoryModel $model, string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'kategori';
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
