<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScanRequest extends FormRequest
{
    /**
     * Terminal adalah kiosk di LAN sekolah, bukan form pengguna.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:100'],
            'device_id' => ['nullable', 'integer', 'exists:devices,id'],
        ];
    }
}
