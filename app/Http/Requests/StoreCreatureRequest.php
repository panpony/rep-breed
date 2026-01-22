<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCreatureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'scientific_name' => ['nullable', 'string', 'max:150'],
            'japanese_name' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'arrival_date' => ['nullable', 'date', 'before_or_equal:today'],
            'weight_g' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
        ];
    }
}
