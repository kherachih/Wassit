<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;

class ExcelImportService
{
    /**
     * Import products from CSV content / array data
     */
    public static function importFromRows(array $rows, int $supplierId): int
    {
        $importedCount = 0;
        foreach ($rows as $row) {
            if (empty($row['name']) || empty($row['price'])) {
                continue;
            }

            $categoryName = $row['category'] ?? 'Général';
            $category = Category::firstOrCreate(['name' => $categoryName]);

            Product::create([
                'name' => $row['name'],
                'description' => $row['description'] ?? '',
                'category_id' => $category->id,
                'supplier_id' => $supplierId,
                'price' => floatval($row['price']),
                'unit' => $row['unit'] ?? 'Unité',
                'min_quantity' => intval($row['min_quantity'] ?? 1),
                'stock' => intval($row['stock'] ?? 100),
                'pallet_size' => intval($row['pallet_size'] ?? 1),
                'is_active' => true,
            ]);

            $importedCount++;
        }

        return $importedCount;
    }
}
