<?php

namespace Database\Seeders;

use App\Model\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::insert([
            'role' => 1,
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'mobile' => '123456789',
            'password' => Hash::make('123456')
        ]);
    }
}
