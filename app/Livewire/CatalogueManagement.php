<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CatalogueManagement extends Component
{
    use WithPagination, WithFileUploads;

    // Filters
    public $search = '';
    public $filterCategory = '';
    
    // Product Modal State
    public $showProductModal = false;
    public $isEditing = false;
    public $editingProductId = null;
    
    public $product = [
        'name' => '',
        'category_id' => '',
        'price' => 0,
        'unit' => 'Unité',
        'min_quantity' => 1,
        'stock' => 0,
        'is_active' => true,
    ];
    public $productImage; // File upload
    
    // CSV Import State
    public $showImportModal = false;
    public $csvFile;

    // Category Modal State
    public $showCategoryModal = false;
    public $categoryForm = [
        'name' => '',
        'parent_id' => '',
    ];

    public function mount()
    {
        if (!session()->has('catalogue_categories')) {
            session()->put('catalogue_categories', $this->getMockCategories());
        }
        if (!session()->has('catalogue_products')) {
            session()->put('catalogue_products', $this->getMockProducts());
        }
    }

    private function getCategories()
    {
        return session()->get('catalogue_categories', $this->getMockCategories());
    }

    private function getProducts()
    {
        return session()->get('catalogue_products', $this->getMockProducts());
    }

    public function openCreateModal()
    {
        $this->reset('product', 'productImage', 'isEditing', 'editingProductId');
        $this->product['is_active'] = true;
        $this->product['unit'] = 'Unité';
        $this->product['min_quantity'] = 1;
        $this->product['category_id'] = '';
        $this->showProductModal = true;
    }

    public function editProduct($id)
    {
        $this->resetValidation();
        $products = collect($this->getProducts());
        $p = $products->firstWhere('id', $id);
        
        if ($p) {
            $categories = collect($this->getCategories());
            $cat = $categories->firstWhere('name', $p['category']);
            $catId = $cat ? $cat['id'] : '';

            $this->product = [
                'name' => $p['name'],
                'category_id' => $catId,
                'price' => $p['price'],
                'unit' => $p['unit'],
                'min_quantity' => $p['min_quantity'],
                'stock' => $p['stock'],
                'is_active' => $p['is_active'],
            ];
            
            $this->isEditing = true;
            $this->editingProductId = $id;
            $this->showProductModal = true;
        }
    }

    public function saveProduct()
    {
        $this->validate([
            'product.name' => 'required|string|max:255',
            'product.category_id' => 'required',
            'product.price' => 'required|numeric|min:0',
            'product.min_quantity' => 'required|numeric|min:1',
            'product.stock' => 'required|numeric|min:0',
            'productImage' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $products = $this->getProducts();
        $categories = collect($this->getCategories());
        $cat = $categories->firstWhere('id', $this->product['category_id']);
        $categoryName = $cat ? $cat['name'] : 'Inconnue';

        if ($this->isEditing) {
            foreach ($products as &$p) {
                if ($p['id'] == $this->editingProductId) {
                    $p['name'] = $this->product['name'];
                    $p['category'] = $categoryName;
                    $p['price'] = floatval($this->product['price']);
                    $p['unit'] = $this->product['unit'];
                    $p['min_quantity'] = intval($this->product['min_quantity']);
                    $p['stock'] = intval($this->product['stock']);
                    $p['is_active'] = $this->product['is_active'];
                }
            }
        } else {
            $newId = count($products) > 0 ? max(array_column($products, 'id')) + 1 : 101;
            $products[] = [
                'id' => $newId,
                'name' => $this->product['name'],
                'category' => $categoryName,
                'price' => floatval($this->product['price']),
                'unit' => $this->product['unit'],
                'min_quantity' => intval($this->product['min_quantity']),
                'stock' => intval($this->product['stock']),
                'is_active' => $this->product['is_active'],
            ];
        }

        session()->put('catalogue_products', $products);
        
        session()->flash('message', $this->isEditing ? 'Produit mis à jour.' : 'Produit ajouté avec succès.');
        $this->showProductModal = false;
    }

    public function toggleActive($id, $currentStatus)
    {
        $products = $this->getProducts();
        foreach ($products as &$p) {
            if ($p['id'] == $id) {
                $p['is_active'] = !$currentStatus;
            }
        }
        session()->put('catalogue_products', $products);
        session()->flash('message', 'Statut du produit modifié.');
    }

    public function openImportModal()
    {
        $this->reset('csvFile');
        $this->showImportModal = true;
    }

    public function importCsv()
    {
        $this->validate([
            'csvFile' => 'required|file|mimes:csv,txt|max:5120', // 5MB Max
        ]);

        session()->flash('message', 'Importation CSV réussie (Simulation).');
        $this->showImportModal = false;
    }

    public function openCategoryModal()
    {
        $this->reset('categoryForm');
        $this->showCategoryModal = true;
    }

    public function saveCategory()
    {
        $this->validate([
            'categoryForm.name' => 'required|string|max:255',
            'categoryForm.parent_id' => 'nullable',
        ]);

        $categories = $this->getCategories();
        $newId = count($categories) > 0 ? max(array_column($categories, 'id')) + 1 : 1;
        $parentId = $this->categoryForm['parent_id'] ? intval($this->categoryForm['parent_id']) : null;

        $categories[] = [
            'id' => $newId,
            'name' => $this->categoryForm['name'],
            'parent_id' => $parentId,
        ];

        session()->put('catalogue_categories', $categories);
        session()->flash('message', 'Catégorie ajoutée avec succès.');
        $this->showCategoryModal = false;
    }

    private function getMockProducts()
    {
        return [
            ['id' => 101, 'name' => 'Boisson Gazeuse 1L (Fardeau de 6)', 'category' => 'Boissons', 'price' => 720, 'unit' => 'Fardeau', 'min_quantity' => 10, 'stock' => 1500, 'is_active' => true],
            ['id' => 102, 'name' => 'Jus d\'Orange 2L', 'category' => 'Boissons', 'price' => 200, 'unit' => 'Bouteille', 'min_quantity' => 5, 'stock' => 500, 'is_active' => true],
            ['id' => 103, 'name' => 'Lait en poudre 500g', 'category' => 'Produits Laitiers', 'price' => 450, 'unit' => 'Boîte', 'min_quantity' => 12, 'stock' => 0, 'is_active' => false],
            ['id' => 104, 'name' => 'Farine 1kg', 'category' => 'Epicerie', 'price' => 80, 'unit' => 'Sachet', 'min_quantity' => 20, 'stock' => 2000, 'is_active' => true],
        ];
    }

    private function getMockCategories()
    {
        return [
            ['id' => 1, 'name' => 'Boissons', 'parent_id' => null],
            ['id' => 2, 'name' => 'Jus', 'parent_id' => 1],
            ['id' => 3, 'name' => 'Produits Laitiers', 'parent_id' => null],
            ['id' => 4, 'name' => 'Epicerie', 'parent_id' => null],
        ];
    }

    public function render()
    {
        $products = collect($this->getProducts());

        if ($this->search) {
            $products = $products->filter(function($p) {
                return stripos($p['name'], $this->search) !== false;
            });
        }
        if ($this->filterCategory) {
            $products = $products->where('category', $this->filterCategory);
        }

        return view('livewire.catalogue-management', [
            'products' => $products,
            'categories' => $this->getCategories(),
        ])->layout('layouts.app');
    }
}

