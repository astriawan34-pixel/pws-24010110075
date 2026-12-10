<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'city_id' => [...$required, 'integer', Rule::exists('cities', 'id')->whereNull('deleted_at')],
            'code' => [...$required, 'string', 'max:10', Rule::unique('districts', 'code')->ignore($this->route('district'))],
            'name' => [...$required, 'string', 'max:100'],
        ];
    }
}