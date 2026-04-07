<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Branches ──────────────────────────────────
        $mainBranch = Branch::create([
            'name'      => 'Main Store',
            'address'   => '123 Commerce Street, Downtown',
            'phone'     => '+1-555-0100',
            'email'     => 'main@posstore.com',
            'is_active' => true,
        ]);

        $branch2 = Branch::create([
            'name'      => 'Mall Branch',
            'address'   => 'Shop 45, Grand Mall, 2nd Floor',
            'phone'     => '+1-555-0200',
            'email'     => 'mall@posstore.com',
            'is_active' => true,
        ]);

        // ── Settings ──────────────────────────────────
        Setting::set('shop_name', 'POS Pro Store', $mainBranch->id);
        Setting::set('footer_message', 'Thank you for shopping with us!', $mainBranch->id);
        Setting::set('tax_rate', '0', $mainBranch->id);
        Setting::set('currency', '$', $mainBranch->id);
        Setting::set('shop_name', 'POS Pro - Mall', $branch2->id);
        Setting::set('footer_message', 'Visit us again soon!', $branch2->id);

        // ── Users ─────────────────────────────────────
        User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@pos.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'branch_id' => null,
        ]);

        User::create([
            'name'      => 'John Manager',
            'email'     => 'manager@pos.com',
            'password'  => Hash::make('password'),
            'role'      => 'manager',
            'branch_id' => $mainBranch->id,
        ]);

        User::create([
            'name'      => 'Sarah Cashier',
            'email'     => 'cashier@pos.com',
            'password'  => Hash::make('password'),
            'role'      => 'cashier',
            'branch_id' => $mainBranch->id,
        ]);

        // ── Categories ────────────────────────────────
        $categories = [
            ['name' => 'Beverages',   'description' => 'Drinks, juices, water, and more'],
            ['name' => 'Snacks',      'description' => 'Chips, biscuits, and snack foods'],
            ['name' => 'Dairy',       'description' => 'Milk, cheese, yogurt, butter'],
            ['name' => 'Electronics', 'description' => 'Gadgets, accessories, and cables'],
            ['name' => 'Bakery',      'description' => 'Fresh bread, cakes, and pastries'],
            ['name' => 'Household',   'description' => 'Cleaning and household supplies'],
        ];

        $cats = [];
        foreach ($categories as $cat) {
            $cats[] = Category::create($cat);
        }

        // ── Suppliers ─────────────────────────────────
        $supplier1 = Supplier::create([
            'name' => 'Premium Distributors Ltd', 'contact_person' => 'Mike Thompson',
            'phone' => '+1-555-1000', 'email' => 'mike@premiumdist.com', 'address' => '10 Industrial Blvd, Warehouse District',
        ]);
        $supplier2 = Supplier::create([
            'name' => 'Global Goods Co.', 'contact_person' => 'Lisa Chen',
            'phone' => '+1-555-2000', 'email' => 'lisa@globalgoods.com', 'address' => '200 Trade Center Ave',
        ]);

        // ── Products ──────────────────────────────────
        $products = [
            // Beverages
            ['name' => 'Coca-Cola 500ml', 'sku' => 'BEV-001', 'barcode' => '049000006292', 'category' => 0, 'cost' => 0.60, 'price' => 1.50, 'stock' => 200, 'threshold' => 30],
            ['name' => 'Pepsi 1.5L', 'sku' => 'BEV-002', 'barcode' => '012000028501', 'category' => 0, 'cost' => 1.00, 'price' => 2.50, 'stock' => 150, 'threshold' => 20],
            ['name' => 'Orange Juice 1L', 'sku' => 'BEV-003', 'barcode' => 'OJ-TA-1000', 'category' => 0, 'cost' => 1.50, 'price' => 3.50, 'stock' => 80, 'threshold' => 15],
            ['name' => 'Mineral Water 500ml', 'sku' => 'BEV-004', 'barcode' => 'MW-CR-0500', 'category' => 0, 'cost' => 0.30, 'price' => 0.99, 'stock' => 300, 'threshold' => 50],
            ['name' => 'Red Bull 250ml', 'sku' => 'BEV-005', 'barcode' => '9002490100070', 'category' => 0, 'cost' => 1.00, 'price' => 2.99, 'stock' => 100, 'threshold' => 20],

            // Snacks
            ['name' => "Lays Chips Classic", 'sku' => 'SNK-001', 'barcode' => '028400097451', 'category' => 1, 'cost' => 0.75, 'price' => 1.99, 'stock' => 120, 'threshold' => 20],
            ['name' => 'Oreo Cookies',        'sku' => 'SNK-002', 'barcode' => '044000031374', 'category' => 1, 'cost' => 1.20, 'price' => 2.99, 'stock' => 90, 'threshold' => 15],
            ['name' => 'Pringles Original',   'sku' => 'SNK-003', 'barcode' => '038000845321', 'category' => 1, 'cost' => 1.50, 'price' => 3.49, 'stock' => 70, 'threshold' => 10],
            ['name' => 'Kit Kat 4-Finger',    'sku' => 'SNK-004', 'barcode' => '7622210289162', 'category' => 1, 'cost' => 0.80, 'price' => 1.79, 'stock' => 8, 'threshold' => 15],

            // Dairy
            ['name' => 'Full Cream Milk 1L', 'sku' => 'DAI-001', 'barcode' => 'ML-AN-1000', 'category' => 2, 'cost' => 0.90, 'price' => 1.99, 'stock' => 60, 'threshold' => 15],
            ['name' => 'Greek Yogurt 500g',  'sku' => 'DAI-002', 'barcode' => 'YG-CH-500', 'category' => 2, 'cost' => 1.50, 'price' => 3.29, 'stock' => 40, 'threshold' => 10],
            ['name' => 'Cheddar Cheese 250g','sku' => 'DAI-003', 'barcode' => 'CH-CR-250', 'category' => 2, 'cost' => 2.00, 'price' => 4.49, 'stock' => 30, 'threshold' => 8],

            // Electronics
            ['name' => 'USB-C Cable 1m',     'sku' => 'ELC-001', 'barcode' => 'USB-C-1M-BK', 'category' => 3, 'cost' => 2.00, 'price' => 9.99, 'stock' => 50, 'threshold' => 10],
            ['name' => 'Phone Charger 20W',  'sku' => 'ELC-002', 'barcode' => 'CHG-20W-TYC', 'category' => 3, 'cost' => 5.00, 'price' => 19.99, 'stock' => 25, 'threshold' => 5],
            ['name' => 'AA Batteries Pack 4','sku' => 'ELC-003', 'barcode' => 'BAT-AA-4', 'category' => 3, 'cost' => 1.50, 'price' => 4.99, 'stock' => 80, 'threshold' => 15],

            // Bakery
            ['name' => 'White Bread Loaf',   'sku' => 'BAK-001', 'barcode' => 'BR-WH-700', 'category' => 4, 'cost' => 0.80, 'price' => 2.49, 'stock' => 30, 'threshold' => 5],
            ['name' => 'Croissant',          'sku' => 'BAK-002', 'barcode' => 'CR-BT-01', 'category' => 4, 'cost' => 0.50, 'price' => 1.49, 'stock' => 0, 'threshold' => 5],

            // Household
            ['name' => 'Dish Soap 500ml',         'sku' => 'HSH-001', 'barcode' => 'DS-DW-500', 'category' => 5, 'cost' => 0.70, 'price' => 2.49, 'stock' => 60, 'threshold' => 10],
            ['name' => 'Hand Sanitizer 100ml',    'sku' => 'HSH-002', 'barcode' => 'HS-100', 'category' => 5, 'cost' => 0.60, 'price' => 1.99, 'stock' => 5, 'threshold' => 10],
        ];

        foreach ($products as $pd) {
            Product::create([
                'category_id'         => $cats[$pd['category']]->id,
                'name'                => $pd['name'],
                'sku'                 => $pd['sku'],
                'barcode'             => $pd['barcode'],
                'cost_price'          => $pd['cost'],
                'selling_price'       => $pd['price'],
                'stock_quantity'      => $pd['stock'],
                'low_stock_threshold' => $pd['threshold'],
                'is_active'           => true,
            ]);
        }

        echo "\n✅ Seeder complete! Use these credentials:\n";
        echo "   Admin:   admin@pos.com / password\n";
        echo "   Manager: manager@pos.com / password\n";
        echo "   Cashier: cashier@pos.com / password\n";
    }
}
