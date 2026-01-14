<?php

namespace App\Http\Requests\Doctor\Patients;

use App\Enums\TypeGender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Milwad\LaravelValidate\Rules\ValidPhoneNumber;
use Milwad\LaravelValidate\Utils\Country;

class PatientUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'checkup_date' => [
                'required',
                Rule::date()->beforeOrEqual(today()),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'age' => [
                'required',
                'numeric',
                'min:0',
            ],
            'gender' => [
                'required',
                'string',
                Rule::in([
                    TypeGender::Male->value,
                    TypeGender::Female->value,
                ]),
            ],
            'date_of_birth' => [
                'required',
                'date',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'phone' => [
                'nullable',
                new ValidPhoneNumber(Country::INDONESIA),
            ],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('validation.attributes.full_name'),
        ];
    }
}
