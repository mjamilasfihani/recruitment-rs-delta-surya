<?php

namespace App\Http\Requests\Doctor\PatientVitalities;

use Illuminate\Foundation\Http\FormRequest;

class VitalityUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'temperature' => [
                'required',
                'string',
                'max:100',
            ],
            'blood_preassure_systole' => [
                'required',
                'string',
                'max:100',
            ],
            'blood_preassure_diastole' => [
                'required',
                'string',
                'max:100',
            ],
            'heart_rate' => [
                'required',
                'string',
                'max:100',
            ],
            'respiration_rate' => [
                'required',
                'string',
                'max:100',
            ],
            'body_count_height' => [
                'required',
                'string',
                'max:100',
            ],
            'body_count_weight' => [
                'required',
                'string',
                'max:100',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
