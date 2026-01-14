<?php

namespace App\Http\Requests\Doctor\PatientRecipes;

use Illuminate\Foundation\Http\FormRequest;

class PatientRecipeStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'data.id' => [
                'required',
                'string',
            ],
            'data.name' => [
                'required',
                'string',
            ],
        ];
    }
}
