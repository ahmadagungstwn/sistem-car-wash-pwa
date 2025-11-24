<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\User;
use App\Models\Queue;
use App\Models\CarStore;
use App\Models\CarService;
use App\Models\StorePhoto;
use App\Models\Testimonial;
use Illuminate\Support\Str;
use App\Models\Notification;
use App\Models\StoreService;
use Illuminate\Database\Seeder;
use App\Models\BookingTransaction;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cityJakarta = City::where('name', 'Jakarta')->first();
        $csUser = User::where('role', 'cs')->first();
        $allServices = CarService::all();
        $serviceReguler = CarService::where('name', 'Cuci Reguler')->first();

        if (!$cityJakarta || !$csUser || $allServices->isEmpty()) {
            return;
        }

        // --- 1. Car Stores (Toko) ---
        $storeA = CarStore::create([
            'name' => 'Car Clean Center Cabang Jakarta A',
            'slug' => Str::slug('Car Clean Center Cabang Jakarta A'),
            'thumbnail' => 'store/cabang-a.jpg',
            'phone_number' => '081122334455',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus voluptatibus assumenda voluptatum iure dolore iste provident libero nesciunt esse! Eveniet, in quasi? Accusamus cumque modi blanditiis ea repellendus dolorum eveniet fugit laboriosam veritatis facere.',
            'cs_user_id' => $csUser->id,
            'address' => 'Jl. Sudirman No. 12, Jakarta Selatan.',
            'is_open' => true,
            'is_full' => false,
            'city_id' => $cityJakarta->id,
        ]);

        $storeB = CarStore::create([
            'name' => 'Car Clean Center Cabang Jakarta B',
            'slug' => Str::slug('Car Clean Center Cabang Jakarta B'),
            'thumbnail' => 'store/cabang-b.jpg',
            'phone_number' => '082233445566',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus voluptatibus assumenda voluptatum iure dolore iste provident libero nesciunt esse! Eveniet, in quasi? Accusamus cumque modi blanditiis ea repellendus dolorum eveniet fugit laboriosam veritatis facere.',
            'cs_user_id' => User::where('role', 'cs')->skip(1)->first()->id ?? null,
            'address' => 'Jl. Gatot Subroto No. 5, Jakarta Pusat.',
            'is_open' => false,
            'is_full' => false,
            'city_id' => $cityJakarta->id,
        ]);

        // --- 2. Store Services (Layanan yang Tersedia di Toko) ---
        // Store A menawarkan semua layanan
        foreach ($allServices as $service) {
            StoreService::create([
                'car_service_id' => $service->id,
                'car_store_id' => $storeA->id,
            ]);
        }

        // Store B hanya menawarkan Cuci Reguler
        StoreService::create([
            'car_service_id' => $serviceReguler->id,
            'car_store_id' => $storeB->id,
        ]);

        // --- 3. Store Photos ---
        StorePhoto::create(['photo' => 'store/photo1.jpg', 'car_store_id' => $storeA->id]);
        StorePhoto::create(['photo' => 'store/photo2.jpg', 'car_store_id' => $storeA->id]);


        // --- 4. Booking Transactions (Transaksi Pemesanan) ---
        $trx1 = BookingTransaction::create([
            'name' => 'Budi Setiawan',
            'trx_id' => 'CC12345',
            'phone_number' => '081212345678',
            'proof' => 'proof/payment1.jpg',
            'total_amount' => $serviceReguler->price,
            'is_paid' => true,
            'started_at' => now()->toDateString(),
            'time_at' => '10:00:00',
            'car_service_id' => $serviceReguler->id,
            'car_store_id' => $storeA->id,
        ]);

        $trx2 = BookingTransaction::create([
            'name' => 'Ani Mardiana',
            'trx_id' => 'CC54321',
            'phone_number' => '085787654321',
            'proof' => 'proof/payment2.jpg',
            'total_amount' => $allServices->where('name', 'Cuci + Wax Premium')->first()->price ?? 150000,
            'is_paid' => true,
            'started_at' => now()->subDay()->toDateString(),
            'time_at' => '14:30:00',
            'car_service_id' => $allServices->where('name', 'Cuci + Wax Premium')->first()->id ?? 2,
            'car_store_id' => $storeA->id,
        ]);

        // --- 5. Notification & Testimonial ---
        Notification::create([
            'booking_id' => $trx2->id,
            'title' => 'Layanan Selesai & Beri Ulasan!',
            'message' => 'Layanan Cuci + Wax Premium Anda telah selesai. Mohon berikan ulasan Anda!',
            'testimonial_link' => 'https://app.carwash.test/review/' . $trx2->review_token,
        ]);

        Testimonial::create([
            'booking_transaction_id' => $trx2->id,
            'rating' => 5,
            'comment' => 'Pelayanan cepat dan hasilnya sangat memuaskan, mobil jadi kinclong!',
        ]);

        // --- 6. Queue (Antrian) ---
        Queue::create([
            'car_store_id' => $storeA->id,
            'booking_transaction_id' => $trx1->id,
            'queue_number' => 1,
            'status' => 'waiting',
            'start_time' => now(),
        ]);

        Queue::create([
            'car_store_id' => $storeA->id,
            'booking_transaction_id' => null,
            'queue_number' => 2,
            'status' => 'ongoing',
            'start_time' => now(),
        ]);
    }
}
