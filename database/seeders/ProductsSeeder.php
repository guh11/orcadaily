<?php 
namespace Database\Seeders; 
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\DB;  
class ProductsSeeder extends Seeder 
{ 
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'category_name' => 'Ampela',
                'name' => 'Frozen Food Hati Ampela',
                'description' => 'Olahan Hati Ampela beku kemasan 90 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok dimasak kuah, tumis pedas, atau digoreng sesuai selera.',
                'price' => 6000,
                'stock' => 5,
                'weight_gram' => 100,
                'image' => 'asset/img/AMPELA HATI 100gr.png',
            ],
            [
                'category_name' => 'Ayam',
                'name' => 'Frozen Food Ceker',
                'description' => 'Olahan ceker beku kemasan 25 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok dimasak kuah, tumis pedas, atau digoreng sesuai selera.',
                'price' => 5000,
                'stock' => 6,
                'weight_gram' => 10,
                'image' => 'asset/img/CEKER 10pcs.png',
            ],
            [
                'category_name' => 'Ayam',
                'name' => 'Frozen Food Ayam',
                'description' => 'Olahan ayam beku kemasan 200 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok digoreng atau dipanggang sesuai selera.',
                'price' => 2000,
                'stock' => 4,
                'weight_gram' => 4,
                'image' => 'asset/img/AYAM 4potong.png',
            ],
            [
                'category_name' => 'Sapi',
                'name' => 'Frozen Food Paru Sapi',
                'description' => 'Olahan paru sapi beku kemasan 90 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok dimasak kuah, tumis pedas, atau digoreng sesuai selera.',
                'price' => 6000,
                'stock' => 8,
                'weight_gram' => 100,
                'image' => 'asset/img/PARU SAPI 100gr.png',
            ],
            [
                'category_name' => 'Tahu',
                'name' => 'Frozen Food Tahu',
                'description' => 'Olahan tahu beku kemasan 60 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok digoreng, ditumis, atau dimasak kuah sesuai selera.',
                'price' => 60000,
                'stock' => 90,
                'weight_gram' => 3,
                'image' => 'asset/img/TAHU 3pcs.png',
            ],
            [
                'category_name' => 'Tempe',
                'name' => 'Frozen Food Tempe',
                'description' => 'Olahan tempe beku kemasan 60 gram yang praktis disimpan di freezer dan mudah diolah untuk lauk harian. Cocok digoreng, ditumis, atau dipanggang sesuai selera.',
                'price' => 60000,
                'stock' => 9,
                'weight_gram' => 4,
                'image' => 'asset/img/TEMPE 4pcs.jpg',
            ],
            [
                'category_name' => 'Sambal',
                'name' => 'Sambal Bawang',
                'description' => 'Sambal bawang kemasan 20 gram dengan cita rasa gurih pedas yang praktis sebagai pelengkap lauk harian. Cocok dinikmati bersama ayam goreng, lauk beku, atau aneka hidangan rumahan.',
                'price' => 30000,
                'stock' => 7,
                'weight_gram' => 20,
                'image' => 'asset/img/SAMBAL BAWANG.jpg',
            ],
            [
                'category_name' => 'Sambal',
                'name' => 'Sambal Terasi',
                'description' => 'Sambal terasi kemasan 20 gram dengan cita rasa gurih pedas khas terasi yang praktis sebagai pelengkap lauk harian. Cocok dinikmati bersama ayam goreng, lauk beku, atau aneka hidangan rumahan.',
                'price' => 30000,
                'stock' => 8,
                'weight_gram' => 20,
                'image' => 'asset/img/SAMBAL TERASI.jpg',
            ],
        ]);
        foreach (DB::table('products')->distinct()->pluck('category_name') as $name) {
            DB::table('categories')->insertOrIgnore([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
} 