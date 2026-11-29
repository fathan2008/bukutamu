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
    $this->visitor = Visitor::factory()->create();
    $this->visit = Visit::factory()->create([
        'visitor_id' => $this->visitor->id,
        'staff_id' => $this->staff->id,
        'visit_category_id' => $this->category->id,
        'status' => 'checked_in',
        'check_in_at' => now(),
    ]);
});

it('halaman checkout tidak menampilkan scan QR', function () {
    get('/checkout')
        ->assertOk()
        ->assertDontSee('Scan QR Code');
});

it('check-out berhasil dengan nomor kunjungan', function () {
    post('/checkout', [
        'visit_number' => $this->visit->visit_number,
    ])->assertRedirect()->assertSessionHas('success');

    $this->visit->refresh();
    expect($this->visit->status)->toBe('checked_out');
    expect($this->visit->check_out_at)->not->toBeNull();
    expect($this->visit->duration_minutes)->toBeGreaterThanOrEqual(0);
});

it('mencegah duplicate check-out', function () {
    $this->visit->update(['status' => 'checked_out', 'check_out_at' => now(), 'duration_minutes' => 10]);

    post('/checkout', [
        'visit_number' => $this->visit->visit_number,
    ])->assertRedirect()->assertSessionHasErrors();
});

it('menolak nomor kunjungan yang tidak ditemukan', function () {
    post('/checkout', [
        'visit_number' => 'VIS-9999999-0000',
    ])->assertRedirect()->assertSessionHasErrors();
});
