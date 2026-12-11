<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Semua akun contoh memakai password: password
        User::create(['name' => 'Makarov Dreyar (Master Guild)', 'email' => 'makarov@magnolia.test', 'password' => 'password', 'role' => 'admin']);

        $budi = User::create(['name' => 'Natsu Dragneel', 'email' => 'natsu@magnolia.test', 'password' => 'password', 'role' => 'applicant', 'phone' => '081234567890']);
        $siti = User::create(['name' => 'Lucy Heartfilia', 'email' => 'lucy@magnolia.test', 'password' => 'password', 'role' => 'applicant', 'phone' => '081298765432']);

        $companies = [
            ['hr@fairytail.test', 'PT Fairy Tail Guild Nusantara', 'Tangerang Selatan', true, 'Guild software house paling berisik di Magnolia: membangun sistem digital untuk UMKM dan sekolah, kadang sambil merusak kantor sendiri.'],
            ['hr@bluepegasus.test', 'CV Blue Pegasus Studio', 'Jakarta Selatan', true, 'Agensi kreatif yang yakin semua konten harus berkilau: branding, sosial media, dan produksi video.'],
            ['hr@phantomlord.test', 'PT Phantom Lord Syndicate', 'Bandung', false, 'Guild baru yang masih menunggu verifikasi Master sebelum boleh memasang request.'],
        ];

        $made = [];
        foreach ($companies as [$email, $name, $address, $verified, $desc]) {
            $user = User::create(['name' => 'HRD ' . $name, 'email' => $email, 'password' => 'password', 'role' => 'company']);
            $made[] = Company::create([
                'user_id' => $user->id, 'name' => $name, 'address' => $address,
                'is_verified' => $verified, 'description' => $desc,
            ]);
        }
        [$maju, $kreatif, $baru] = $made;

        $v = [];
        $v[] = $maju->vacancies()->create([
            'title' => 'Junior Laravel Developer - Pelacak Quest S-Class', 'location' => 'Tangerang Selatan', 'type' => 'Full-time',
            'salary_min' => 6000000, 'salary_max' => 9000000, 'deadline' => now()->addDays(20),
            'description' => "Membangun dan memelihara pelacak quest berbasis Laravel bersama tim guild.\nBerkolaborasi dengan desainer dan QA.",
            'requirements' => "Menguasai PHP & Laravel dasar\nPaham MySQL dan Git\nMampu bekerja dalam tim",
        ]);
        $v[] = $maju->vacancies()->create([
            'title' => 'UI/UX Designer Magang - Papan Request', 'location' => 'Remote', 'type' => 'Magang',
            'salary_min' => 1500000, 'deadline' => now()->addDays(12),
            'description' => 'Membantu membuat wireframe dan prototipe antarmuka aplikasi.',
            'requirements' => "Mahasiswa semester akhir\nMengenal Figma\nMemiliki portofolio",
        ]);
        $v[] = $kreatif->vacancies()->create([
            'title' => 'Content Creator - Sparkle Promo', 'location' => 'Jakarta Selatan', 'type' => 'Kontrak',
            'salary_min' => 5000000, 'salary_max' => 7000000, 'deadline' => now()->addDays(7),
            'description' => 'Membuat konten video pendek dan caption yang berkilau untuk klien.',
            'requirements' => "Berpengalaman mengedit video\nKreatif dan komunikatif",
        ]);
        $kreatif->vacancies()->create([
            'title' => 'Admin Sosial Media - Arsip Hibiki', 'location' => 'Jakarta Selatan', 'type' => 'Part-time',
            'salary_max' => 3000000, 'deadline' => now()->addDays(30),
            'description' => 'Mengelola jadwal posting dan membalas komentar pelanggan.',
            'requirements' => 'Aktif di media sosial dan teliti.',
        ]);
        $kreatif->vacancies()->create([
            'title' => 'Videografer Freelance - Dokumentasi Grand Magic Games', 'location' => 'Jakarta', 'type' => 'Freelance',
            'deadline' => now()->subDays(3), 'status' => 'closed',
            'description' => 'Pengambilan gambar acara korporat.', 'requirements' => 'Memiliki kamera sendiri.',
        ]);
        $baru->vacancies()->create([
            'title' => 'Backend Engineer - Gudang Lacrima', 'location' => 'Bandung', 'type' => 'Full-time',
            'deadline' => now()->addDays(25),
            'description' => 'Menunggu verifikasi Master.', 'requirements' => 'PHP / Node.js',
        ]);

        // CV contoh (PDF minimal) agar tombol unduh berfungsi pada data seeder.
        $pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 200]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
        Storage::put('cvs/contoh-cv.pdf', $pdf);

        Application::create(['vacancy_id' => $v[0]->id, 'user_id' => $budi->id, 'cv_path' => 'cvs/contoh-cv.pdf', 'status' => 'Wawancara', 'cover_letter' => 'Saya ingin bergabung dengan guild dan belajar Laravel sambil menyelesaikan request.', 'note' => 'Wawancara Senin 10.00 via Google Meet. Bawa portofolio dan semangat Natsu.']);
        Application::create(['vacancy_id' => $v[0]->id, 'user_id' => $siti->id, 'cv_path' => 'cvs/contoh-cv.pdf', 'status' => 'Dikirim']);
        Application::create(['vacancy_id' => $v[2]->id, 'user_id' => $budi->id, 'cv_path' => 'cvs/contoh-cv.pdf', 'status' => 'Ditolak', 'note' => 'Belum sesuai kebutuhan studio saat ini, coba lagi di Grand Magic Games berikutnya.']);
        Application::create(['vacancy_id' => $v[1]->id, 'user_id' => $siti->id, 'cv_path' => 'cvs/contoh-cv.pdf', 'status' => 'Diterima']);
    }
}
