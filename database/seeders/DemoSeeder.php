<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// database/seeders/DemoSeeder.php
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name'=>'مدیر سیستم',
            'email'=>'admin@example.com',
            'role'=>'admin',
            'password'=>bcrypt('password'),
        ]);

        \App\Models\User::factory(5)->create();
        \App\Models\Menu::factory(20)->create();

        \App\Models\Discount::create([
            'code'=>'FRUIT10',
            'type'=>'percent',
            'value'=>10,
            'min_order_total'=>20,
            'max_uses'=>100,
            'used_count'=>0,
            'per_user_limit'=>3,
            'is_active'=>true,
            'starts_at'=>now()->subDay(),
            'expires_at'=>now()->addMonth(),
        ]);
    }
}

