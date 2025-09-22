<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePemeriksaanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role === 'dokter';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Validasi untuk resep obat
            'resep_obat' => ['required', 'array', 'min:1'],
            'resep_obat.*.medicine_id' => ['required', 'string'],
            'resep_obat.*.nama_obat' => ['required', 'string'],
            'resep_obat.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'resep_obat.required' => 'Resep obat tidak boleh kosong.',
            'resep_obat.array' => 'Format resep obat tidak valid.',
            'resep_obat.min' => 'Setidaknya harus ada satu obat dalam resep.',
            'resep_obat.*.medicine_id.required' => 'ID obat tidak boleh kosong.',
            'resep_obat.*.nama_obat.required' => 'Nama obat tidak boleh kosong.',
            'resep_obat.*.jumlah.required' => 'Jumlah obat tidak boleh kosong.',
            'resep_obat.*.jumlah.integer' => 'Jumlah obat harus berupa angka.',
            'resep_obat.*.jumlah.min' => 'Jumlah obat minimal harus satu.',
        ];
    }
}
