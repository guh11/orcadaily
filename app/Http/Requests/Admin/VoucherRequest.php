<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $voucher = $this->route('voucher');

        return [
            'code' => ['required', 'alpha_num', 'max:40', Rule::unique('vouchers', 'code')->ignore($voucher)],
            'description' => ['required', 'string', 'max:255'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:' . max($voucher?->used_count ?? 0, 1)],
            'valid_until' => ['required', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('discount_type') === 'percentage' && (float) $this->input('discount_value') > 100) {
                $validator->errors()->add('discount_value', 'Diskon persen tidak boleh lebih dari 100.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode voucher sudah dipakai.',
            'code.alpha_num' => 'Kode voucher hanya boleh huruf dan angka.',
            'quota.min' => 'Kuota tidak boleh kurang dari jumlah voucher yang sudah terpakai.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode voucher',
            'description' => 'deskripsi',
            'discount_type' => 'tipe diskon',
            'discount_value' => 'nilai diskon',
            'min_purchase' => 'minimal belanja',
            'max_discount' => 'maksimal potongan',
            'quota' => 'kuota',
            'valid_until' => 'masa berlaku',
        ];
    }
}
