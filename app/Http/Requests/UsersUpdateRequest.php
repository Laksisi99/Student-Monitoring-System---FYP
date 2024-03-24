<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UsersUpdateRequest extends FormRequest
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
        $user_id = $this->route('id');

        return [
            'email' => [
                'required',
                'email',
                'min:2',
                'max:55',
                Rule::unique('users', 'email')->ignore($user_id),
            ],
            'mobile_number' => [
                'required',
                'regex:/^(?:0|94|\+94)?(?:(?P<area>11|21|23|24|25|26|27|31|32|33|34|35|36|37|38|41|45|47|51|52|54|55|57|63|65|66|67|81|912)(?P<land_carrier>0|2|3|4|5|7|9)|7(?P<mobile_carrier>0|1|2|4|5|6|7|8)\d)\d{6}$/',
                Rule::unique('users', 'phone_number')->ignore($user_id),
            ],
            'avatar' => 'nullable|string|max:191',
            'first_name' => 'required|string|min:2|max:55',
            'last_name' => 'required|string|min:2|max:55',
            'prefix' => 'required|string|max:55',
            'initials' => 'required|string|max:55',
            'identity_no' => [
                'required',
                'regex:/^(?:\d{9}[xXvV]|\d{12})$/i',
                Rule::unique('users', 'nic')->ignore($user_id),
            ],
            'register_number' => 'nullable|string|min:1|max:55',
            'batch_code' => 'nullable|string|min:2|max:55',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'=> false,
            'message'=> 'Validation errors',
            'data'=> null,
            'errorMessages' => $validator->errors(),
        ]));
    }
}
