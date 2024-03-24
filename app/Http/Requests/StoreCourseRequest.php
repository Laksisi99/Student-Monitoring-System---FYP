<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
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
            'courses_name' => 'required|string|min:2|max:55',
            'courses_code' => 'required|string|min:2|max:55|unique:courses,code',
            'number_of_assessment' => 'required|integer|max:10',
            'course_credit' => 'required|integer',
            'course_type' => 'required|string|min:2|max:55',
            'syllabus' => 'required|string|min:2|max:55',
            'course_owner' => 'required|integer',
            'course_assistant' => 'required|integer',
        ];
    }
}
