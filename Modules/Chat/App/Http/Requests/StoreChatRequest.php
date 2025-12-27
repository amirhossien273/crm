<?php

namespace Modules\Chat\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChatRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:private,group',
            'name' => 'nullable|string|max:255',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id' // هر عضو باید موجود باشد
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'نوع چت الزامی است.',
            'type.in' => 'نوع چت باید private یا group باشد.',
            'user_ids.required' => 'باید حداقل یک عضو انتخاب شود.',
            'user_ids.array' => 'فرمت اعضا باید آرایه باشد.',
            'user_ids.*.exists' => 'یکی از اعضای انتخاب شده وجود ندارد.'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return  true;
    }
}
