<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFarmerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $farmerId = $this->route('farmer')?->id;

        return [
            'rsbsa_number'   => ['nullable', 'string',
                                 'unique:farmers,rsbsa_number,' . $farmerId],
            'first_name'     => ['required', 'string', 'max:100'],
            'middle_name'    => ['nullable', 'string', 'max:100'],
            'last_name'      => ['required', 'string', 'max:100'],
            'suffix'         => ['nullable', 'string', 'max:10'],
            'sex'            => ['required', 'in:Male,Female'],
            'birthdate'      => ['nullable', 'date', 'before:today'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'barangay_id'    => ['required', 'exists:barangays,id'],
            'farm_location'  => ['nullable', 'string', 'max:255'],
            'farm_area'      => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'  => 'First name is required.',
            'last_name.required'   => 'Last name is required.',
            'sex.required'         => 'Please select a sex.',
            'barangay_id.required' => 'Please select a barangay.',
            'rsbsa_number.unique'  => 'This RSBSA number already exists.',
            'birthdate.before'     => 'Birthdate must be in the past.',
        ];
    }
}