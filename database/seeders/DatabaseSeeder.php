<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default untuk Login Dashboard
        User::updateOrCreate(
            ['email' => 'admin@dejouwe.id'],
            [
                'name' => 'Admin Dé Jouwé',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Kategori Utama
        $jaket = Category::create([
            'name' => 'Jaket',
            'slug' => 'jaket',
            'description' => 'Outerwear jaket bergaya military dan utilitarian berbahan katun ripstop serta kanvas pilihan.',
        ]);

        $denim = Category::create([
            'name' => 'Celana Denim',
            'slug' => 'celana-denim',
            'description' => 'Celana raw denim dan washed denim berpotongan kasual untuk aktivitas sehari-hari.',
        ]);

        // 3. Produk Koleksi Dé Jouwé (6 Artikel)
        $p1 = Product::create([
            'category_id' => $jaket->id,
            'name' => 'M-65 Military Field Jacket — Army Green',
            'slug' => 'm-65-military-field-jacket-army-green',
            'tag' => 'SIGNATURE',
            'price' => 415000,
            'stock' => 18,
            'sizes' => 'S,M,L,XL',
            'material' => '100% Cotton Ripstop 240 GSM',
            'description' => 'Terinspirasi dari siluet jaket lapangan klasik M-65 dengan empat saku depan berpenutup kancing tersembunyi, kerah tegak, dan tali serut pinggang bagian dalam.',
            'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&q=80',
            'is_featured' => true,
        ]);

        $p2 = Product::create([
            'category_id' => $denim->id,
            'name' => 'Selvedge Straight Denim — Indigo',
            'slug' => 'selvedge-straight-denim-indigo',
            'tag' => 'RAW DENIM',
            'price' => 420000,
            'stock' => 22,
            'sizes' => '28,30,32,34',
            'material' => '14 Oz Raw Indigo Selvedge Denim',
            'description' => 'Celana denim berpotongan lurus klasik menggunakan bahan raw denim 14 oz yang kokoh dan membentuk karakter pudar alami seiring pemakaian.',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=700&q=80',
            'is_featured' => true,
        ]);

        $p3 = Product::create([
            'category_id' => $jaket->id,
            'name' => 'Ripstop Utility Combat Jacket — Army Green',
            'slug' => 'ripstop-utility-combat-jacket-army-green',
            'tag' => 'NEW DROP',
            'price' => 385000,
            'stock' => 15,
            'sizes' => 'S,M,L,XL',
            'material' => 'Cotton Twill Ripstop Washed',
            'description' => 'Jaket utilitarian ringan berwarna hijau army dengan potongan boxy modern, resleting logam dua arah, dan manset kancing yang dapat disesuaikan.',
            'image' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=700&q=80',
            'is_featured' => true,
        ]);

        $p4 = Product::create([
            'category_id' => $denim->id,
            'name' => 'Relaxed Carpenter Denim — Washed',
            'slug' => 'relaxed-carpenter-denim-washed',
            'tag' => 'BEST SELLER',
            'price' => 395000,
            'stock' => 20,
            'sizes' => '28,30,32,34',
            'material' => '12.5 Oz Stone-Washed Cotton Denim',
            'description' => 'Celana denim potongan rileks dengan detail saku utilitas samping dan jahitan ganda yang kuat namun tetap lembut saat dikenakan.',
            'image' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?auto=format&fit=crop&w=700&q=80',
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $jaket->id,
            'name' => 'Fatigue Overshirt Jacket — Olive Drab',
            'slug' => 'fatigue-overshirt-jacket-olive-drab',
            'tag' => 'ESSENTIAL',
            'price' => 345000,
            'stock' => 14,
            'sizes' => 'S,M,L,XL',
            'material' => 'Cotton Sateen 220 GSM',
            'description' => 'Overshirt bergaya military fatigue yang fleksibel dipakai sebagai luaran maupun kemeja kasual harian.',
            'image' => 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?auto=format&fit=crop&w=700&q=80',
            'is_featured' => false,
        ]);

        Product::create([
            'category_id' => $denim->id,
            'name' => 'Tapered Charcoal Denim — Vintage Black',
            'slug' => 'tapered-charcoal-denim-vintage-black',
            'tag' => 'LIMITED',
            'price' => 410000,
            'stock' => 12,
            'sizes' => '28,30,32,34',
            'material' => '13.5 Oz Sulfur-Dyed Black Denim',
            'description' => 'Celana denim warna charcoal dengan potongan meruncing rapi di bagian pergelangan kaki untuk tampilan bersih dan kasual.',
            'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=700&q=80',
            'is_featured' => false,
        ]);

        // 4. Contoh Data Pelanggan & Pesanan Awal
        $customer1 = Customer::create([
            'name' => 'Raka Pratama',
            'email' => 'raka.pratama@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Dipatiukur No. 42, Coblong',
            'city' => 'Bandung',
        ]);

        $order1 = Order::create([
            'order_code' => 'DJ-20261125-001',
            'customer_id' => $customer1->id,
            'total_price' => $p1->price + $p2->price,
            'status' => 'paid',
            'notes' => 'Mohon packing rapi untuk kado.',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $p1->id,
            'size' => 'L',
            'quantity' => 1,
            'price' => $p1->price,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $p2->id,
            'size' => '32',
            'quantity' => 1,
            'price' => $p2->price,
        ]);
    }
}