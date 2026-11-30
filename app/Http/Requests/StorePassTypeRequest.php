<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePassTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'user_type' => 'required|string|in:student,faculty,both',
            'duration_days' => 'required|integer|min:1|max:365',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'price' => 'nullable|numeric|min:0|max:99999.99',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'user_type.required' => 'Please select the applicable user category (Student, Faculty, or Both).',
            'user_type.in' => 'User category must be Student, Faculty, or Both.',
            'duration_days.min' => 'Pass duration must be at least 1 day.',
            'duration_days.max' => 'Pass duration cannot exceed 365 days.',
            'discount_percentage.min' => 'Discount percentage cannot be negative.',
            'discount_percentage.max' => 'Discount percentage cannot exceed 100%.',
        ];
    }
}
