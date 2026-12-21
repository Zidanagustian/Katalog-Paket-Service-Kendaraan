<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServicePackageRequest extends FormRequest
{
    /**
     * Akses sudah dijaga middleware auth:sanctum.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi update paket.
     *
     * PUT  -> semua field wajib (required).
     * PATCH -> semua field opsional (sometimes), tapi tetap divalidasi jika dikirim.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $rule = $this->isMethod('put') ? 'required' : 'sometimes';

        return [
            'name' => [$rule, 'string', 'max:100'],
            'vehicle_type' => [$rule, 'in:motor,mobil,truk,bus'],
            'price' => [$rule, 'integer', 'min:0'],
        ];
    }
}
