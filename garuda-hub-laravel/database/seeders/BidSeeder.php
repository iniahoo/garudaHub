<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bid;

class BidSeeder extends Seeder
{
    public function run(): void
    {
        Bid::create([
            'project_id' => 1,
            'developer_id' => 4,
            'harga' => 4000000,
            'durasi' => 14,
            'proposal' => 'Saya berpengalaman membuat website toko online dengan desain responsif dan fitur lengkap.',
            'is_winner' => false,
        ]);

        Bid::create([
            'project_id' => 2,
            'developer_id' => 5,
            'harga' => 5500000,
            'durasi' => 21,
            'proposal' => 'Saya siap mengembangkan aplikasi kasir sederhana yang mudah digunakan dan sesuai kebutuhan.',
            'is_winner' => false,
        ]);

        Bid::create([
            'project_id' => 3,
            'developer_id' => 4,
            'harga' => 2000000,
            'durasi' => 10,
            'proposal' => 'Saya memiliki pengalaman dalam membuat desain UI UX aplikasi mobile yang modern.',
            'is_winner' => false,
        ]);
    }
}