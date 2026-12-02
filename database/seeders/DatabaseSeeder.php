<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Elektronik', 'description' => 'Peralatan elektronik dan komputer'],
            ['name' => 'Perabot', 'description' => 'Meja, kursi, lemari, dan perabot'],
            ['name' => 'Peralatan Kantor', 'description' => 'Peralatan penunjang administrasi'],
        ] as $row) Category::firstOrCreate(['name' => $row['name']], $row);

        foreach (['Ruang Kantor', 'Ruang Kelas', 'Gudang'] as $name) {
            Location::firstOrCreate(['name' => $name]);
        }

        foreach ([
            ['name' => 'Administrator', 'email' => 'admin@skb.local', 'role' => 'admin'],
            ['name' => 'Petugas Inventaris', 'email' => 'petugas@skb.local', 'role' => 'petugas'],
            ['name' => 'Pimpinan', 'email' => 'pimpinan@skb.local', 'role' => 'pimpinan'],
            ['name' => 'Pegawai', 'email' => 'pegawai@skb.local', 'role' => 'pegawai'],
        ] as $user) {
            User::firstOrCreate(['email' => $user['email']], $user + ['password' => 'password']);
        }
    }
}
