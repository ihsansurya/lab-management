<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Item;
use App\Models\LabSchedule;
use App\Models\Loan;
use App\Models\ActivityLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@lab.test'],
            [
                'name' => 'Admin Simulasi',
                'nim_nip' => 'ADM-001',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );

        $lab1 = User::updateOrCreate(
            ['email' => 'laboran1@lab.test'],
            [
                'name' => 'Laboran Simulasi 1',
                'nim_nip' => 'LAB-001',
                'password' => Hash::make('Laboran123!'),
                'role' => 'laboran',
            ]
        );

        User::updateOrCreate(
            ['email' => 'laboran2@lab.test'],
            [
                'name' => 'Laboran Simulasi 2',
                'nim_nip' => 'LAB-002',
                'password' => Hash::make('Laboran123!'),
                'role' => 'laboran',
            ]
        );

        $m1 = User::updateOrCreate(
            ['email' => 'mahasiswa1@lab.test'],
            [
                'name' => 'Mahasiswa Simulasi 1',
                'nim_nip' => 'MHS-001',
                'password' => Hash::make('Pengguna123!'),
                'role' => 'pengguna',
            ]
        );

        $m2 = User::updateOrCreate(
            ['email' => 'mahasiswa2@lab.test'],
            [
                'name' => 'Mahasiswa Simulasi 2',
                'nim_nip' => 'MHS-002',
                'password' => Hash::make('Pengguna123!'),
                'role' => 'pengguna',
            ]
        );

        $dosen = User::updateOrCreate(
            ['email' => 'dosen@lab.test'],
            [
                'name' => 'Dosen Simulasi',
                'nim_nip' => 'DSN-001',
                'password' => Hash::make('Pengguna123!'),
                'role' => 'pengguna',
            ]
        );

        $items = [
            ['LAB-RTR-01', 'Router Mikrotik', 'Jaringan', 5, 3, 'baik'],
            ['LAB-SW-01', 'Managed Switch', 'Jaringan', 8, 7, 'baik'],
            ['LAB-PC-01', 'PC Laboratorium', 'Komputer', 20, 18, 'baik'],
            ['LAB-CAM-01', 'Kamera DSLR', 'Multimedia', 4, 4, 'baik'],
            ['LAB-MIC-01', 'Microphone Condenser', 'Multimedia', 6, 6, 'baik'],
            ['LAB-OSC-01', 'Oscilloscope', 'IoT', 2, 0, 'maintenance'],
            ['LAB-PROJ-01', 'Proyektor', 'Multimedia', 3, 0, 'rusak_berat'],
            ['LAB-ARD-01', 'Arduino Uno Kit', 'IoT', 10, 10, 'baik'],
            ['LAB-AP-01', 'Wireless Access Point', 'Jaringan', 6, 5, 'rusak_ringan'],
            ['LAB-SSD-01', 'External SSD', 'Komputer', 5, 5, 'baik'],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(
                ['code' => $item[0]],
                [
                    'name' => $item[1],
                    'category' => $item[2],
                    'total_stock' => $item[3],
                    'available_stock' => $item[4],
                    'condition' => $item[5],
                    'description' => 'Data simulasi perangkat laboratorium',
                ]
            );
        }

        $schedules = [
            ['Lab Jaringan', 'Praktikum Routing Dasar', 'Dosen Simulasi', 'terjadwal'],
            ['Lab Komputer', 'Praktikum Sistem Operasi', 'Dosen Simulasi', 'terjadwal'],
            ['Lab Multimedia', 'Produksi Video Dasar', 'Dosen Simulasi', 'berlangsung'],
            ['Lab IoT', 'Praktikum Mikrokontroler', 'Dosen Simulasi', 'selesai'],
            ['Lab Jaringan', 'Uji Kompetensi Jaringan', 'Laboran Simulasi 1', 'dibatalkan'],
        ];

        foreach ($schedules as $i => $s) {
            LabSchedule::updateOrCreate(
                ['activity_name' => $s[1]],
                [
                    'lab_name' => $s[0],
                    'date' => now()->addDays($i + 1)->toDateString(),
                    'start_time' => '08:00:00',
                    'end_time' => '10:00:00',
                    'pic_name' => $s[2],
                    'status' => $s[3],
                ]
            );
        }

        $loans = [
            [$m1, 'LAB-RTR-01', 2, 'approved'],
            [$m2, 'LAB-SW-01', 1, 'approved'],
            [$dosen, 'LAB-PC-01', 2, 'pending'],
            [$m1, 'LAB-CAM-01', 1, 'returned'],
            [$m2, 'LAB-ARD-01', 1, 'rejected'],
        ];

        foreach ($loans as $i => $loan) {
            $item = Item::where('code', $loan[1])->first();

            Loan::updateOrCreate(
                [
                    'user_id' => $loan[0]->id,
                    'item_id' => $item->id,
                    'purpose' => 'Simulasi transaksi ' . ($i + 1),
                ],
                [
                    'quantity' => $loan[2],
                    'borrow_date' => now()->subDays(2)->toDateString(),
                    'return_date' => $loan[3] === 'returned'
                        ? now()->toDateString()
                        : now()->addDays(3)->toDateString(),
                    'status' => $loan[3],
                    'approved_by' => $loan[3] === 'pending'
                        ? null
                        : $lab1->id,
                    'notes' => 'Data simulasi',
                ]
            );
        }

        $logs = [
            [$admin, 'LOGIN_SUCCESS', 'Admin berhasil login'],
            [$lab1, 'CREATE_ITEM', 'Menambahkan perangkat simulasi'],
            [$m1, 'CREATE_LOAN', 'Mengajukan peminjaman'],
            [$lab1, 'APPROVE_LOAN', 'Menyetujui peminjaman'],
            [$m2, 'LOGIN_FAILED', 'Simulasi login gagal'],
        ];

        foreach ($logs as $log) {
    ActivityLog::create([
        'user_id' => $log[0]->id,
        'role' => $log[0]->role,
        'action' => $log[1],
        'ip_address' => '127.0.0.1',
        'description' => $log[2],
    ]);
}

ActivityLog::updateOrCreate(
    [
        'role' => 'guest',
        'action' => 'LOGIN_FAILED',
        'description' => 'Simulasi login gagal dari akun yang tidak dikenal.',
    ],
    [
        'user_id' => null,
        'ip_address' => '127.0.0.1',
    ]
);
    }
}