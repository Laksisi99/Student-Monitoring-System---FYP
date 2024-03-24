<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'club_name' => 'required|string|min:2|max:55',
            'organization_code' => 'required|string|min:2|max:55|unique:organizations,organization_code',
            'organization_name' => 'required|string|min:2|max:55',
            'organization_type' => 'required|string|min:2|max:55',
            'non_academic_staff' => 'required|integer',
        ];
    }
}
