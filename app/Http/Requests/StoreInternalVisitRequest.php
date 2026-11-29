<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInternalVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+62|0)[0-9\s\-]{7,15}$/'],
            'visit_category_id' => ['required', 'exists:visit_categories,id'],
            'staff_id' => ['required', 'exists:staffs,id'],
            'purpose' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'visit_category_id.required' => 'Kategori kunjungan wajib dipilih.',
            'visit_category_id.exists' => 'Kategori kunjungan tidak valid.',
            'staff_id.required' => 'Yang diunjungi wajib dipilih.',
            'staff_id.exists' => 'Yang diunjungi tidak valid.',
            'purpose.required' => 'Tujuan kunjungan wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'organization' => 'lembaga/instansi',
            'phone' => 'nomor telepon',
            'visit_category_id' => 'kategori kunjungan',
            'staff_id' => 'yang diunjungi',
            'purpose' => 'tujuan kunjungan',
        ];
    }
}
