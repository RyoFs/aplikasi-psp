<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Hash; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'nama' => 'admin',
            'email' => 'admin@gmail.com',
            'nohp' => '08515123213',
            'alamat' => 'jln pankid',
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        DB::table('users')->insert([
            'nama' => 'pn',
            'email' => 'pn@gmail.com',
            'nohp' => '0851512313',
            'alamat' => 'jln pengadilan',
            'username' => 'pn',
            'password' => Hash::make('pn'),
            'role' => 'pn',
        ]);

        DB::table('users')->insert([
            'nama' => 'capil',
            'email' => 'capil@gmail.com',
            'nohp' => '0851512123',
            'alamat' => 'jln capil',
            'username' => 'capil',
            'password' => Hash::make('capil'),
            'role' => 'capil',
        ]);

        DB::table('users')->insert([
            'nama' => 'pemohon',
            'email' => 'pemohon@gmail.com',
            'nohp' => '0837123312',
            'alamat' => 'jln pabaton',
            'username' => 'pemohon',
            'password' => Hash::make('pemohon'),
            'role' => 'user',
        ]);
    }
}
