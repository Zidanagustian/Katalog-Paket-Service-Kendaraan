<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServicePackageRequest extends FormRequest
{
    /**
     * Dibuat sendiri; akses sudah dijaga middleware auth:sanctum.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi tambah paket.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'vehicle_type' => ['required', 'in:motor,mobil,truk,bus'],
            'price' => ['required', 'integer', 'min:0'],
        ];
    }
}
