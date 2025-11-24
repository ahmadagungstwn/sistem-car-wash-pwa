<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\CarService;
use App\Models\Banner;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- 1. Cities (Kota) ---
        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Yogyakarta'];
        foreach ($cities as $city) {
            City::create([
                'name' => $city,
                'slug' => Str::slug($city),
            ]);
        }

        // --- 2. Car Services (Layanan Cuci Mobil) ---
        $services = [
            ['name' => 'Cuci Reguler', 'price' => 50000, 'duration' => 1, 'about' => 'Pencucian bodi mobil standar.', 'icon' => 'regular.svg', 'photo' => 'regular.jpg'],
            ['name' => 'Cuci + Wax Premium', 'price' => 150000, 'duration' => 2, 'about' => 'Pencucian lengkap dengan waxing untuk kilau maksimal.', 'icon' => 'wax.svg', 'photo' => 'wax.jpg'],
            ['name' => 'Interior Detailing', 'price' => 300000, 'duration' => 3, 'about' => 'Pembersihan mendalam untuk seluruh interior mobil.', 'icon' => 'interior.svg', 'photo' => 'interior.jpg'],
            ['name' => 'Engine Bay Cleaning', 'price' => 200000, 'duration' => 2, 'about' => 'Pembersihan ruang mesin dari kotoran dan debu.', 'icon' => 'engine.svg', 'photo' => 'engine.jpg'],
        ];

        foreach ($services as $service) {
            CarService::create([
                'name' => $service['name'],
                'slug' => Str::slug($service['name']),
                'icon' => $service['icon'],
                'photo' => $service['photo'],
                'about' => $service['about'],
                'price' => $service['price'],
                'duration_in_hour' => $service['duration'],
            ]);
        }

        // --- 3. Banners ---
        Banner::create([
            'title' => 'Promo Weekend Spesial!',
            'image' => 'banner/weekend-promo.jpg',
            'link' => '/promo/weekend',
            'is_active' => true,
        ]);

        // --- 4. Vouchers ---
        Voucher::create([
            'code' => 'DISCOUNT20',
            'title' => 'Diskon 20% untuk Semua Layanan',
            'description' => 'Nikmati diskon 20% tanpa batas penggunaan. Berlaku hingga akhir bulan.',
            'discount_percent' => 20,
            'max_usage' => 100,
            'used_count' => 0,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);
    }
}
