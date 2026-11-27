<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        Medicine::insert([
            ['name' => 'Paracetamol 500mg', 'category' => 'Flu & Batuk', 'price' => 8000, 'stock' => 100, 'description' => 'Pereda demam dan nyeri.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Paracetamol', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ibuprofen 400mg', 'category' => 'Flu & Batuk', 'price' => 18000, 'stock' => 60, 'description' => 'Membantu meredakan nyeri dan peradangan.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Ibuprofen', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vitamin C 500mg', 'category' => 'Vitamin & Imun', 'price' => 25000, 'stock' => 50, 'description' => 'Suplemen untuk membantu menjaga daya tahan tubuh.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Vitamin+C', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vitamin D3 1000 IU', 'category' => 'Vitamin & Imun', 'price' => 42000, 'stock' => 45, 'description' => 'Suplemen vitamin D untuk kesehatan tulang dan imun.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Vitamin+D3', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Antasida Tablet', 'category' => 'Pencernaan', 'price' => 12000, 'stock' => 75, 'description' => 'Membantu meredakan gejala maag dan asam lambung.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Antasida', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Omeprazole 20mg', 'category' => 'Pencernaan', 'price' => 28000, 'stock' => 35, 'description' => 'Membantu mengurangi produksi asam lambung.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Omeprazole', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'OBH Sirup 100ml', 'category' => 'Flu & Batuk', 'price' => 16500, 'stock' => 40, 'description' => 'Sirup untuk membantu meredakan batuk berdahak.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=OBH+Sirup', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lo Han Kuo Sirup', 'category' => 'Flu & Batuk', 'price' => 22000, 'stock' => 32, 'description' => 'Membantu melegakan tenggorokan dan meredakan batuk.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Lo+Han+Kuo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Betadine Antiseptic 30ml', 'category' => 'P3K & Luka', 'price' => 19000, 'stock' => 55, 'description' => 'Antiseptik untuk membersihkan luka ringan.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Betadine', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Hansaplast Plester Luka', 'category' => 'P3K & Luka', 'price' => 15000, 'stock' => 80, 'description' => 'Plester pelindung untuk luka kecil.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Hansaplast', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Minyak Telon 60ml', 'category' => 'Ibu & Anak', 'price' => 24000, 'stock' => 38, 'description' => 'Minyak telon hangat untuk bayi dan anak.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Minyak+Telon', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Susu Formula Anak 400g', 'category' => 'Ibu & Anak', 'price' => 78000, 'stock' => 25, 'description' => 'Nutrisi pendamping untuk tumbuh kembang anak.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Susu+Anak', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Masker Medis 3 Ply', 'category' => 'Alat Kesehatan', 'price' => 18000, 'stock' => 120, 'description' => 'Masker medis sekali pakai untuk perlindungan harian.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Masker+Medis', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Termometer Digital', 'category' => 'Alat Kesehatan', 'price' => 65000, 'stock' => 20, 'description' => 'Termometer digital dengan hasil pengukuran cepat.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Termometer', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Salep Kulit 10g', 'category' => 'Perawatan Kulit', 'price' => 21000, 'stock' => 28, 'description' => 'Membantu merawat iritasi kulit ringan.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Salep+Kulit', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sunscreen SPF 50', 'category' => 'Perawatan Kulit', 'price' => 89000, 'stock' => 18, 'description' => 'Perlindungan kulit dari paparan sinar UVA dan UVB.', 'image' => 'https://placehold.co/600x600/CCFBF1/0F766E?text=Sunscreen', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
