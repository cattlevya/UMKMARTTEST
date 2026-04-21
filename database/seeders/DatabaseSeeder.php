<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |----------------------------------------------------------------------
        | 1. USERS — 3 roles (admin, penjual, pembeli)
        |----------------------------------------------------------------------
        */
        $admin = User::create([
            'name' => 'Admin UMKMart',
            'email' => 'admin@umkmart.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Jenderal Soedirman No. 1, Purwokerto, Banyumas',
        ]);

        $penjual1 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@umkmart.id',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'phone' => '081234567891',
            'address' => 'Jl. Batik No. 15, Sokaraja, Banyumas',
        ]);

        $penjual2 = User::create([
            'name' => 'Bambang Wijaya',
            'email' => 'bambang@umkmart.id',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'phone' => '081234567892',
            'address' => 'Jl. Raya Baturaden No. 22, Banyumas',
        ]);

        $pembeli = User::create([
            'name' => 'Rina Susanti',
            'email' => 'rina@email.com',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'phone' => '081234567893',
            'address' => 'Jl. Merdeka No. 5, Purwokerto, Banyumas',
        ]);

        /*
        |----------------------------------------------------------------------
        | 2. STORES — 2 toko penjual
        |----------------------------------------------------------------------
        */
        $store1 = Store::create([
            'user_id' => $penjual1->id,
            'store_name' => 'Batik Siti Rahayu',
            'description' => 'Spesialis batik tulis dan cap Banyumasan dengan motif tradisional asli, dikerjakan langsung oleh pengrajin lokal Sokaraja.',
            'address' => 'Jl. Batik No. 15, Sokaraja, Banyumas',
        ]);

        $store2 = Store::create([
            'user_id' => $penjual2->id,
            'store_name' => 'Kuliner Banyumas Bambang',
            'description' => 'Menyediakan makanan dan minuman khas Banyumas yang otentik, diracik dengan resep turun-temurun.',
            'address' => 'Jl. Raya Baturaden No. 22, Banyumas',
        ]);

        /*
        |----------------------------------------------------------------------
        | 3. CATEGORIES — 5 kategori (Slugs adjusted to match HomeController expectations and navbar)
        |----------------------------------------------------------------------
        */
        $catWastra = Category::create(['name' => 'Wastra & Kerajinan', 'slug' => 'wastra']);
        $catKuliner = Category::create(['name' => 'Kuliner Nusantara', 'slug' => 'kuliner']);

        /*
        |----------------------------------------------------------------------
        | 4. PRODUCTS — 8 produk realistis dengan gambar
        |----------------------------------------------------------------------
        */

        // ===== TOKO 1: Wastra (Siti Rahayu) =====
        $wastraData = [
            [
                'name' => 'Batik Tulis Motif Lumbon',
                'description' => "Batik tulis asli Banyumasan dengan motif Lumbon yang merupakan ciri khas daerah Sokaraja.",
                'image' => '/images/dummy/batik.png', 'price' => 850000, 'stock' => 15, 'weight' => 250
            ],
            [
                'name' => 'Tenun Lurik Banyumas Premium',
                'description' => "Kain tenun lurik asal Banyumas yang ditenun secara tradisional menggunakan ATBM.",
                'image' => '/images/dummy/lurik.png', 'price' => 450000, 'stock' => 20, 'weight' => 300
            ],
            [
                'name' => 'Wayang Kayu Ukir Banyumas',
                'description' => "Kerajinan wayang kayu ukir karya pengrajin Banyumas. Diukir manual dari kayu jati.",
                'image' => '/images/dummy/bambu.png', 'price' => 375000, 'stock' => 8, 'weight' => 500
            ],
            [
                'name' => 'Syal Tenun Premium',
                'description' => "Syal berbahan premium dengan motif banyumasan. Material sutra memberikan sentuhan mewah.",
                'image' => '/images/dummy/tenun.png', 'price' => 625000, 'stock' => 12, 'weight' => 100
            ],
            [
                'name' => 'Batik Ciprat Sokaraja',
                'description' => "Batik eksklusif dengan teknik corak ciprat melahirkan motif abstrak kontemporer.",
                'image' => '/images/dummy/batik_ciprat.png', 'price' => 150000, 'stock' => 30, 'weight' => 200
            ],
            [
                'name' => 'Payung Kertas Kalibagor',
                'description' => "Payung tradisional khas Banyumas asli lukis tangan dengan kerangka bambu wulung murni.",
                'image' => '/images/dummy/payung.png', 'price' => 85000, 'stock' => 25, 'weight' => 400
            ],
            [
                'name' => 'Batik Tulis Motif Pring',
                'description' => "Motif deretan bambu khas tanah jawi yang melambangkan ketahanan dan kerendahan hati.",
                'image' => '/images/dummy/batik.png', 'price' => 600000, 'stock' => 5, 'weight' => 250
            ],
            [
                'name' => 'Blangkon Banyumasan',
                'description' => "Mahkota tutup kepala pria Jawa bergaya khas banyumasan, menggunakan kain batik tulen.",
                'image' => '/images/dummy/tenun.png', 'price' => 75000, 'stock' => 18, 'weight' => 150
            ],
            [
                'name' => 'Mangkuk Batok Kelapa Asli',
                'description' => "Mangkuk kerajinan batok kelapa tebal ramah lingkungan dengan finishing halus tanpa pernis kimia.",
                'image' => '/images/dummy/bambu.png', 'price' => 35000, 'stock' => 40, 'weight' => 200
            ],
            [
                'name' => 'Songket Serayu Mekar',
                'description' => "Kain songket eksklusif yang memakan waktu tiga bulan pengerjaan, menyimbolkan kilau Serayu.",
                'image' => '/images/dummy/lurik.png', 'price' => 450000, 'stock' => 3, 'weight' => 400
            ],
        ];

        foreach ($wastraData as $index => $data) {
            $product = Product::create([
                'store_id' => $store1->id,
                'category_id' => $catWastra->id,
                'name' => $data['name'],
                'slug' => \Illuminate\Support\Str::slug($data['name']),
                'description' => $data['description'] . "\n\n100% Produk lokal otentik langsung dari pengrajin.",
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight' => $data['weight'],
                'is_active' => true,
            ]);
            ProductImage::create(['product_id' => $product->id, 'image_path' => $data['image'], 'is_primary' => true]);
        }

        // ===== TOKO 2: Kuliner (Bambang) =====
        $kulinerData = [
            [
                'name' => 'Getuk Goreng Sokaraja',
                'description' => "Getuk goreng khas Sokaraja, Banyumas. Rasa manis dan gurih legit.",
                'image' => '/images/dummy/getuk.png', 'price' => 45000, 'stock' => 50, 'weight' => 500
            ],
            [
                'name' => 'Nopia Banyumas',
                'description' => "Nopia, kue tradisional berbentuk bulat berisi gula merah yang dipanggang lambat.",
                'image' => '/images/dummy/nopia.png', 'price' => 35000, 'stock' => 60, 'weight' => 400
            ],
            [
                'name' => 'Mendoan Banyumas Premium',
                'description' => "Mendoan tempe khas Banyumas (Frozen). Tempe irisan tipis dibalut adonan tepung berbumbu.",
                'image' => '/images/dummy/mendoan.png', 'price' => 28000, 'stock' => 80, 'weight' => 350
            ],
            [
                'name' => 'Soto Sokaraja Authentic',
                'description' => "Soto khas Sokaraja dengan kuah pekat kaldu daging, sambal kacang, dan kerupuk cantir ikan.",
                'image' => '/images/dummy/soto.png', 'price' => 25000, 'stock' => 100, 'weight' => 300
            ],
            [
                'name' => 'Sate Kambing Muda',
                'description' => "Sate kambing balibul empuk khas Sokaraja yang dibumbui rempah rahasia, plus kecap pedas.",
                'image' => '/images/dummy/sate.png', 'price' => 35000, 'stock' => 40, 'weight' => 350
            ],
            [
                'name' => 'Kripik Tempe Niti',
                'description' => "Kripik tempe renyah yang diiris setipis kertas, dijamin tahan lama dan gurih bikin nagih.",
                'image' => '/images/dummy/kripik.png', 'price' => 25000, 'stock' => 120, 'weight' => 400
            ],
            [
                'name' => 'Jalabiya Manis Legit',
                'description' => "Kudapan donat tradisional khas banyumas yang digoreng lalu dibaluri lelehan gula kelapa murni.",
                'image' => '/images/dummy/jalabiya.png', 'price' => 10000, 'stock' => 30, 'weight' => 250
            ],
            [
                'name' => 'Sroto Bancar Kuah Kacang',
                'description' => "Sroto Bancar dengan siraman kaldu ayam kampung pekat dan bumbu kacang lembut, lengkap ketupat.",
                'image' => '/images/dummy/sroto.png', 'price' => 20000, 'stock' => 50, 'weight' => 350
            ],
            [
                'name' => 'Mino (Mini Nopia) Keranjang',
                'description' => "Versi mini dari Nopia dengan kulit renyah berlapis dan lelehan gula jawa otentik yang melimpah.",
                'image' => '/images/dummy/mino.png', 'price' => 25000, 'stock' => 70, 'weight' => 250
            ],
            [
                'name' => 'Jenang Jaket Asli',
                'description' => "Kudapan legit dari ketan murni, santan, dan gula aren pilihan yang dikerjakan manual di atas wajan besi raksasa.",
                'image' => '/images/dummy/jenang.png', 'price' => 45000, 'stock' => 25, 'weight' => 500
            ],
        ];

        $kulinerModels = [];
        foreach ($kulinerData as $index => $data) {
            $product = Product::create([
                'store_id' => $store2->id,
                'category_id' => $catKuliner->id,
                'name' => $data['name'],
                'slug' => \Illuminate\Support\Str::slug($data['name']),
                'description' => $data['description'] . "\n\nTanpa pengawet buatan. Cita rasa kebanggaan Banyumas.",
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight' => $data['weight'],
                'is_active' => true,
            ]);
            ProductImage::create(['product_id' => $product->id, 'image_path' => $data['image'], 'is_primary' => true]);
            $kulinerModels[] = $product;
        }

        $p5 = $kulinerModels[0]; // Getuk
        $p7 = $kulinerModels[2]; // Mendoan

        /*
        |----------------------------------------------------------------------
        | 5. SAMPLE ORDER — 1 pesanan dari pembeli
        |----------------------------------------------------------------------
        */
        $order = Order::create([
            'order_code' => 'UMKM-20260418-A1B2C',
            'buyer_id' => $pembeli->id,
            'total_amount' => 118000,
            'shipping_address' => 'Jl. Merdeka No. 5, RT 03/RW 02, Kel. Purwokerto Wetan, Kec. Purwokerto Timur, Banyumas, Jawa Tengah 53115',
            'status' => 'menunggu_pembayaran',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $p5->id,
            'store_id' => $store2->id,
            'qty' => 2,
            'price' => 45000,
            'subtotal' => 90000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $p7->id,
            'store_id' => $store2->id,
            'qty' => 1,
            'price' => 28000,
            'subtotal' => 28000,
        ]);

        echo "✅ Seeder berhasil! Data created:\n";
        echo "   - 4 Users (admin/penjual/pembeli)\n";
        echo "   - 2 Stores\n";
        echo "   - 5 Categories\n";
        echo "   - 8 Products with images\n";
        echo "   - 1 Sample Order\n";
        echo "\n📧 Login credentials:\n";
        echo "   Admin:   admin@umkmart.id  / password\n";
        echo "   Penjual: siti@umkmart.id   / password\n";
        echo "   Penjual: bambang@umkmart.id / password\n";
        echo "   Pembeli: rina@email.com    / password\n";
    }
}
