<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $this->command->info('🌱 Mulai seeding (Mode Anti-Duplicate)...');

        // 1. USERS
        $adminEmail = 'admin@vorelpos.id';
        if (!DB::table('users')->where('email', $adminEmail)->exists()) {
            DB::table('users')->insert([
                'name' => 'Admin Vorel',
                'email' => $adminEmail,
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('✅ Admin created');
        }

        $kasirIds = [];
        for ($i = 1; $i <= 3; $i++) {
            $kasirEmail = "kasir$i@vorelpos.id";
            $existingKasir = DB::table('users')->where('email', $kasirEmail)->first();
            
            if (!$existingKasir) {
                $kasirId = DB::table('users')->insertGetId([
                    'name' => "Kasir $i",
                    'email' => $kasirEmail,
                    'password' => Hash::make('password'),
                    'role' => 'kasir',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $kasirIds[] = $kasirId;
            } else {
                $kasirIds[] = $existingKasir->id;
            }
        }

        // 2. CATEGORIES
        $catNames = ['Mouse', 'Keyboard', 'Headset', 'Monitor', 'Aksesoris'];
        $catIds = [];
        foreach ($catNames as $name) {
            $existingCat = DB::table('categories')->where('name', $name)->first();
            if (!$existingCat) {
                $catIds[] = DB::table('categories')->insertGetId([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $catIds[] = $existingCat->id;
            }
        }

        // 3. PRODUCTS (Strict match schema kamu)
        $products = [
            ['AnimeCase Mouse Pad Anti-Slip', 50000],
            ['INPHIC PM6 Mouse Wireless', 99000],
            ['MOFii Bluetooth Mouse Wireless', 230000],
            ['NYK K-02 Sacred Keyboard Gaming', 850000],
            ['Razer DeathAdder V3', 1200000],
            ['Logitech G Pro X Superlight', 1800000],
            ['SteelSeries QcK Heavy', 150000],
            ['HyperX Cloud II Headset', 950000],
            ['Corsair K70 RGB Mechanical', 1650000],
            ['Keychron K2 Wireless', 1100000],
        ];

        $prodIds = [];
        $prodPrices = [];

        foreach ($products as $idx => $p) {
            $sku = 'VRL-' . str_pad($idx + 1, 3, '0', STR_PAD_LEFT);
            $existingProd = DB::table('products')->where('sku', $sku)->first();

            if (!$existingProd) {
                $catId = $catIds[array_rand($catIds)];
                $price = $p[1] + $faker->numberBetween(-5000, 15000);

                $prodId = DB::table('products')->insertGetId([
                    'category_id' => $catId,
                    'name'        => $p[0],
                    'sku'         => $sku,
                    'price'       => $price,
                    'stock'       => $faker->numberBetween(10, 120),
                    'image'       => 'https://placehold.co/400x400/png',
                    'is_active'   => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                $prodIds[] = $prodId;
                $prodPrices[$prodId] = $price;
            } else {
                $prodIds[] = $existingProd->id;
                $prodPrices[$existingProd->id] = $existingProd->price;
            }
        }

        // 4. TRANSACTIONS (Hanya isi jika masih kosong/ sedikit)
        $currentTrx = DB::table('transactions')->count();
        if ($currentTrx < 15) {
            $this->command->info('⏳ Generating 20 transactions...');
            for ($i = 0; $i < 20; $i++) {
                $cashierId = $kasirIds[array_rand($kasirIds)];
                $date = $faker->dateTimeBetween('-2 months', 'now');
                $total = 0;
                $items = [];

                $numItems = $faker->numberBetween(1, 3);
                $selectedIndexes = array_rand($prodIds, $numItems);
                if (!is_array($selectedIndexes)) $selectedIndexes = [$selectedIndexes];

                foreach ($selectedIndexes as $index) {
                    $pid = $prodIds[$index];
                    $qty = $faker->numberBetween(1, 2);
                    $unitPrice = $prodPrices[$pid];
                    $sub = $unitPrice * $qty;
                    $total += $sub;
                    $items[] = [
                        'product_id' => $pid,
                        'quantity'   => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal'   => $sub
                    ];
                }

                $invoice = 'VRL-' . strtoupper($faker->bothify('??????')) . '-' . $date->format('YmdHis');
                
                if (!DB::table('transactions')->where('invoice', $invoice)->exists()) {
                    $trxId = DB::table('transactions')->insertGetId([
                        'invoice'        => $invoice,
                        'customer_name'  => $faker->name,
                        'customer_email' => $faker->safeEmail,
                        'customer_phone' => $faker->phoneNumber,
                        'total'          => $total,
                        'subtotal'       => $total,
                        'payment_method' => $faker->randomElement(['qris', 'cash']),
                        'status'         => 'paid',
                        'cashier_id'     => $cashierId,
                        'created_at'     => $date,
                        'updated_at'     => now(),
                    ]);

                    foreach ($items as $item) {
                        $item['transaction_id'] = $trxId;
                        $item['created_at'] = $date;
                        $item['updated_at'] = now();
                        DB::table('transaction_items')->insert($item);
                    }
                }
            }
            $this->command->info('✅ Transactions generated');
        } else {
            $this->command->info('⏭️ Transactions already populated');
        }

        $this->command->info('');
        $this->command->info('🎉 SEEDING BERHASIL!');
        $this->command->info('🔑 Login Admin: admin@vorelpos.id / password');
        $this->command->info('🔑 Login Kasir: kasir1@vorelpos.id / password');
    }
}