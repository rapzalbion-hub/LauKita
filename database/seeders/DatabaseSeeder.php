<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\EmployeeTask;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\IngredientUnit;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductRecipe;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\UnitConversion;
use App\Models\User;
use App\Services\HppCalculationService;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage_orders',
            'manage_customers',
            'manage_products',
            'manage_recipes',
            'manage_production',
            'manage_inventory',
            'manage_purchases',
            'manage_expenses',
            'manage_finance',
            'manage_reports',
            'manage_employees',
            'manage_settings',
            'view_audit_logs',
            'view_kitchen_dashboard',
            'update_production_status',
            'view_employee_tasks',
            'update_employee_tasks',
            'record_purchases',
            'place_orders',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $ownerRole = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $chefRole = Role::firstOrCreate(['name' => 'juru_masak', 'guard_name' => 'web']);
        $employeeRole = Role::firstOrCreate(['name' => 'karyawan', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

        $ownerRole->syncPermissions(Permission::all());
        $chefRole->syncPermissions(['view_kitchen_dashboard', 'update_production_status']);
        $employeeRole->syncPermissions(['view_employee_tasks', 'update_employee_tasks', 'record_purchases']);
        $customerRole->syncPermissions(['place_orders']);

        // 1 Owner
        $owner = User::updateOrCreate(
            ['email' => 'owner@laukita.id'],
            [
                'name' => 'H. Ifnu Setiawan (Owner)',
                'phone' => '081234567801',
                'role' => 'owner',
                'job_title' => 'Pemilik Katering',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );
        $owner->syncRoles([$ownerRole]);

        // 1 Juru Masak
        $chef = User::updateOrCreate(
            ['email' => 'dapur@laukita.id'],
            [
                'name' => 'Ibu Siti Aminah (Kepala Dapur)',
                'phone' => '081234567802',
                'role' => 'juru_masak',
                'job_title' => 'Kepala Juru Masak',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );
        $chef->syncRoles([$chefRole]);

        // 4 Karyawan
        $employeesData = [
            ['name' => 'Rizky Pratama', 'email' => 'karyawan1@laukita.id', 'phone' => '081234567803', 'employee_type' => 'admin_pesanan'],
            ['name' => 'Dewi Lestari', 'email' => 'karyawan2@laukita.id', 'phone' => '081234567804', 'employee_type' => 'pengadaan'],
            ['name' => 'Bagus Saputra', 'email' => 'karyawan3@laukita.id', 'phone' => '081234567805', 'employee_type' => 'pengiriman'],
            ['name' => 'Agus Purnomo', 'email' => 'karyawan4@laukita.id', 'phone' => '081234567806', 'employee_type' => 'packing_qc'],
        ];

        $employees = [];
        foreach ($employeesData as $emp) {
            $user = User::updateOrCreate(
                ['email' => $emp['email']],
                [
                    'name' => $emp['name'],
                    'phone' => $emp['phone'],
                    'role' => 'karyawan',
                    'employee_type' => $emp['employee_type'],
                    'job_title' => User::EMPLOYEE_TYPES[$emp['employee_type']],
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ]
            );
            $user->syncRoles([$employeeRole]);
            $employees[] = $user;
        }

        // 1 Pelanggan Demo
        $demoCustomerUser = User::updateOrCreate(
            ['email' => 'pelanggan@laukita.id'],
            [
                'name' => 'Andi Wijaya',
                'phone' => '081298765432',
                'role' => 'pelanggan',
                'job_title' => 'Pelanggan',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );
        $demoCustomerUser->syncRoles([$customerRole]);

        // Settings
        $defaultSettings = [
            ['key' => 'business_name', 'value' => 'LauKita Catering', 'group' => 'general', 'type' => 'string', 'label' => 'Nama Katering'],
            ['key' => 'business_tagline', 'value' => 'Hidangan Lezat, Acara Lebih Berkesan', 'group' => 'general', 'type' => 'string', 'label' => 'Tagline'],
            ['key' => 'business_address', 'value' => 'Jl. Panglima Sudirman No. 45, Bojonegoro, Jawa Timur', 'group' => 'general', 'type' => 'string', 'label' => 'Alamat Dapur'],
            ['key' => 'business_whatsapp', 'value' => '081234567801', 'group' => 'general', 'type' => 'string', 'label' => 'Nomor WhatsApp'],
            ['key' => 'business_email', 'value' => 'halo@laukitacatering.id', 'group' => 'general', 'type' => 'string', 'label' => 'Email'],
            ['key' => 'operating_hours', 'value' => 'Senin - Minggu, 07:00 - 20:00 WIB', 'group' => 'general', 'type' => 'string', 'label' => 'Jam Operasional'],
            ['key' => 'bank_accounts', 'value' => 'BCA 4120987654 a.n. LauKita Catering / BRI 001201023456501 a.n. H. Ifnu Setiawan', 'group' => 'payment', 'type' => 'string', 'label' => 'Rekening Pembayaran'],
            ['key' => 'qris_merchant_name', 'value' => 'LAUKITA CATERING BOJONEGORO (NMID: ID10250499812)', 'group' => 'payment', 'type' => 'string', 'label' => 'Informasi QRIS'],
            ['key' => 'dp_percentage', 'value' => '50', 'group' => 'payment', 'type' => 'integer', 'label' => 'Persentase DP (%)'],
            ['key' => 'default_delivery_area', 'value' => 'Bojonegoro', 'group' => 'delivery', 'type' => 'string', 'label' => 'Area Pengiriman Utama'],
            ['key' => 'default_shipping_fee', 'value' => '20000', 'group' => 'delivery', 'type' => 'decimal', 'label' => 'Tarif Ongkir (<50 box)'],
            ['key' => 'free_shipping_min_boxes', 'value' => '50', 'group' => 'delivery', 'type' => 'integer', 'label' => 'Minimum Box Gratis Ongkir'],
            ['key' => 'max_daily_box_capacity', 'value' => '300', 'group' => 'production', 'type' => 'integer', 'label' => 'Kapasitas Maksimum Box per Hari'],
            ['key' => 'max_daily_tumpeng_capacity', 'value' => '10', 'group' => 'production', 'type' => 'integer', 'label' => 'Kapasitas Maksimum Tumpeng per Hari'],
            ['key' => 'min_box_order', 'value' => '20', 'group' => 'order', 'type' => 'integer', 'label' => 'Minimum Order Nasi Box'],
            ['key' => 'lead_time_small_order_days', 'value' => '3', 'group' => 'order', 'type' => 'integer', 'label' => 'Batas Waktu Pesanan 1-100 Box (H-)'],
            ['key' => 'lead_time_large_order_threshold', 'value' => '101', 'group' => 'order', 'type' => 'integer', 'label' => 'Batas Jumlah Pesanan Besar (Box)'],
            ['key' => 'lead_time_large_order_days', 'value' => '7', 'group' => 'order', 'type' => 'integer', 'label' => 'Batas Waktu Pesanan 101+ Box (H-)'],
            ['key' => 'cancellation_refundable_min_days', 'value' => '2', 'group' => 'cancellation', 'type' => 'integer', 'label' => 'Batas Hari Pembatalan Refund DP (H-)'],
            ['key' => 'cancellation_h2_refund_percentage', 'value' => '50', 'group' => 'cancellation', 'type' => 'integer', 'label' => 'Persentase Refund DP pada H-2 (%)'],
        ];

        foreach ($defaultSettings as $s) {
            Setting::setValue($s['key'], $s['value'], $s['group'], $s['type'], $s['label']);
        }

        DeliveryArea::updateOrCreate(
            ['name' => 'Bojonegoro'],
            [
                'shipping_fee' => 20000,
                'free_shipping_min_boxes' => 50,
                'is_active' => true,
                'notes' => 'Area pengiriman Bojonegoro Kota & sekitarnya. Gratis ongkir untuk pesanan minimal 50 box.',
            ]
        );

        // Units
        $unitsData = [
            ['name' => 'Kilogram', 'symbol' => 'kg', 'is_decimal' => true],
            ['name' => 'Gram', 'symbol' => 'gram', 'is_decimal' => false],
            ['name' => 'Liter', 'symbol' => 'liter', 'is_decimal' => true],
            ['name' => 'Mililiter', 'symbol' => 'ml', 'is_decimal' => false],
            ['name' => 'Butir', 'symbol' => 'butir', 'is_decimal' => false],
            ['name' => 'Ekor', 'symbol' => 'ekor', 'is_decimal' => true],
            ['name' => 'Pieces', 'symbol' => 'pcs', 'is_decimal' => false],
            ['name' => 'Ikat', 'symbol' => 'ikat', 'is_decimal' => true],
            ['name' => 'Pack', 'symbol' => 'pack', 'is_decimal' => true],
        ];

        $units = [];
        foreach ($unitsData as $u) {
            $units[$u['symbol']] = IngredientUnit::updateOrCreate(
                ['symbol' => $u['symbol']],
                ['name' => $u['name'], 'is_decimal' => $u['is_decimal']]
            );
        }

        UnitConversion::updateOrCreate(
            ['from_unit_id' => $units['kg']->id, 'to_unit_id' => $units['gram']->id],
            ['multiplier' => 1000]
        );
        UnitConversion::updateOrCreate(
            ['from_unit_id' => $units['gram']->id, 'to_unit_id' => $units['kg']->id],
            ['multiplier' => 0.001]
        );
        UnitConversion::updateOrCreate(
            ['from_unit_id' => $units['liter']->id, 'to_unit_id' => $units['ml']->id],
            ['multiplier' => 1000]
        );
        UnitConversion::updateOrCreate(
            ['from_unit_id' => $units['ml']->id, 'to_unit_id' => $units['liter']->id],
            ['multiplier' => 0.001]
        );

        // Suppliers
        $supPangan = Supplier::updateOrCreate(
            ['name' => 'UD Sumber Pangan Bojonegoro'],
            [
                'contact_person' => 'Pak Hendra',
                'phone' => '081331224455',
                'email' => 'sumberpangan.bjn@gmail.com',
                'address' => 'Pasar Kota Bojonegoro Blok A-12',
                'is_active' => true,
            ]
        );

        $supTernak = Supplier::updateOrCreate(
            ['name' => 'Peternakan Ayam & Telur Berkah Jaya'],
            [
                'contact_person' => 'H. Mahmud',
                'phone' => '081332556677',
                'email' => 'berkahjaya.unggas@gmail.com',
                'address' => 'Jl. Raya Kapas No. 88, Bojonegoro',
                'is_active' => true,
            ]
        );

        $supKemasan = Supplier::updateOrCreate(
            ['name' => 'Toko Kemasan Mitra Pack'],
            [
                'contact_person' => 'Bu Rina',
                'phone' => '081235889900',
                'email' => 'mitrapack.bjn@gmail.com',
                'address' => 'Jl. Diponegoro No. 19, Bojonegoro',
                'is_active' => true,
            ]
        );

        // Ingredient Categories
        $catPokok = IngredientCategory::updateOrCreate(['slug' => 'bahan-pokok'], ['name' => 'Bahan Pokok']);
        $catProtein = IngredientCategory::updateOrCreate(['slug' => 'protein-unggas'], ['name' => 'Protein & Unggas']);
        $catSayur = IngredientCategory::updateOrCreate(['slug' => 'sayur-buah'], ['name' => 'Sayur & Buah']);
        $catPendamping = IngredientCategory::updateOrCreate(['slug' => 'pelengkap-bumbu'], ['name' => 'Pelengkap & Bumbu']);
        $catKemasan = IngredientCategory::updateOrCreate(['slug' => 'kemasan'], ['name' => 'Packaging & Kemasan']);

        // Ingredients
        $ingredientsList = [
            'beras' => [
                'sku' => 'BHN-001',
                'name' => 'Beras',
                'category_id' => $catPokok->id,
                'unit_id' => $units['kg']->id,
                'supplier_id' => $supPangan->id,
                'unit_price' => 14000,
                'current_stock' => 45,
                'minimum_stock' => 25,
                'is_packaging' => false,
            ],
            'ayam_potong' => [
                'sku' => 'BHN-002',
                'name' => 'Ayam Potong',
                'category_id' => $catProtein->id,
                'unit_id' => $units['ekor']->id,
                'supplier_id' => $supTernak->id,
                'unit_price' => 32000,
                'current_stock' => 60,
                'minimum_stock' => 30,
                'is_packaging' => false,
            ],
            'ayam_utuh' => [
                'sku' => 'BHN-003',
                'name' => 'Ayam Bakar Utuh',
                'category_id' => $catProtein->id,
                'unit_id' => $units['ekor']->id,
                'supplier_id' => $supTernak->id,
                'unit_price' => 18000,
                'current_stock' => 35,
                'minimum_stock' => 20,
                'is_packaging' => false,
            ],
            'sayur' => [
                'sku' => 'BHN-004',
                'name' => 'Sayur Segar',
                'category_id' => $catSayur->id,
                'unit_id' => $units['kg']->id,
                'supplier_id' => $supPangan->id,
                'unit_price' => 12000,
                'current_stock' => 30,
                'minimum_stock' => 15,
                'is_packaging' => false,
            ],
            'telur' => [
                'sku' => 'BHN-005',
                'name' => 'Telur Ayam',
                'category_id' => $catProtein->id,
                'unit_id' => $units['butir']->id,
                'supplier_id' => $supTernak->id,
                'unit_price' => 2000,
                'current_stock' => 80,
                'minimum_stock' => 100,
                'is_packaging' => false,
            ],
            'buah' => [
                'sku' => 'BHN-006',
                'name' => 'Buah Potong / Pisang',
                'category_id' => $catSayur->id,
                'unit_id' => $units['pcs']->id,
                'supplier_id' => $supPangan->id,
                'unit_price' => 1500,
                'current_stock' => 120,
                'minimum_stock' => 50,
                'is_packaging' => false,
            ],
            'puding' => [
                'sku' => 'BHN-007',
                'name' => 'Puding Cup',
                'category_id' => $catPendamping->id,
                'unit_id' => $units['pcs']->id,
                'supplier_id' => $supPangan->id,
                'unit_price' => 2500,
                'current_stock' => 90,
                'minimum_stock' => 40,
                'is_packaging' => false,
            ],
            'kerupuk' => [
                'sku' => 'BHN-008',
                'name' => 'Kerupuk Udang',
                'category_id' => $catPendamping->id,
                'unit_id' => $units['pack']->id,
                'supplier_id' => $supPangan->id,
                'unit_price' => 1000,
                'current_stock' => 200,
                'minimum_stock' => 50,
                'is_packaging' => false,
            ],
            'packaging_box' => [
                'sku' => 'BHN-009',
                'name' => 'Box Katering & Sendok Tisu',
                'category_id' => $catKemasan->id,
                'unit_id' => $units['pcs']->id,
                'supplier_id' => $supKemasan->id,
                'unit_price' => 1500,
                'current_stock' => 400,
                'minimum_stock' => 150,
                'is_packaging' => true,
            ],
            'packaging_tumpeng' => [
                'sku' => 'BHN-010',
                'name' => 'Tampah & Dekorasi Tumpeng',
                'category_id' => $catKemasan->id,
                'unit_id' => $units['pcs']->id,
                'supplier_id' => $supKemasan->id,
                'unit_price' => 25000,
                'current_stock' => 15,
                'minimum_stock' => 5,
                'is_packaging' => true,
            ],
        ];

        $ingredients = [];
        foreach ($ingredientsList as $key => $data) {
            $ing = Ingredient::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'name' => $data['name'],
                    'ingredient_category_id' => $data['category_id'],
                    'ingredient_unit_id' => $data['unit_id'],
                    'supplier_id' => $data['supplier_id'],
                    'unit_price' => $data['unit_price'],
                    'average_price' => $data['unit_price'],
                    'current_stock' => $data['current_stock'],
                    'minimum_stock' => $data['minimum_stock'],
                    'is_packaging' => $data['is_packaging'],
                    'is_active' => true,
                    'last_purchased_at' => now()->subDays(2)->toDateString(),
                ]
            );

            Inventory::updateOrCreate(
                ['ingredient_id' => $ing->id],
                [
                    'current_stock' => $ing->current_stock,
                    'minimum_stock' => $ing->minimum_stock,
                    'average_price' => $ing->average_price,
                    'last_purchased_at' => $ing->last_purchased_at,
                ]
            );

            $ingredients[$key] = $ing;
        }

        // Product Categories
        $catNasiBox = ProductCategory::updateOrCreate(
            ['slug' => 'nasi-box'],
            [
                'name' => 'Nasi Box',
                'counts_toward_box_capacity' => true,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $catTumpeng = ProductCategory::updateOrCreate(
            ['slug' => 'tumpeng'],
            [
                'name' => 'Tumpeng',
                'counts_toward_box_capacity' => false,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        // Products
        $paketA = Product::updateOrCreate(
            ['code' => 'PKT-A'],
            [
                'product_category_id' => $catNasiBox->id,
                'name' => 'Paket A',
                'slug' => 'paket-a',
                'price' => 18000,
                'description' => 'Paket hemat praktis dengan nasi putih pulen, ayam goreng bumbu rempah, tumis sayur segar, dan kerupuk udang.',
                'contents_list' => ['Nasi', 'Ayam goreng', 'Sayur', 'Kerupuk'],
                'photo_path' => 'images/paketA.webp',
                'is_active' => true,
                'is_featured' => true,
                'min_order' => 20,
                'unit' => 'box',
                'counts_toward_box_capacity' => true,
                'uses_rice' => true,
                'additional_cost' => 500,
            ]
        );

        $paketB = Product::updateOrCreate(
            ['code' => 'PKT-B'],
            [
                'product_category_id' => $catNasiBox->id,
                'name' => 'Paket B',
                'slug' => 'paket-b',
                'price' => 25000,
                'description' => 'Paket lengkap dengan nasi, ayam pilihan, sayur segar, telur balado utuh, kerupuk, dan buah pencuci mulut.',
                'contents_list' => ['Nasi', 'Ayam', 'Sayur', 'Kerupuk', 'Telur balado', 'Buah'],
                'photo_path' => 'images/paketB.webp',
                'is_active' => true,
                'is_featured' => true,
                'min_order' => 20,
                'unit' => 'box',
                'counts_toward_box_capacity' => true,
                'uses_rice' => true,
                'additional_cost' => 1000,
            ]
        );

        // Paket C TIDAK menggunakan nasi
        $paketC = Product::updateOrCreate(
            ['code' => 'PKT-C'],
            [
                'product_category_id' => $catNasiBox->id,
                'name' => 'Paket C',
                'slug' => 'paket-c',
                'price' => 35000,
                'description' => 'Paket spesial hantaran 1 ekor ayam bakar utuh bumbu madu rempah, dilengkapi sayur, telur, dan puding lembut (Tanpa Nasi).',
                'contents_list' => ['1 ekor ayam bakar utuh', 'Sayur', 'Telur', 'Puding'],
                'photo_path' => 'images/paketC.webp',
                'is_active' => true,
                'is_featured' => true,
                'min_order' => 20,
                'unit' => 'box',
                'counts_toward_box_capacity' => true,
                'uses_rice' => false,
                'additional_cost' => 1500,
            ]
        );

        $tumpengMini = Product::updateOrCreate(
            ['code' => 'TMP-MINI'],
            [
                'product_category_id' => $catTumpeng->id,
                'name' => 'Tumpeng Mini',
                'slug' => 'tumpeng-mini',
                'price' => 150000,
                'description' => 'Tumpeng kuning lengkap untuk syukuran keluarga atau rapat kantor dengan kapasitas 10 orang.',
                'contents_list' => ['Nasi kuning tumpeng', 'Ayam goreng / bakar', 'Telur balado & rawis', 'Urap sayur & kering tempe', 'Kerupuk'],
                'photo_path' => 'images/tumpengMini.webp',
                'is_active' => true,
                'is_featured' => true,
                'min_order' => 1,
                'unit' => 'paket',
                'capacity_people' => 10,
                'counts_toward_box_capacity' => false,
                'uses_rice' => true,
                'additional_cost' => 5000,
            ]
        );

        $tumpengBesar = Product::updateOrCreate(
            ['code' => 'TMP-BESAR'],
            [
                'product_category_id' => $catTumpeng->id,
                'name' => 'Tumpeng Besar',
                'slug' => 'tumpeng-besar',
                'price' => 450000,
                'description' => 'Tumpeng besar istimewa di atas tampah hias untuk peresmian dan tasyakuran besar dengan kapasitas 40 orang.',
                'contents_list' => ['Nasi kuning tumpeng besar', 'Ayam ingkung & ayam goreng', 'Telur balado & perkedel', 'Urap sayur, mie goreng, sambal goreng', 'Buah & kerupuk'],
                'photo_path' => 'images/tumpengBesar.webp',
                'is_active' => true,
                'is_featured' => true,
                'min_order' => 1,
                'unit' => 'paket',
                'capacity_people' => 40,
                'counts_toward_box_capacity' => false,
                'uses_rice' => true,
                'additional_cost' => 15000,
            ]
        );

        /** @var HppCalculationService $hppService */
        $hppService = app(HppCalculationService::class);

        // Resep Paket A (Nasi, Ayam goreng, Sayur, Kerupuk, Packaging)
        $hppService->syncRecipe($paketA, [
            ['ingredient_id' => $ingredients['beras']->id, 'quantity' => 0.10],
            ['ingredient_id' => $ingredients['ayam_potong']->id, 'quantity' => 0.20],
            ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 0.08],
            ['ingredient_id' => $ingredients['kerupuk']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['packaging_box']->id, 'quantity' => 1],
        ], 500);

        // Resep Paket B (Nasi, Ayam, Sayur, Kerupuk, Telur balado, Buah, Packaging)
        $hppService->syncRecipe($paketB, [
            ['ingredient_id' => $ingredients['beras']->id, 'quantity' => 0.10],
            ['ingredient_id' => $ingredients['ayam_potong']->id, 'quantity' => 0.25],
            ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 0.08],
            ['ingredient_id' => $ingredients['kerupuk']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['telur']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['buah']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['packaging_box']->id, 'quantity' => 1],
        ], 1000);

        // Resep Paket C (Ayam bakar utuh 1 ekor, Sayur, Telur, Puding, Packaging - TANPA NASI)
        $hppService->syncRecipe($paketC, [
            ['ingredient_id' => $ingredients['ayam_utuh']->id, 'quantity' => 1.0],
            ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 0.10],
            ['ingredient_id' => $ingredients['telur']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['puding']->id, 'quantity' => 1],
            ['ingredient_id' => $ingredients['packaging_box']->id, 'quantity' => 1],
        ], 1500);

        // Resep Tumpeng Mini (10 orang)
        $hppService->syncRecipe($tumpengMini, [
            ['ingredient_id' => $ingredients['beras']->id, 'quantity' => 1.2],
            ['ingredient_id' => $ingredients['ayam_potong']->id, 'quantity' => 1.5],
            ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 0.8],
            ['ingredient_id' => $ingredients['telur']->id, 'quantity' => 6],
            ['ingredient_id' => $ingredients['kerupuk']->id, 'quantity' => 5],
            ['ingredient_id' => $ingredients['packaging_tumpeng']->id, 'quantity' => 1],
        ], 5000);

        // Resep Tumpeng Besar (40 orang)
        $hppService->syncRecipe($tumpengBesar, [
            ['ingredient_id' => $ingredients['beras']->id, 'quantity' => 4.5],
            ['ingredient_id' => $ingredients['ayam_potong']->id, 'quantity' => 5.0],
            ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 2.5],
            ['ingredient_id' => $ingredients['telur']->id, 'quantity' => 20],
            ['ingredient_id' => $ingredients['buah']->id, 'quantity' => 15],
            ['ingredient_id' => $ingredients['kerupuk']->id, 'quantity' => 15],
            ['ingredient_id' => $ingredients['packaging_tumpeng']->id, 'quantity' => 1],
        ], 15000);

        // Hanya seed data pesanan & tugas contoh jika bukan di environment testing dan belum ada pesanan contoh
        if (app()->environment('testing') || \App\Models\Order::count() > 0) {
            return;
        }

        /** @var OrderService $orderService */
        $orderService = app(OrderService::class);
        /** @var PaymentService $paymentService */
        $paymentService = app(PaymentService::class);
        /** @var InventoryService $inventoryService */
        $inventoryService = app(InventoryService::class);

        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        // Buat contoh pembelian bahan
        $inventoryService->recordPurchase([
            'purchase_date' => $today->copy()->subDays(2)->toDateString(),
            'supplier_id' => $supPangan->id,
            'purchased_by' => $employees[1]->id,
            'payment_method' => 'transfer_bank',
            'notes' => 'Belanja stok beras dan sayur awal pekan',
            'items' => [
                ['ingredient_id' => $ingredients['beras']->id, 'quantity' => 25, 'unit_price' => 14000],
                ['ingredient_id' => $ingredients['sayur']->id, 'quantity' => 15, 'unit_price' => 12000],
            ],
        ]);

        // Contoh Pengeluaran Operasional
        Expense::updateOrCreate(
            ['expense_number' => 'EXP-DEMO-0001'],
            [
                'expense_date' => $today->toDateString(),
                'category' => 'gas',
                'title' => 'Pengisian 4 Tabung Gas LPG 12 Kg Dapur',
                'amount' => 840000,
                'payment_method' => 'tunai',
                'recorded_by' => $owner->id,
                'notes' => 'Kebutuhan bahan bakar memasak minggu ini',
            ]
        );

        Expense::updateOrCreate(
            ['expense_number' => 'EXP-DEMO-0002'],
            [
                'expense_date' => $today->toDateString(),
                'category' => 'transportasi',
                'title' => 'BBM Mobil Operasional Pengiriman Bojonegoro',
                'amount' => 350000,
                'payment_method' => 'tunai',
                'recorded_by' => $owner->id,
                'notes' => 'Operasional kurir pengiriman pesanan',
            ]
        );

        // Pesanan Contoh 1: Untuk Hari Ini (Dalam Produksi - 50 Paket A + 30 Paket B + 20 Paket C = 100 Box)
        $order1 = $orderService->createOrder([
            'user_id' => $demoCustomerUser->id,
            'customer_name' => 'Andi Wijaya',
            'customer_whatsapp' => '081298765432',
            'customer_email' => 'pelanggan@laukita.id',
            'delivery_address' => 'Jl. Melati No. 123, Kec. Bojonegoro, Kab. Bojonegoro',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_date' => $today->toDateString(),
            'delivery_time' => '10:00',
            'notes' => 'Sambal dipisah dalam plastik klip, dikirim tepat pukul 10.00 WIB.',
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 50],
                ['product_id' => $paketB->id, 'quantity' => 30],
                ['product_id' => $paketC->id, 'quantity' => 20],
            ],
        ], $today->copy()->subDays(10));

        $order1 = $orderService->confirmOrder($order1, 'Pesanan diperiksa dan dikonfirmasi.', $owner->id);
        $paymentService->submitPayment($order1, [
            'transaction_type' => 'dp',
            'amount' => (float) $order1->dp_amount,
            'payment_method' => 'transfer_bank',
            'sender_bank' => 'BCA',
            'auto_verify' => true,
            'verified_by' => $owner->id,
            'notes' => 'DP 50% terverifikasi via mutasi BCA',
        ]);
        $order1->refresh();
        $orderService->updateOrderStatus($order1, 'dalam_produksi', 'Sedang dimasak di dapur utama.', $owner->id);

        // Pesanan Contoh 2: Untuk Hari Ini (Lunas & Terkonfirmasi - 80 Paket A = 80 Box)
        $order2 = $orderService->createOrder([
            'customer_name' => 'Budi Santoso (Kantor Kecamatan)',
            'customer_whatsapp' => '081345678912',
            'delivery_address' => 'Jl. Teuku Umar No. 14, Bojonegoro',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_date' => $today->toDateString(),
            'delivery_time' => '11:30',
            'notes' => 'Acara rapat koordinasi kecamatan.',
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 80],
            ],
        ], $today->copy()->subDays(5));

        $order2 = $orderService->confirmOrder($order2, 'Pesanan lunas dan siap diproduksi.', $owner->id);
        $paymentService->submitPayment($order2, [
            'transaction_type' => 'pelunasan',
            'amount' => (float) $order2->total_amount,
            'payment_method' => 'transfer_bank',
            'sender_bank' => 'BRI',
            'auto_verify' => true,
            'verified_by' => $owner->id,
            'notes' => 'Pembayaran langsung lunas 100%',
        ]);

        // Pesanan Contoh 3: Untuk H+4 (Menunggu Verifikasi DP - 40 Paket B + 1 Tumpeng Mini)
        $order3 = $orderService->createOrder([
            'customer_name' => 'Sari Puspita',
            'customer_whatsapp' => '081399887766',
            'delivery_address' => 'Perum Pacul Permai Blok C-8, Bojonegoro',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_date' => $today->copy()->addDays(4)->toDateString(),
            'delivery_time' => '09:00',
            'notes' => 'Pengajian rutin ibu-ibu.',
            'items' => [
                ['product_id' => $paketB->id, 'quantity' => 40],
                ['product_id' => $tumpengMini->id, 'quantity' => 1],
            ],
        ], $today);

        $order3 = $orderService->confirmOrder($order3, 'Pesanan dikonfirmasi, menunggu verifikasi DP QRIS.', $owner->id);
        $paymentService->submitPayment($order3, [
            'transaction_type' => 'dp',
            'payment_method' => 'qris',
            'proof_path' => 'images/paketB.webp',
            'auto_verify' => false,
            'notes' => 'Transfer QRIS DP 50%',
        ]);

        // Tugas Karyawan Contoh Hari Ini
        $sampleTasks = [
            [
                'title' => 'Belanja bahan kekurangan telur & ayam segar di Pasar Kota',
                'task_type' => 'belanja_bahan',
                'assigned_to' => $employees[1]->id,
                'priority' => 'tinggi',
                'status' => 'selesai',
                'completed_at' => now()->subHours(2),
            ],
            [
                'title' => 'Input nota pembelian bahan pagi ke sistem',
                'task_type' => 'pencatatan_pembelian',
                'assigned_to' => $employees[1]->id,
                'priority' => 'normal',
                'status' => 'selesai',
                'completed_at' => now()->subHour(),
            ],
            [
                'title' => 'Persiapan bahan & pemotongan sayur produksi 180 box',
                'task_type' => 'persiapan_bahan',
                'assigned_to' => $employees[1]->id,
                'priority' => 'tinggi',
                'status' => 'dalam_proses',
                'completed_at' => null,
            ],
            [
                'title' => 'Packing 130 Paket A & 30 Paket B beserta kelengkapan sendok tisu',
                'task_type' => 'packing_pesanan',
                'assigned_to' => $employees[3]->id,
                'priority' => 'tinggi',
                'status' => 'pending',
                'completed_at' => null,
                'order_id' => $order1->id,
            ],
            [
                'title' => 'Pengiriman & dokumentasi pesanan Andi Wijaya (Jl. Melati No. 123)',
                'task_type' => 'pengiriman',
                'assigned_to' => $employees[2]->id,
                'priority' => 'tinggi',
                'status' => 'pending',
                'completed_at' => null,
                'order_id' => $order1->id,
            ],
        ];

        foreach ($sampleTasks as $t) {
            EmployeeTask::updateOrCreate(
                [
                    'title' => $t['title'],
                    'task_date' => $today->toDateString(),
                ],
                [
                    'task_type' => $t['task_type'],
                    'assigned_to' => $t['assigned_to'],
                    'assigned_by' => $owner->id,
                    'order_id' => $t['order_id'] ?? null,
                    'deadline_at' => $today->copy()->setTime(9, 30),
                    'priority' => $t['priority'],
                    'status' => $t['status'],
                    'completed_at' => $t['completed_at'],
                    'description' => 'Pastikan standar kebersihan dan ketepatan jumlah box sesuai SOP LauKita Katering.',
                ]
            );
        }
    }
}
