<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Izinkan semua request untuk tahap ini (belum ada pembatasan hak akses).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah dan edit layanan.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'status' => 'required|in:Development,Production,Archived',
            'description' => 'nullable|string',
            'customer' => 'nullable|string',
            'output' => 'nullable|string',
            'service_hour' => 'nullable|string|max:255',
            'performance_standard' => 'nullable|string',
            'owner_department' => 'nullable|string|max:100',
            'owner_division' => 'nullable|string|max:100',
            'person_in_charge' => 'nullable|string|max:150',
            'interested_parties' => 'nullable|string',
        ];
    }

    /**
     * Pesan error validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama Layanan (Service) wajib diisi.',
            'name.max' => 'Nama Layanan maksimal 150 karakter.',
            'status.required' => 'Status Layanan wajib dipilih.',
            'status.in' => 'Status Layanan harus berupa Development, Production, atau Archived.',
            'service_hour.max' => 'Service Hour maksimal 255 karakter.',
            'owner_department.max' => 'Departemen Pemilik Layanan maksimal 100 karakter.',
            'owner_division.max' => 'Divisi Pemilik Layanan maksimal 100 karakter.',
            'person_in_charge.max' => 'Person In Charge maksimal 150 karakter.',
        ];
    }
}
