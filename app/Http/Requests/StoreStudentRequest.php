<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'student_number' => ['required', 'string', 'max:50', 'unique:students,student_number'],
            'name' => ['required', 'string', 'max:100'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'active' => ['sometimes', 'boolean'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    /**
     * Data tervalidasi tanpa file foto (ditangani terpisah di controller).
     */
    public function validatedExceptPhoto(): array
    {
        $data = collect($this->validated())->except('photo')->toArray();
        $data['active'] = $this->boolean('active');

        return $data;
    }
}
