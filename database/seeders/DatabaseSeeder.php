<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Kontak;
use App\Models\Pendaftaran;
use App\Models\Prestasi;
use App\Models\ProfilSekolah;
use App\Models\SiswaAlumni;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        if (ProfilSekolah::count() === 0) {
            ProfilSekolah::create([
                'nama' => 'SMKN 1 Magetan',
                'sejarah' => 'SMKN 1 Magetan berdiri untuk mencetak lulusan siap kerja dan berdaya saing.',
                'visi' => 'Menjadi sekolah vokasi unggul dan berkarakter.',
                'misi' => 'Menyelenggarakan pendidikan berbasis industri dan membangun budaya prestasi.',
                'akreditasi' => 'A',
            ]);
        }

        if (Kontak::count() === 0) {
            Kontak::create([
                'alamat' => 'Jl. Raya Magetan No. 1',
                'telepon' => '0351-123456',
                'email' => 'info@smkn1magetan.sch.id',
                'instagram' => '@smkn1magetan',
                'facebook' => 'SMKN 1 Magetan',
                'whatsapp' => '0812-0000-0000',
            ]);
        }

        if (Pendaftaran::count() === 0) {
            Pendaftaran::create([
                'judul' => 'PPDB SMKN 1 Magetan',
                'deskripsi' => 'Penerimaan peserta didik baru tahun ajaran ini.',
                'syarat' => "Fotokopi rapor\nFotokopi KK\nPas foto 3x4",
                'alur' => "Isi form\nVerifikasi data\nPengumuman",
                'link_form' => 'https://forms.gle/ppdb-smkn1magetan',
                'status' => 'buka',
            ]);
        }

        if (Banner::count() === 0) {
            Banner::create([
                'judul' => 'Pendaftaran PPDB Dibuka',
                'gambar' => null,
                'link' => '/ppdb',
                'urutan' => 1,
                'aktif' => true,
            ]);
        }

        if (Berita::count() === 0) {
            $judul = 'SMKN 1 Magetan Raih Prestasi Nasional';
            Berita::create([
                'judul' => $judul,
                'slug' => Str::slug($judul),
                'ringkas' => 'Tim siswa meraih juara tingkat nasional dalam kompetisi teknologi.',
                'konten' => 'Selamat kepada tim siswa SMKN 1 Magetan atas prestasi nasionalnya.',
                'status' => 'publish',
                'published_at' => now(),
            ]);
        }

        if (Galeri::count() === 0) {
            Galeri::create([
                'judul' => 'Kegiatan Workshop Industri',
                'keterangan' => 'Siswa mengikuti pelatihan bersama mitra industri.',
                'urutan' => 1,
                'status' => 'publish',
            ]);
        }

        if (Guru::count() === 0) {
            Guru::create([
                'nama' => 'Budi Santoso',
                'mapel' => 'Produktif RPL',
                'bio' => 'Berpengalaman dalam pengembangan web dan aplikasi.',
                'status' => 'aktif',
            ]);
        }

        if (Prestasi::count() === 0) {
            Prestasi::create([
                'judul' => 'Juara 1 LKS',
                'siswa_alumni' => 'Andi Pratama',
                'tahun' => '2025',
                'tingkat' => 'Provinsi',
                'keterangan' => 'Bidang Web Technologies.',
                'status' => 'aktif',
            ]);
        }

        if (SiswaAlumni::count() === 0) {
            SiswaAlumni::create([
                'nama' => 'Siti Rahma',
                'angkatan' => '2024',
                'kelas_jurusan' => 'XII RPL',
                'status' => 'alumni',
                'keterangan' => 'Bekerja di perusahaan teknologi.',
            ]);
        }
    }
}
