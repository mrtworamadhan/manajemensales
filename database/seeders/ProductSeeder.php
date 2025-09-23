<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama agar tidak duplikat
        Product::truncate();

        $products = [
            [
                'name' => 'Gudang Garam Surya 12',
                'brand' => 'Gudang Garam',
                'description' => 'Kretek filter legendaris dengan cita rasa mantap dan khas.',
                'price_satuan' => 25000, 'price_pak' => 25000, 'price_karton' => 245000,
                'stock' => 100
            ],
            [
                'name' => 'Djarum Super 12',
                'brand' => 'Djarum',
                'description' => 'Perpaduan tembakau dan cengkeh berkualitas tinggi, memberikan pengalaman merokok yang tak tergantikan.',
                'price_satuan' => 24000, 'price_pak' => 24000, 'price_karton' => 235000,
                'stock' => 120
            ],
            [
                'name' => 'Sampoerna A Mild 16',
                'brand' => 'Sampoerna',
                'description' => 'Rokok Low Tar Low Nicotine pertama di Indonesia, tetap dengan rasa yang premium.',
                'price_satuan' => 35000, 'price_pak' => 35000, 'price_karton' => 345000,
                'stock' => 80
            ],
            [
                'name' => 'LA Lights 16',
                'brand' => 'Djarum',
                'description' => 'Sensasi merokok yang ringan dan modern untuk generasi muda.',
                'price_satuan' => 33000, 'price_pak' => 33000, 'price_karton' => 325000,
                'stock' => 90
            ],
            [
                'name' => 'Marlboro Merah 20',
                'brand' => 'Marlboro',
                'description' => 'Rokok putih dengan rasa internasional yang kuat dan penuh.',
                'price_satuan' => 42000, 'price_pak' => 42000, 'price_karton' => 415000,
                'stock' => 70
            ],
            [
                'name' => 'Esse Change Grape 20',
                'brand' => 'Esse',
                'description' => 'Rokok dengan kapsul rasa anggur yang menyegarkan saat di-klik.',
                'price_satuan' => 38000, 'price_pak' => 38000, 'price_karton' => 375000,
                'stock' => 60
            ],
            [
                'name' => 'Clas Mild 16',
                'brand' => 'Clas Mild',
                'description' => 'Pilihan cerdas untuk perokok yang menginginkan rasa mild berkualitas.',
                'price_satuan' => 28000, 'price_pak' => 28000, 'price_karton' => 275000,
                'stock' => 110
            ],
            [
                'name' => 'Surya Pro Mild 16',
                'brand' => 'Gudang Garam',
                'description' => 'Versi mild dari Gudang Garam, lebih halus namun tetap berkarakter.',
                'price_satuan' => 30000, 'price_pak' => 30000, 'price_karton' => 295000,
                'stock' => 85
            ],
            [
                'name' => 'Gudang Garam Merah 12',
                'brand' => 'Gudang Garam',
                'description' => 'Kretek tangan tradisional dengan aroma dan rasa yang otentik.',
                'price_satuan' => 15000, 'price_pak' => 15000, 'price_karton' => 145000,
                'stock' => 150
            ],
            [
                'name' => 'Dji Sam Soe 234 Kretek 12',
                'brand' => 'Dji Sam Soe',
                'description' => 'Mahakarya kretek tangan legendaris sejak 1913.',
                'price_satuan' => 22000, 'price_pak' => 22000, 'price_karton' => 215000,
                'stock' => 130
            ],
            [
                'name' => 'Marlboro Ice Burst 20',
                'brand' => 'Marlboro',
                'description' => 'Rokok putih dengan kapsul menthol dingin yang menyegarkan.',
                'price_satuan' => 43000, 'price_pak' => 43000, 'price_karton' => 425000,
                'stock' => 50
            ],
            [
                'name' => 'Camel Putih 20',
                'brand' => 'Camel',
                'description' => 'Rokok putih dengan campuran tembakau Turki dan Amerika yang khas.',
                'price_satuan' => 40000, 'price_pak' => 40000, 'price_karton' => 395000,
                'stock' => 65
            ],
            [
                'name' => 'Sampoerna Kretek 12',
                'brand' => 'Sampoerna',
                'description' => 'Kretek tangan dengan saus khas Sampoerna yang nikmat.',
                'price_satuan' => 14000, 'price_pak' => 14000, 'price_karton' => 135000,
                'stock' => 200
            ],
            [
                'name' => 'LA Bold 20',
                'brand' => 'Djarum',
                'description' => 'Rokok filter dengan karakter rasa yang kuat dan berani.',
                'price_satuan' => 36000, 'price_pak' => 36000, 'price_karton' => 355000,
                'stock' => 75
            ],
            [
                'name' => 'Esse Punch Pop 12',
                'brand' => 'Esse',
                'description' => 'Rokok dengan kapsul rasa buah punch yang unik dan menyegarkan.',
                'price_satuan' => 25000, 'price_pak' => 25000, 'price_karton' => 245000,
                'stock' => 55
            ],
        ];

        // Masukkan data ke database
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}