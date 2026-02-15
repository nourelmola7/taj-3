<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkforceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workers_count' => 'required|integer|min:0|max:9999',
            'craftsmen_count' => 'required|integer|min:0|max:9999',
        ];
    }

    public function messages(): array
    {
        return [
            'workers_count.required' => 'عدد العمال مطلوب',
            'workers_count.integer' => 'عدد العمال يجب أن يكون رقم',
            'workers_count.min' => 'عدد العمال لا يمكن أن يكون سالب',
            'craftsmen_count.required' => 'عدد الحرفيين مطلوب',
            'craftsmen_count.integer' => 'عدد الحرفيين يجب أن يكون رقم',
            'craftsmen_count.min' => 'عدد الحرفيين لا يمكن أن يكون سالب',
        ];
    }
}
