<?php

namespace App\Http\Requests\Doctor\PatientVitalities;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class VitalityUpdateRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing([
            'attachments' => null,
        ]);
    }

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
            'attachments' => [
                'nullable',
                File::default()->max(2 * 1024),
            ],
        ];
    }
}
