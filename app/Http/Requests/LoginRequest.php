<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string|max:50',
            'pin' => 'required|string|size:4',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'اسم المستخدم مطلوب',
            'pin.required' => 'رمز الدخول مطلوب',
            'pin.size' => 'رمز الدخول يجب أن يكون 4 أرقام',
        ];
    }
}
