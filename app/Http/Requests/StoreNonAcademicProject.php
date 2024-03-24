<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNonAcademicProject extends FormRequest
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
            'project_name' => 'required|string|min:2|max:55',
            'project_club' => 'required|integer',
            'project_chairman' => 'required|integer',
            'project_vice_chairman' => 'required|integer',
            'project_secretary' => 'required|integer',
            'users' => 'required|file|mimes:xls,xlsx,csv',
        ];
    }
}
