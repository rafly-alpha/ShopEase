<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $keyword  = trim((string) $this->request->getGet('q'));
        $catSlug  = trim((string) $this->request->getGet('kategori'));
        $sort     = (string) $this->request->getGet('sort');

        // BR-002: Hanya produk berstatus active yang ditampilkan pada katalog customer
        $query = $productModel->withCategory()->where('products.status', 'active');

        if ($keyword !== '') {
            $query->groupStart()
                ->like('products.name', $keyword)
                ->orLike('products.description', $keyword)
                ->groupEnd();
        }

        if ($catSlug !== '') {
            $query->where('categories.slug', $catSlug);
        }

        match ($sort) {
            'price_asc'  => $query->orderBy('products.price', 'ASC'),
            'price_desc' => $query->orderBy('products.price', 'DESC'),
            'name_asc'   => $query->orderBy('products.name', 'ASC'),
            default      => $query->orderBy('products.id', 'DESC'),
        };

        $products = $query->paginate(8, 'catalog');

        return view('frontend/catalog', [
            'title'      => 'Katalog Produk — ShopEase Online Store',
            'activePage' => 'catalog',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => $categoryModel->getActiveWithCount(),
            'filters'    => [
                'q'        => $keyword,
                'kategori' => $catSlug,
                'sort'     => $sort,
            ],
        ]);
    }

    public function show(string $slug): string
    {
        $productModel = new ProductModel();
        $product      = $productModel->findActiveBySlug($slug);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sedang nonaktif.');
        }

        $related = $productModel->withCategory()
            ->where('products.status', 'active')
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->orderBy('products.id', 'DESC')
            ->findAll(4);

        return view('frontend/product_detail', [
            'title'      => $product['name'] . ' — ShopEase Online Store',
            'activePage' => 'catalog',
            'product'    => $product,
            'related'    => $related,
        ]);
    }
}
