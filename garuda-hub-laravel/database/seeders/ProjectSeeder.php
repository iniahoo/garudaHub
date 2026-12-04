<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Project;
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'client_id' => 2,
            'judul' => 'Pembuatan Website Toko Online',
            'deskripsi' => 'Membutuhkan website toko online dengan fitur katalog produk dan keranjang belanja.',
            'kategori' => 'Web Development',
            'budget_min' => 3000000,
            'budget_max' => 5000000,
            'batas_lelang' => '2027-01-15',
            'status' => 'terbuka',
        ]);
        Project::create([
            'client_id' => 3,
            'judul' => 'Pembuatan Aplikasi Kasir',
            'deskripsi' => 'Membutuhkan aplikasi kasir sederhana untuk membantu transaksi penjualan.',
            'kategori' => 'Software Development',
            'budget_min' => 4000000,
            'budget_max' => 7000000,
            'batas_lelang' => '2027-01-20',
            'status' => 'terbuka',
        ]);
        Project::create([
            'client_id' => 2,
            'judul' => 'Desain UI UX Aplikasi Mobile',
            'deskripsi' => 'Membutuhkan desain antarmuka aplikasi mobile yang modern dan mudah digunakan.',
            'kategori' => 'UI UX Design',
            'budget_min' => 1500000,
            'budget_max' => 3000000,
            'batas_lelang' => '2027-01-25',
            'status' => 'terbuka',
        ]);
    }
}