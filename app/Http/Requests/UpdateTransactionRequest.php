<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules.
     */
    public function rules(): array
    {
        return [

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'type' => [
                'required',
                'in:income,expense,saving',
            ],

            'transaction_date' => [
                'required',
                'date',
            ],

            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],

'attachment' => [
    'nullable',
    'file',
    'mimes:jpg,jpeg,png,pdf',
    'max:2048',
],

        ];
    }

    /**
     * Custom Messages.
     */
    public function messages(): array
    {
        return [

            'category_id.required' => 'Please choose a category.',

            'category_id.exists' => 'Selected category is invalid.',

            'title.required' => 'Transaction title is required.',

            'amount.required' => 'Amount is required.',

            'amount.numeric' => 'Amount must be numeric.',

            'type.required' => 'Please choose transaction type.',

            'transaction_date.required' => 'Transaction date is required.',

        ];
    }

    /**
     * Attribute Names.
     */
    public function attributes(): array
    {
        return [

            'category_id' => 'category',

            'title' => 'title',

            'amount' => 'amount',

            'type' => 'transaction type',

            'transaction_date' => 'transaction date',

            'note' => 'note',

            'attachment' => 'attachment',

        ];
    }
}