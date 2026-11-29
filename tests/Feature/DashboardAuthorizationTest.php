<?php

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use App\Models\Visit;
use App\Models\VisitCategory;
use App\Models\Visitor;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);
    Permission::firstOrCreate(['name' => 'manage users', 'guard_name' => 'web']);
    Role::findByName('administrator')->givePermissionTo(Permission::all());
});

it('halaman login memiliki tombol kembali', function () {
    get('/internal/login')
        ->assertOk()
        ->assertSee('data-back-button', false)
        ->assertSee('href="'.route('welcome').'"', false);
});

it('admin dapat mengakses dashboard dan melihat statistik', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    Visit::factory()->count(3)->create(['status' => 'checked_in']);
    Visit::factory()->count(2)->create(['status' => 'checked_out']);

    actingAs($admin)
        ->get('/internal/dashboard')
        ->assertOk()
        ->assertSee('Dashboard');
});

it('receptionist dapat mengakses dashboard', function () {
    $user = User::factory()->create();
    $user->assignRole('receptionist');

    actingAs($user)
        ->get('/internal/dashboard')
        ->assertOk();
});

it('user tanpa role tidak dapat mengakses manajemen pengguna', function () {
    $user = User::factory()->create();
    $user->assignRole('receptionist');

    actingAs($user)
        ->get('/internal/users')
        ->assertForbidden();
});

it('admin dapat mengakses manajemen pengguna', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    actingAs($admin)
        ->get('/internal/users')
        ->assertOk();
});

it('dashboard menampilkan live visitors', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $visitor = Visitor::factory()->create();
    $staff = Staff::factory()->create();
    $category = VisitCategory::factory()->create();
    Visit::factory()->create([
        'visitor_id' => $visitor->id,
        'staff_id' => $staff->id,
        'visit_category_id' => $category->id,
        'status' => 'checked_in',
    ]);

    actingAs($admin)
        ->get('/internal/dashboard')
        ->assertOk()
        ->assertSee($visitor->name);
});

it('admin dapat mengakses semua halaman internal tanpa error', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    $staff = Staff::factory()->create();
    $category = VisitCategory::factory()->create();
    $visit = Visit::factory()->create([
        'staff_id' => $staff->id,
        'visit_category_id' => $category->id,
    ]);

    Notification::factory()->create(['visit_id' => $visit->id]);
    ActivityLog::factory()->create([
        'user_id' => $admin->id,
        'subject_id' => $visit->id,
    ]);

    actingAs($admin);

    foreach ([
        '/internal/dashboard',
        '/internal/kunjungan',
        '/internal/kunjungan/create',
        '/internal/kunjungan/'.$visit->id,
        '/internal/kunjungan/'.$visit->id.'/edit',
        '/internal/laporan',
        '/internal/staff',
        '/internal/staff/create',
        '/internal/staff/'.$staff->id.'/edit',
        '/internal/kategori',
        '/internal/kategori/create',
        '/internal/kategori/'.$category->id.'/edit',
        '/internal/users',
        '/internal/users/create',
        '/internal/users/'.$admin->id.'/edit',
        '/internal/notifikasi',
        '/internal/activity-logs',
        '/internal/pengaturan',
    ] as $route) {
        $this->get($route)
            ->assertOk()
            ->assertSee('data-back-button', false)
            ->assertSee('lg:pl-64', false)
            ->assertDontSee('QR Scanner');
    }
});

it('admin dapat registrasi tamu manual tanpa tanda tangan', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');
    $staff = Staff::factory()->create();
    $category = VisitCategory::factory()->create();

    $response = actingAs($admin)->post('/internal/kunjungan', [
        'name' => 'Tamu Manual',
        'organization' => 'SMK Contoh',
        'phone' => '081234567899',
        'staff_id' => $staff->id,
        'visit_category_id' => $category->id,
        'purpose' => 'Keperluan administrasi',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('visitors', ['name' => 'Tamu Manual']);
    $this->assertDatabaseHas('visits', ['status' => 'checked_in']);
    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $admin->id,
        'action' => 'create',
        'subject_type' => 'visit',
    ]);
});

it('admin dapat menyimpan kategori, staf, dan pengaturan', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');

    actingAs($admin)
        ->post('/internal/kategori', [
            'name' => 'Kategori Baru',
            'description' => 'Kategori untuk pengujian',
            'is_active' => 1,
        ])
        ->assertRedirect();

    actingAs($admin)
        ->post('/internal/staff', [
            'name' => 'Staf Baru',
            'position' => 'Guru',
            'nip' => '198001010001',
            'email' => 'staf.baru@sekolah.sch.id',
            'is_active' => 1,
        ])
        ->assertRedirect();

    actingAs($admin)
        ->put('/internal/pengaturan', [
            'school_name' => 'SMA Contoh',
            'school_address' => 'Jalan Contoh',
            'school_phone' => '02112345678',
            'school_email' => 'info@sekolah.sch.id',
            'whatsapp_enabled' => 1,
            'notification_simulation' => 1,
        ])
        ->assertSessionHas('success');

    $this->assertDatabaseHas('visit_categories', ['name' => 'Kategori Baru']);
    $this->assertDatabaseHas('staffs', ['name' => 'Staf Baru']);
    $this->assertDatabaseHas('activity_logs', [
        'subject_type' => 'visit_category',
        'subject_id' => VisitCategory::where('name', 'Kategori Baru')->value('id'),
    ]);
    $this->assertDatabaseHas('activity_logs', [
        'subject_type' => 'staff',
        'subject_id' => Staff::where('name', 'Staf Baru')->value('id'),
    ]);
    $this->assertDatabaseHas('activity_logs', [
        'subject_type' => 'setting',
        'subject_id' => 0,
    ]);
});

it('check-in dan check-out manual bekerja', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');
    $visit = Visit::factory()->create(['status' => 'checked_in', 'check_in_at' => now()]);

    actingAs($admin)
        ->post('/internal/kunjungan/'.$visit->id.'/check-out')
        ->assertSessionHas('success');

    $visit->refresh();
    expect($visit->status)->toBe('checked_out');

    actingAs($admin)
        ->post('/internal/kunjungan/'.$visit->id.'/check-in')
        ->assertSessionHas('success');

    $visit->refresh();
    expect($visit->status)->toBe('checked_in');
    expect($visit->check_out_at)->toBeNull();
});

it('ekspor laporan csv dan pdf dapat diunduh', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');
    Visit::factory()->create(['status' => 'checked_in', 'check_in_at' => now()]);

    actingAs($admin)
        ->get('/internal/laporan/export/csv?status=checked_in')
        ->assertOk();

    actingAs($admin)
        ->get('/internal/laporan/export/pdf?status=checked_in')
        ->assertOk();
});

it('hapus kunjungan tidak menghapus kunjungan lain dari tamu yang sama', function () {
    $admin = User::factory()->create();
    $admin->assignRole('administrator');
    $visitor = Visitor::factory()->create();
    $firstVisit = Visit::factory()->create(['visitor_id' => $visitor->id]);
    Visit::factory()->create(['visitor_id' => $visitor->id]);

    actingAs($admin)
        ->delete('/internal/kunjungan/'.$firstVisit->id)
        ->assertRedirect();

    expect(Visit::where('visitor_id', $visitor->id)->whereNull('deleted_at')->count())->toBe(1);
    expect(Visitor::find($visitor->id))->not->toBeNull();
});
