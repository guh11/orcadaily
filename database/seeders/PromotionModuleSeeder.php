<?php

namespace Database\Seeders;

use App\Models\ProductReview;
use App\Models\Products;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class PromotionModuleSeeder extends Seeder
{
    public function run(): void
    {
        $products = Products::orderBy('id')->get()->values();

        if ($products->isEmpty()) {
            $this->command?->warn('Tabel products kosong, jalankan ProductsSeeder terlebih dahulu.');

            return;
        }

        $this->seedPromotions($products);
        $this->seedVouchers();
        $this->seedReviews($products);
    }

    private function seedPromotions($products): void
    {
        $promotions = [
            ['type' => 'flash_sale', 'discount_type' => 'percentage', 'discount_value' => 35, 'flash_stock' => 20, 'sold_count' => 4, 'hours' => 5],
            ['type' => 'flash_sale', 'discount_type' => 'percentage', 'discount_value' => 30, 'flash_stock' => 15, 'sold_count' => 9, 'hours' => 5],
            ['type' => 'flash_sale', 'discount_type' => 'percentage', 'discount_value' => 25, 'flash_stock' => 12, 'sold_count' => 3, 'hours' => 5],
            ['type' => 'flash_sale', 'discount_type' => 'fixed', 'discount_value' => 1500, 'flash_stock' => 10, 'sold_count' => 7, 'hours' => 5],
            ['type' => 'deal_of_the_day', 'discount_type' => 'percentage', 'discount_value' => 20, 'hours' => 24],
            ['type' => 'deal_of_the_day', 'discount_type' => 'percentage', 'discount_value' => 15, 'hours' => 24],
            ['type' => 'special_promo', 'discount_type' => 'percentage', 'discount_value' => 10, 'hours' => 24 * 7],
            ['type' => 'special_promo', 'discount_type' => 'fixed', 'discount_value' => 3000, 'hours' => 24 * 7],
            ['type' => 'special_promo', 'discount_type' => 'percentage', 'discount_value' => 12, 'hours' => 24 * 7],
        ];

        foreach ($promotions as $index => $promo) {
            $product = $products[$index % $products->count()];

            Promotion::updateOrCreate(
                ['title' => Promotion::TYPES[$promo['type']] . ' ' . $product->name],
                [
                    'product_id' => $product->id,
                    'type' => $promo['type'],
                    'discount_type' => $promo['discount_type'],
                    'discount_value' => $promo['discount_value'],
                    'flash_stock' => $promo['flash_stock'] ?? null,
                    'sold_count' => $promo['sold_count'] ?? 0,
                    'start_date' => now()->subHour(),
                    'end_date' => now()->addHours($promo['hours']),
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedVouchers(): void
    {
        $vouchers = [
            ['code' => 'ORCAHIJAU', 'description' => 'Diskon 20% untuk semua lauk beku Orca Daily', 'discount_type' => 'percentage', 'discount_value' => 20, 'min_purchase' => 50000, 'max_discount' => 25000, 'quota' => 100, 'used_count' => 12],
            ['code' => 'HEMATBATAM', 'description' => 'Potongan langsung untuk pelanggan Batam', 'discount_type' => 'fixed', 'discount_value' => 15000, 'min_purchase' => 80000, 'max_discount' => null, 'quota' => 50, 'used_count' => 7],
            ['code' => 'LAUKPRAKTIS', 'description' => 'Diskon 10% belanja lauk praktis harian', 'discount_type' => 'percentage', 'discount_value' => 10, 'min_purchase' => 30000, 'max_discount' => 10000, 'quota' => 200, 'used_count' => 31],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(
                ['code' => $voucher['code']],
                $voucher + ['valid_until' => now()->endOfMonth()->addMonth(), 'is_active' => true]
            );
        }
    }

    private function seedReviews($products): void
    {
        $customers = collect([
            ['name' => 'Dina Novita', 'email' => 'dina@gmail.com'],
            ['name' => 'Rizal Santoso', 'email' => 'rizal@gmail.com'],
            ['name' => 'Ayu Lestari', 'email' => 'ayu@gmail.com'],
            ['name' => 'Budi Hartono', 'email' => 'budi@gmail.com'],
        ])->map(fn ($data) => User::firstOrCreate(
            ['email' => $data['email']],
            $data + ['password' => '123', 'role' => 'customer']
        ));

        $comments = [
            [5, 'Bumbunya meresap sampai ke dalam dan teksturnya empuk. Praktis banget buat stok lauk di freezer.'],
            [5, 'Pengiriman cepat, kemasan rapi, dan masih beku sempurna saat sampai di rumah. Anak-anak suka.'],
            [4, 'Rasanya gurih dan tidak terlalu asin. Porsinya pas untuk makan malam cepat.'],
            [5, 'Sudah beberapa kali repeat order, kualitasnya konsisten. Harga juga bersahabat.'],
            [4, 'Enak dan mudah diolah, cukup digoreng sebentar. Semoga pilihan variannya bertambah.'],
            [3, 'Rasa oke, tapi kemasannya sedikit penyok waktu sampai. Isinya tetap aman.'],
        ];

        foreach ($products->take(6) as $productIndex => $product) {
            foreach ($customers as $customerIndex => $customer) {
                if (($productIndex + $customerIndex) % 3 === 2) {
                    continue;
                }

                [$rating, $comment] = $comments[($productIndex + $customerIndex) % count($comments)];

                ProductReview::updateOrCreate(
                    ['product_id' => $product->id, 'user_id' => $customer->id],
                    [
                        'rating' => $rating,
                        'comment' => $comment,
                        'is_featured' => $rating === 5 && $customerIndex < 2 && $productIndex < 3,
                    ]
                );
            }
        }
    }
}
