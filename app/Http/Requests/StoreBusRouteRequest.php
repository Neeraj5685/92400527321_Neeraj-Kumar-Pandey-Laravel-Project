<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeId = $this->route('route') ?? $this->route('id');
        if (is_object($routeId)) {
            $routeId = $routeId->id;
        }

        return [
            'route_name' => 'required|string|max:150',
            'source' => 'nullable|string|max:100',
            'destination' => [
                'required',
                'string',
                'max:100',
                Rule::unique('bus_routes', 'destination')
                    ->ignore($routeId)
                    ->where(function ($query) {
                        return $query->where('source', 'Marwadi University');
                    }),
            ],
            'fare' => 'required|numeric|min:0|max:9999.99',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'destination.unique' => 'A route from Marwadi University to this destination already exists.',
        ];
    }
}
