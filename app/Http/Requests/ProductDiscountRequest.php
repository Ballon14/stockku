<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ProductDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['nullable', 'string', 'max:120'],
            'type' => ['required', 'in:percent,nominal'],
            'value' => ['required', 'numeric', 'gt:0'],
            'min_qty' => ['nullable', 'integer', 'min:1', 'max:999999'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($this->isMethod('post')) {
            $rules['product_ids'] = ['required', 'array', 'min:1'];
            $rules['product_ids.*'] = ['integer', 'exists:products,id'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('type') === 'percent' && (float) $this->input('value') > 100) {
                $validator->errors()->add('value', 'Diskon persentase maksimal adalah 100%.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'product_ids.required' => 'Pilih minimal 1 produk untuk ditetapkan diskonnya.',
            'product_ids.min' => 'Pilih minimal 1 produk untuk ditetapkan diskonnya.',
            'type.required' => 'Tipe diskon wajib dipilih.',
            'type.in' => 'Tipe diskon tidak valid.',
            'value.required' => 'Nilai diskon wajib diisi.',
            'value.numeric' => 'Nilai diskon harus berupa angka.',
            'value.gt' => 'Nilai diskon harus lebih dari 0.',
            'min_qty.integer' => 'Minimal pembelian harus berupa bilangan bulat.',
            'min_qty.min' => 'Minimal pembelian minimal 1 unit.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }
}
