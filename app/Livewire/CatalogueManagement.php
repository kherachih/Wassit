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
        // No session initialization needed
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
        $p = \App\Models\Product::find($id);
        
        if ($p) {
            $this->product = [
                'name' => $p->name,
                'category_id' => $p->category_id,
                'price' => $p->price,
                'unit' => $p->unit,
                'min_quantity' => $p->min_quantity,
                'stock' => $p->stock,
                'is_active' => $p->is_active,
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
            'product.category_id' => 'required|exists:categories,id',
            'product.price' => 'required|numeric|min:0',
            'product.min_quantity' => 'required|numeric|min:1',
            'product.stock' => 'required|numeric|min:0',
            'productImage' => 'nullable|image|max:2048', // 2MB Max
        ]);

        $imagePath = null;
        if ($this->productImage) {
            $imagePath = $this->productImage->store('products', 'public');
        }

        $data = [
            'name' => $this->product['name'],
            'category_id' => $this->product['category_id'],
            'price' => floatval($this->product['price']),
            'unit' => $this->product['unit'],
            'min_quantity' => intval($this->product['min_quantity']),
            'stock' => intval($this->product['stock']),
            'is_active' => $this->product['is_active'],
        ];

        if ($imagePath) {
            $data['image_path'] = $imagePath;
        }

        if ($this->isEditing) {
            \App\Models\Product::where('id', $this->editingProductId)->update($data);
        } else {
            \App\Models\Product::create($data);
        }
        
        session()->flash('message', $this->isEditing ? 'Produit mis à jour.' : 'Produit ajouté avec succès.');
        $this->showProductModal = false;
    }

    public function toggleActive($id, $currentStatus)
    {
        \App\Models\Product::where('id', $id)->update(['is_active' => !$currentStatus]);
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
            'csvFile' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $this->csvFile->getRealPath();
        $file = fopen($path, 'r');
        $header = fgetcsv($file);
        $rows = [];

        while (($data = fgetcsv($file)) !== false) {
            $rows[] = [
                'name' => $data[0] ?? '',
                'category' => $data[1] ?? 'Général',
                'price' => $data[2] ?? 0,
                'unit' => $data[3] ?? 'Unité',
                'min_quantity' => $data[4] ?? 1,
                'stock' => $data[5] ?? 100,
                'pallet_size' => $data[6] ?? 1,
            ];
        }
        fclose($file);

        $supplierId = auth()->id();
        $count = \App\Services\ExcelImportService::importFromRows($rows, $supplierId);

        session()->flash('message', "Importation réussie : $count produits importés avec succès.");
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
            'categoryForm.parent_id' => 'nullable|exists:categories,id',
        ]);

        $parentId = $this->categoryForm['parent_id'] ? intval($this->categoryForm['parent_id']) : null;

        \App\Models\Category::create([
            'name' => $this->categoryForm['name'],
            'parent_id' => $parentId,
        ]);

        session()->flash('message', 'Catégorie ajoutée avec succès.');
        $this->showCategoryModal = false;
    }

    public function render()
    {
        $productsQuery = \App\Models\Product::with('category');

        if ($this->search) {
            $productsQuery->where('name', 'like', '%' . $this->search . '%');
        }
        
        if ($this->filterCategory) {
            $productsQuery->whereHas('category', function($q) {
                $q->where('name', $this->filterCategory);
            });
        }

        $products = $productsQuery->get()->map(function($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category->name ?? 'Inconnue',
                'price' => $p->price,
                'unit' => $p->unit,
                'min_quantity' => $p->min_quantity,
                'stock' => $p->stock,
                'is_active' => $p->is_active,
            ];
        });

        $categories = \App\Models\Category::all()->map(function($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'parent_id' => $c->parent_id
            ];
        })->toArray();

        return view('livewire.catalogue-management', [
            'products' => collect($products),
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
