<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePassApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bus_route_id' => 'required|exists:bus_routes,id',
            'pass_type_id' => 'nullable|exists:pass_types,id',
            'duration_days' => 'nullable|integer|min:1|max:365',
            'full_name' => 'required|string|max:150',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'purpose' => 'required|string|max:100',
            'valid_from' => 'required|date|after_or_equal:today',
            'photograph' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'identity_proof' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'id_card' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'document' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'bus_route_id.required' => 'Please select a valid bus route.',
            'valid_from.after_or_equal' => 'The pass validity start date cannot be in the past.',
            'photograph.max' => 'The photograph may not be greater than 2MB.',
            'identity_proof.max' => 'Identity proof document may not be greater than 5MB.',
            'id_card.max' => 'College/Faculty ID card may not be greater than 5MB.',
            'document.max' => 'Supporting document may not be greater than 5MB.',
        ];
    }
}
