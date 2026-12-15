<?php

namespace Database\Seeders;

use App\Models\AplikasiMobile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AplikasiMobileSeeder extends Seeder
{
    public function run(): void
    {
        $apps = [
            [
                'gambar' => 'aplikasi/notenest.png',
                'nama_aplikasi' => 'NoteNest',
                'developer' => 'Studio Nusa',
                'versi' => '1.2.0',
                'deskripsi' => 'Aplikasi catatan harian ringan dengan dukungan folder, pencarian cepat, dan penyimpanan lokal tanpa iklan untuk menunjang produktivitas pelajar dan pekerja.',
            ],
            [
                'gambar' => 'aplikasi/studyflow.png',
                'nama_aplikasi' => 'StudyFlow',
                'developer' => 'EduLab',
                'versi' => '2.0.1',
                'deskripsi' => 'Pengatur jadwal kuliah, daftar tugas mingguan, serta pengingat tenggat waktu yang dirancang sederhana bagi mahasiswa S1 dan S2.',
            ],
            [
                'gambar' => 'aplikasi/budgetmate.png',
                'nama_aplikasi' => 'BudgetMate',
                'developer' => 'FinLab',
                'versi' => '1.5.0',
                'deskripsi' => 'Alat pencatatan pemasukan dan pengeluaran bulanan dengan ringkasan kategori belanja agar pengelolaan keuangan pribadi lebih terkendali.',
            ],
            [
                'gambar' => 'aplikasi/fittrack.png',
                'nama_aplikasi' => 'FitTrack',
                'developer' => 'Motion Studio',
                'versi' => '3.1.0',
                'deskripsi' => 'Pemantau aktivitas kebugaran harian yang mencatat langkah kaki, durasi olahraga, dan target kebugaran mingguan secara ringkas.',
            ],
            [
                'gambar' => 'aplikasi/trippocket.png',
                'nama_aplikasi' => 'TripPocket',
                'developer' => 'RouteLab',
                'versi' => '1.0.0',
                'deskripsi' => 'Penyusun itinerary perjalanan praktis untuk menyimpan daftar destinasi, jadwal transportasi, dan catatan penginapan dalam satu tempat.',
            ],
            [
                'gambar' => 'aplikasi/taskpilot.png',
                'nama_aplikasi' => 'TaskPilot',
                'developer' => 'PixelWorks',
                'versi' => '2.3-beta',
                'deskripsi' => 'Manajer tugas kolaboratif berukuran ringkas dengan papan status sederhana untuk membantu tim kecil menyelesaikan target harian.',
            ],
        ];

        $disk = Storage::disk('public');
        foreach ($apps as $app) {
            $record = AplikasiMobile::firstOrNew(
                [
                    'nama_aplikasi' => $app['nama_aplikasi'],
                    'developer' => $app['developer'],
                ],
                $app
            );

            $path = $app['gambar'];
            if ($record->gambar === $path && $disk->missing($path)) {
                $icon = file_get_contents(__DIR__.'/images/'.basename($path));
                if ($icon === false || ! $disk->put($path, $icon)) {
                    throw new RuntimeException("Gagal menyalin ikon demo $path.");
                }
            }
            if (! $record->exists) {
                $record->save();
            }
        }
    }
}
