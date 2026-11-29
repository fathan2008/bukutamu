<?php

namespace App\Exports;

use App\Models\Visit;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VisitsExport implements FromCollection, WithHeadings
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Enumerable
    {
        $query = Visit::with(['visitor', 'staff', 'category']);

        if (! empty($this->filters['date_from'])) {
            $query->whereDate('check_in_at', '>=', $this->filters['date_from']);
        }
        if (! empty($this->filters['date_to'])) {
            $query->whereDate('check_in_at', '<=', $this->filters['date_to']);
        }
        if (! empty($this->filters['visitor_name'])) {
            $query->whereHas('visitor', fn ($q) => $q->where('name', 'like', "%{$this->filters['visitor_name']}%"));
        }
        if (! empty($this->filters['staff_id'])) {
            $query->where('staff_id', $this->filters['staff_id']);
        }
        if (! empty($this->filters['organization'])) {
            $query->whereHas('visitor', fn ($q) => $q->where('organization', 'like', "%{$this->filters['organization']}%"));
        }
        if (! empty($this->filters['visit_category_id'])) {
            $query->where('visit_category_id', $this->filters['visit_category_id']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('check_in_at')->get()->map(fn ($v) => [
            $v->visit_number,
            $v->visitor->name,
            $v->visitor->organization ?? '-',
            $v->visitor->phone,
            $v->staff->name,
            $v->category->name,
            $v->check_in_at?->format('d/m/Y H:i:s'),
            $v->check_out_at?->format('d/m/Y H:i:s') ?? '-',
            $v->duration_minutes ?? '-',
            ucfirst($v->status),
        ]);
    }

    public function headings(): array
    {
        return [
            'Nomor Kunjungan',
            'Nama Tamu',
            'Lembaga',
            'Telepon',
            'Yang Diunjungi',
            'Kategori',
            'Check-In',
            'Check-Out',
            'Durasi (menit)',
            'Status',
        ];
    }
}
