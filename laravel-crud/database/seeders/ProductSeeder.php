<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'sku' => 'DELL-XPS13',
                'description' => 'Laptop cao cấp Dell XPS 13 CPU Intel Core i7, RAM 16GB, SSD 512GB.',
                'price' => 29990000.00,
                'stock' => 15,
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'sku' => 'IP15PM-256',
                'description' => 'Điện thoại Apple iPhone 15 Pro Max 256GB chính hãng.',
                'price' => 31990000.00,
                'stock' => 25,
            ],
            [
                'name' => 'Bàn phím cơ Keychron K2',
                'sku' => 'KEY-K2-V2',
                'description' => 'Bàn phím cơ không dây Keychron K2 Version 2 LED RGB.',
                'price' => 1890000.00,
                'stock' => 50,
            ],
            [
                'name' => 'Chuột Logitech MX Master 3S',
                'sku' => 'LOGI-MX3S',
                'description' => 'Chuột không dây công thái học Logitech MX Master 3S.',
                'price' => 2490000.00,
                'stock' => 30,
            ],
            [
                'name' => 'Màn hình LG DualUp 28QP880',
                'sku' => 'LG-DUALUP-28',
                'description' => 'Màn hình thiết kế độc đáo LG DualUp 28 inch tỷ lệ 16:18.',
                'price' => 13500000.00,
                'stock' => 8,
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        // Tạo thêm 20 sản phẩm test ngẫu nhiên để test phân trang
        for ($i = 1; $i <= 20; $i++) {
            Product::create([
                'name' => 'Sản phẩm thử nghiệm ' . $i,
                'sku' => 'TEST-PROD-' . sprintf('%03d', $i),
                'description' => 'Mô tả chi tiết cho sản phẩm thử nghiệm số ' . $i,
                'price' => rand(100, 1000) * 10000,
                'stock' => rand(5, 100),
            ]);
        }
    }
}
