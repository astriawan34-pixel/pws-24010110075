<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // PUT: semua wajib. PATCH: hanya field yang dikirim yang divalidasi.
        $required = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'province_id' => [...$required, 'integer', Rule::exists('provinces', 'id')->whereNull('deleted_at')],
            'code' => [...$required, 'string', 'max:10', Rule::unique('cities', 'code')->ignore($this->route('city'))],
            'name' => [...$required, 'string', 'max:100'],
        ];
    }
}