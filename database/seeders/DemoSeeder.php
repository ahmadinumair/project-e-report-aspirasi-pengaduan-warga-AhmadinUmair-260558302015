<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Data demo hanya boleh dibuat di lingkungan lokal atau testing.');
        }

        $this->demoAccount(
            'Administrator Demo',
            'admin.demo@ereport.test',
            'AdminDemo123!',
            'admin'
        );

        $citizen = $this->demoAccount(
            'Warga Demo',
            'warga.demo@ereport.test',
            'WargaDemo123!',
            'warga'
        );

        $reports = [
            [
                'judul' => 'Lampu jalan di Jalan Melati mati',
                'detail' => 'Lampu jalan sudah mati selama beberapa hari dan kondisi jalan menjadi gelap pada malam hari.',
                'tanggal' => now()->subDays(3)->toDateString(),
                'status' => 'pending',
            ],
            [
                'judul' => 'Sampah menumpuk di dekat taman',
                'detail' => 'Sampah belum diangkut dan mulai menimbulkan bau di area taman.',
                'tanggal' => now()->subDays(2)->toDateString(),
                'status' => 'proses',
            ],
            [
                'judul' => 'Jalan berlubang di depan balai warga',
                'detail' => 'Lubang di jalan sudah diperbaiki dan akses jalan kembali aman dilalui.',
                'tanggal' => now()->subDay()->toDateString(),
                'status' => 'selesai',
            ],
        ];

        foreach ($reports as $reportData) {
            $report = $citizen->laporans()->firstOrCreate(
                ['judul' => $reportData['judul']],
                ['detail' => $reportData['detail'], 'tanggal' => $reportData['tanggal']]
            );

            if ($report->wasRecentlyCreated) {
                $report->status = $reportData['status'];
                $report->save();
            }
        }
    }

    private function demoAccount(string $name, string $email, string $password, string $role): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'no_whatsapp' => '081234567890',
                'alamat' => 'Jalan Contoh, Kabupaten Demo',
            ]
        );

        if ($user->wasRecentlyCreated) {
            $user->role = $role;
            $user->save();
        } elseif ($user->role !== $role) {
            throw new RuntimeException("Role akun {$email} tidak sesuai dengan akun demo.");
        }

        return $user;
    }
}
