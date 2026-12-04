<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BonPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal_bayar' => ['required', 'date'],
            'metode' => ['required', 'in:cash,qris,transfer'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nominal.required' => 'Nominal pembayaran wajib diisi.',
            'nominal.numeric' => 'Nominal pembayaran harus berupa angka.',
            'nominal.gt' => 'Nominal pembayaran harus lebih dari 0.',
            'tanggal_bayar.required' => 'Tanggal pembayaran wajib diisi.',
            'metode.required' => 'Metode pembayaran wajib dipilih.',
            'metode.in' => 'Metode pembayaran tidak valid.',
        ];
    }
}
