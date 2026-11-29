<?php

use App\Models\Staff;
use App\Models\Visit;
use App\Models\VisitCategory;
use App\Models\Visitor;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->category = VisitCategory::factory()->create(['is_active' => true]);
    $this->staff = Staff::factory()->create(['is_active' => true]);
});

it('halaman publik memiliki tombol kembali', function () {
    foreach (['/', '/registrasi', '/checkout'] as $route) {
        get($route)
            ->assertOk()
            ->assertSee('data-back-button', false);
    }
});

it('halaman welcome menampilkan identitas sekolah', function () {
    get('/')
        ->assertOk()
        ->assertSee('Sekolah')
        ->assertSee('SMK TI Dwiguna Jalan Raya Citayam 16444 Bojong Pondok Terong West Java')
        ->assertSee('085693421227');
});

it('menerima pendaftaran visitor publik dan membuat kunjungan', function () {
    $response = post('/registrasi', [
        'name' => 'Budi Santoso',
        'organization' => 'PT Contoh',
        'phone' => '081234567890',
        'visit_category_id' => $this->category->id,
        'staff_id' => $this->staff->id,
        'purpose' => 'Rapat orang tua',
        'signature' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGWWj00WwAAAABJRU5ErkJggg==',
        'privacy_consent' => 'on',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('visits', [
        'status' => 'checked_in',
    ]);
    $this->assertDatabaseHas('visitors', [
        'name' => 'Budi Santoso',
        'phone' => '081234567890',
    ]);
    $this->assertDatabaseHas('notifications', [
        'channel' => 'email',
    ]);
});

it('menolak pendaftaran jika field wajib kosong', function () {
    post('/registrasi', [])
        ->assertSessionHasErrors(['name', 'phone', 'visit_category_id', 'staff_id', 'purpose', 'signature', 'privacy_consent']);
});

it('menolak nomor telepon yang tidak valid', function () {
    post('/registrasi', [
        'name' => 'Budi',
        'phone' => 'abc',
        'visit_category_id' => $this->category->id,
        'staff_id' => $this->staff->id,
        'purpose' => 'Test',
        'signature' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGWWj00WwAAAABJRU5ErkJggg==',
        'privacy_consent' => 'on',
    ])->assertSessionHasErrors('phone');
});

it('membuat kunjungan dengan visit number dan qr token unik', function () {
    post('/registrasi', [
        'name' => 'Uniq Test',
        'phone' => '081234567891',
        'visit_category_id' => $this->category->id,
        'staff_id' => $this->staff->id,
        'purpose' => 'Test unik',
        'signature' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGWWj00WwAAAABJRU5ErkJggg==',
        'privacy_consent' => 'on',
    ]);

    $visit = Visit::where('visitor_id', Visitor::where('phone', '081234567891')->first()->id)->first();
    expect($visit->visit_number)->not->toBeNull();
    expect($visit->qr_token)->not->toBeNull();
    expect(strlen($visit->qr_token))->toBeGreaterThan(20);
});
