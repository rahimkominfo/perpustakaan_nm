<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        $this->db->table('users')->insert([
            'full_name'  => 'Administrator',
            'username'   => 'admin',
            'email'      => 'admin@nailulmaram.id',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Sample member user
        $this->db->table('users')->insert([
            'full_name'  => 'Member Demo',
            'username'   => 'member',
            'email'      => 'member@nailulmaram.id',
            'password'   => password_hash('member123', PASSWORD_DEFAULT),
            'role'       => 'member',
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Categories
        $categories = [
            ['name' => 'Fiqih',              'slug' => 'fiqih',      'type' => 'all'],
            ['name' => 'Tafsir',             'slug' => 'tafsir',     'type' => 'all'],
            ['name' => 'Sirah Nabawiyah',    'slug' => 'sirah',      'type' => 'all'],
            ['name' => 'Aqidah',             'slug' => 'aqidah',     'type' => 'all'],
            ['name' => 'Adab & Akhlak',      'slug' => 'akhlaq',     'type' => 'all'],
            ['name' => 'Hadits',             'slug' => 'hadits',     'type' => 'all'],
            ['name' => 'Sejarah Islam',      'slug' => 'sejarah',    'type' => 'buku'],
            ['name' => 'Umum',               'slug' => 'umum',       'type' => 'all'],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($categories as $cat) {
            $cat['created_at'] = $now;
            $cat['updated_at'] = $now;
            $this->db->table('categories')->insert($cat);
        }

        // Settings
        $settings = [
            ['key' => 'site_name',        'value' => 'Perpustakaan Digital Masjid Jami Nailul Maram', 'updated_at' => $now],
            ['key' => 'site_description', 'value' => 'Perpustakaan Digital & Ruang Arsip Terpadu',     'updated_at' => $now],
            ['key' => 'mosque_address',   'value' => 'Masjid Jami Nailul Maram',                      'updated_at' => $now],
        ];

        foreach ($settings as $s) {
            $this->db->table('settings')->insert($s);
        }
    }
}
