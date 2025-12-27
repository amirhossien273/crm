<?php

namespace Modules\Chat\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'text' => 'required|string|max:1000'
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'متن پیام الزامی است.',
            'text.string' => 'متن پیام باید رشته باشد.',
            'text.max' => 'حداکثر طول پیام 1000 کاراکتر است.'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
