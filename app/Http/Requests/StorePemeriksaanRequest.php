<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePemeriksaanRequest extends FormRequest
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
            'waktu_pemeriksaan' => ['required', 'date'],
            'tinggi_badan' => ['nullable', 'numeric'],
            'berat_badan' => ['nullable', 'numeric'],
            'systole' => ['nullable', 'integer'],
            'diastole' => ['nullable', 'integer'],
            'heart_rate' => ['nullable', 'integer'],
            'respiration_rate' => ['nullable', 'integer'],
            'suhu_tubuh' => ['nullable', 'numeric'],
            'hasil_pemeriksaan' => ['nullable', 'string'],
            'berkas_pemeriksaan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],

            // Validasi untuk resep obat
            'resep_obat' => ['required', 'array', 'min:1'],
            'resep_obat.*.medicine_id' => ['required', 'string'],
            'resep_obat.*.nama_obat' => ['required', 'string'],
            'resep_obat.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }
}
