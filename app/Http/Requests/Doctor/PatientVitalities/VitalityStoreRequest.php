<?php

namespace App\Http\Requests\Doctor\PatientVitalities;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class VitalityStoreRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'patient_id' => $this->segment(3),
        ]);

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
            'patient_id' => [
                'required',
                Rule::exists(Patient::class, 'id'),
            ],
            'temperature' => [
                'required',
                'numeric',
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
