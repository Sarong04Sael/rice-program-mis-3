<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'farmer_id'         => ['required', 'exists:farmers,id'],
            'agency_id'         => ['required', 'exists:agencies,id'],
            'type'              => ['required',
                                    'in:Seeds,Fertilizer,Machinery,Training'],
            'funding_source'    => ['required', 'in:National,Provincial'],
            'description'       => ['nullable', 'string', 'max:255'],
            'distribution_date' => ['required', 'date'],
            'season'            => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'farmer_id.required'         => 'Please select a farmer.',
            'agency_id.required'         => 'Please select an agency.',
            'type.required'              => 'Please select intervention type.',
            'funding_source.required'    => 'Please select a funding source.',
            'distribution_date.required' => 'Distribution date is required.',
        ];
    }
}