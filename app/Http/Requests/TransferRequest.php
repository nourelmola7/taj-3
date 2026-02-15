<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'to_site_id' => 'required|exists:sites,id',
            'items' => 'required|array|min:1',
            'items.*.tool_id' => 'required|exists:tools,id',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'to_site_id.required' => 'يجب اختيار الموقع المستلم',
            'to_site_id.exists' => 'الموقع المستلم غير موجود',
            'items.required' => 'يجب إضافة أداة واحدة على الأقل',
            'items.min' => 'يجب إضافة أداة واحدة على الأقل',
            'items.*.tool_id.required' => 'يجب اختيار الأداة',
            'items.*.quantity.required' => 'الكمية مطلوبة',
            'items.*.quantity.min' => 'الكمية يجب أن تكون 1 على الأقل',
        ];
    }
}
