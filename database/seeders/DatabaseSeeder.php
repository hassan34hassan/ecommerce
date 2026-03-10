<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Role, Product};

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $admin  = Role::create(['name' => 'admin']);
        $client = Role::create(['name' => 'client']);

        $adminUser = User::create(['name' => 'Admin', 'email' => 'admin@shop.com', 'password' => Hash::make('password123')]);
        $adminUser->roles()->attach($admin->id);

        $clientUser = User::create(['name' => 'Client', 'email' => 'client@shop.com', 'password' => Hash::make('password123')]);
        $clientUser->roles()->attach($client->id);

        $products = [
            ['name' => 'Leather Wallet',   'price' => 49.99],
            ['name' => 'Wool Sweater',     'price' => 89.99],
            ['name' => 'Ceramic Mug',      'price' => 24.99],
            ['name' => 'Canvas Backpack',  'price' => 119.00],
            ['name' => 'Wooden Watch',     'price' => 199.00],
            ['name' => 'Linen Tote Bag',   'price' => 34.50],
            ['name' => 'Brass Pen',        'price' => 29.99],
            ['name' => 'Cotton Scarf',     'price' => 44.00],
        ];
        foreach ($products as $p) Product::create($p);
    }
}
