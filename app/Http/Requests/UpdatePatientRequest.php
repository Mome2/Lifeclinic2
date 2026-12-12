<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient');

        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'phone_2' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'national_id' => ['nullable', 'string', 'size:14', Rule::unique('patients')->ignore($patientId)],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'medical_history' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.required', ['attribute' => __('patients.name')]),
            'phone.required' => __('validation.required', ['attribute' => __('patients.phone')]),
            'gender.required' => __('validation.required', ['attribute' => __('patients.gender')]),
            'date_of_birth.required' => __('validation.required', ['attribute' => __('patients.date_of_birth')]),
            'date_of_birth.before' => __('patients.date_of_birth_must_be_past'),
            'national_id.unique' => __('patients.national_id_exists'),
            'national_id.size' => __('patients.national_id_must_be_14'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'updated_by' => Auth::user()->id(),
        ]);
    }
}
