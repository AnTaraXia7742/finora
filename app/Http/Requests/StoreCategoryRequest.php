<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'type' => [
                'required',
                'in:income,expense,saving',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:100',
            ],

            'color' => [
                'nullable',
                'string',
                'max:20',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'name.required' => 'Category name is required.',

            'type.required' => 'Please choose category type.',

            'type.in' => 'Invalid category type.',

        ];
    }

    public function attributes(): array
    {
        return [

            'name' => 'category name',
            'type' => 'category type',
            'icon' => 'icon',
            'color' => 'color',
            'description' => 'description',

        ];
    }
}