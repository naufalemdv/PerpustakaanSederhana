<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
           [
            'judul' => 'Pemrograman Javascript',
            'pengarang' => 'Anton',
            'tahun_terbit' => '2024',
           ], 
           [
            'judul' => 'Pemrograman Python',
            'pengarang' => 'Saepul',
            'tahun_terbit' => '2023',
           ], 
        ];
        DB::table('buku')->insert($buku);
    }
}
