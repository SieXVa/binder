<?php

namespace Database\Seeders;

use App\Models\M_KetertarikanInvestor;
use App\Models\M_ProfilUmkm;
use App\Models\M_User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== Akun Dummy =====
        $admin = M_User::create([
            'name' => 'Admin Binder',
            'email' => 'admin@binder.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $investor = M_User::create([
            'name' => 'Budi Investor',
            'email' => 'investor@binder.test',
            'password' => Hash::make('password'),
            'role' => 'investor',
        ]);

        $umkm1Owner = M_User::create([
            'name' => 'Siti Pemilik UMKM',
            'email' => 'umkm@binder.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        $umkm2Owner = M_User::create([
            'name' => 'Andi Pemilik UMKM',
            'email' => 'umkm2@binder.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        // ===== Contoh Billboard (Makanan) =====
        $makanan = M_ProfilUmkm::create([
            'user_id' => $umkm1Owner->id,
            'umkm_name' => 'Kopi Rasa Nusantara',
            'category' => 'Makanan',
            'location' => 'Yogyakarta',
            'description' => 'Kedai kopi & roastery yang mengolah biji kopi asli dari petani nusantara. Menyediakan kopi bubuk, drip bag, dan minuman ready-to-drink. Sudah bersertifikat halal dan P-IRT, siap diekspansi ke kota besar.',
            'contact_info' => '0812-3456-7890 / kopi@rasanusantara.id',
            'status' => 'active',
        ]);

        $makanan2 = M_ProfilUmkm::create([
            'user_id' => $umkm2Owner->id,
            'umkm_name' => 'Sambal Bu Rina',
            'category' => 'Makanan',
            'location' => 'Bandung',
            'description' => 'Produsen sambal rumahan dengan 5 varian rasa pedas. Diproduksi setiap hari dengan bahan segar dari petani lokal. Saat ini sudah memasok lebih dari 40 toko kelontong dan marketplace.',
            'contact_info' => '0857-1122-3344 / sambal@burina.co.id',
            'status' => 'active',
        ]);

        // ===== Contoh Billboard (Jasa) =====
        $jasa = M_ProfilUmkm::create([
            'user_id' => $umkm1Owner->id,
            'umkm_name' => 'Dekorasi Digital Studio',
            'category' => 'Jasa',
            'location' => 'Surabaya',
            'description' => 'Jasa desain grafis dan dekorasi event digital: booth virtual, banner, feed sosmed, hingga video promosi untuk UMKM lain. Tim berisi 10 desainer muda dengan harga bersahabat.',
            'contact_info' => '0899-8877-6655 / hello@dekorasidigital.id',
            'status' => 'active',
        ]);

        $jasa2 = M_ProfilUmkm::create([
            'user_id' => $umkm2Owner->id,
            'umkm_name' => 'Laundry Kilat 24 Jam',
            'category' => 'Jasa',
            'location' => 'Jakarta Timur',
            'description' => 'Layanan laundry express dengan sistem antar-jemput. Menggunakan mesin otomatis dan aplikasi pemesanan sederhana. Sudah melayani 5 perumahan dengan rating 4.8/5.',
            'contact_info' => '0813-5566-7788 / cs@laundrykilat.id',
            'status' => 'active',
        ]);

        // ===== Contoh Billboard (Fashion) =====
        M_ProfilUmkm::create([
            'user_id' => $umkm2Owner->id,
            'umkm_name' => 'Batik Anak Muda',
            'category' => 'Fashion',
            'location' => 'Solo',
            'description' => 'Brand batik modern untuk generasi muda. Motif klasik dipadukan potongan kasual. Berkolaborasi dengan 12 pengrajin batik tulis lokal.',
            'contact_info' => '0821-9999-1111 / hai@batikanakmuda.id',
            'status' => 'active',
        ]);

        // ===== Contoh Ketertarikan Investor =====
        M_KetertarikanInvestor::create([
            'investor_id' => $investor->id,
            'umkm_id' => $makanan->id,
            'message' => 'Saya tertarik dengan model bisnis roastery Anda. Mari diskusi soal pendanaan ekspansi.',
            'status' => 'pending',
        ]);

        M_KetertarikanInvestor::create([
            'investor_id' => $investor->id,
            'umkm_id' => $jasa->id,
            'message' => 'Studio desain Anda punya potensi besar untuk B2B. Saya ingin berdiskusi lebih lanjut.',
            'status' => 'on_progress',
        ]);
    }
}
