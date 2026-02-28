<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccessoryTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // عيّن ما يلزم من صلاحيات إن أردت
    }

    public function rules(): array
    {
        $id = optional($this->route('accessoryType'))->id;

        return [
            'type' => [
                'required',
                'string',
                'max:100',
                Rule::unique('accessory_types', 'type')
                    ->ignore($id)
                    ->whereNull('deleted_at'), // يحترم SoftDeletes في الفريد
            ],
            'active' => ['sometimes', 'boolean'],
        ];
    }
}
