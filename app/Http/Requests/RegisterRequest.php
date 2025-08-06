<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'name'                  => 'required|string|between:2,100',
            'email'                 => 'required|string|email|max:150|unique:users',
            'password'              => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {

        $response = Helper::jsonErrorResponse( $validator->errors()->first(), 422,$validator->errors()->messages());

        throw new HttpResponseException($response);
    }
}
