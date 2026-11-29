<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\User;
use App\Models\VisitCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        $receptionistRole = Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);

        // Permissions
        $permissions = [
            'view dashboard',
            'manage visitors',
            'manage visits',
            'manage staff',
            'manage visit categories',
            'manage users',
            'manage roles',
            'view reports',
            'export reports',
            'configure notifications',
            'configure school settings',
            'view activity logs',
            'register visitors',
            'check in visitors',
            'check out visitors',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Receptionist permissions (operational only)
        $receptionistRole->givePermissionTo([
            'view dashboard',
            'manage visitors',
            'manage visits',
            'register visitors',
            'check in visitors',
            'check out visitors',
            'view reports',
        ]);

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sekolah.sch.id'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('administrator');

        // Receptionist user
        $receptionist = User::firstOrCreate(
            ['email' => 'receptionist@sekolah.sch.id'],
            [
                'name' => 'Petugas Penerimaan',
                'password' => bcrypt('password'),
            ]
        );
        $receptionist->assignRole('receptionist');

        // Staff data
        Staff::factory()->create([
            'nip' => '197501010001',
            'name' => 'Budi Santoso, S.Pd',
            'position' => 'Kepala Sekolah',
            'department' => 'Kepegawaian',
            'phone' => '081234567890',
            'email' => 'kepala@sekolah.sch.id',
            'is_active' => true,
        ]);

        Staff::factory()->create([
            'nip' => '198002020002',
            'name' => 'Siti Rahayu, S.Pd',
            'position' => 'Guru Mapel Matematika',
            'department' => 'Pengajian',
            'phone' => '081234567891',
            'email' => 'siti@sekolah.sch.id',
            'is_active' => true,
        ]);

        Staff::factory()->create([
            'nip' => '198503030003',
            'name' => 'Ahmad Hidayat',
            'position' => 'Tata Usaha',
            'department' => 'Administrasi',
            'phone' => '081234567892',
            'email' => 'ahmad@sekolah.sch.id',
            'is_active' => true,
        ]);

        // Visit categories
        $categories = [
            ['Rapat dengan Guru', 'rapat-dengan-guru', 'Rapat orang tua atau peserta didik dengan guru'],
            ['Rapat dengan Kepala Sekolah', 'rapat-dengan-kepala-sekolah', 'Audiensi dengan kepala sekolah'],
            ['Keperluan Administrasi', 'keperluan-administrasi', 'Urusan administrasi sekolah'],
            ['Kerja Sama Sekolah', 'kerja-sama-sekolah', 'Kunjungan kerja sama antar sekolah / institusi'],
            ['Pengiriman Dokumen', 'pengiriman-dokumen', 'Mengantar dokumen resmi'],
            ['Kunjungan Orang Tua', 'kunjungan-orang-tua', 'Orang tua murid mengunjungi sekolah'],
            ['Keperluan Lainnya', 'keperluan-lainnya', 'Keperluan lain yang tidak tercantum di atas'],
        ];

        foreach ($categories as [$name, $slug, $desc]) {
            VisitCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $desc, 'is_active' => true]
            );
        }
    }
}
