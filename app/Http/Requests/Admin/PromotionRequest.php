<?php

namespace App\Http\Requests\Admin;

use App\Models\Promotion;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Promotion::TYPES))],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'flash_stock' => ['nullable', 'required_if:type,flash_sale', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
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
            'product_id.required' => 'Pilih produk dari katalog.',
            'flash_stock.required_if' => 'Kuota stok wajib diisi untuk Flash Sale.',
            'end_date.after' => 'Waktu berakhir harus setelah waktu mulai.',
        ];
    }

    public function attributes(): array
    {
        return [
            'product_id' => 'produk',
            'title' => 'judul promo',
            'type' => 'jenis promo',
            'discount_type' => 'tipe diskon',
            'discount_value' => 'nilai diskon',
            'flash_stock' => 'kuota flash sale',
            'start_date' => 'waktu mulai',
            'end_date' => 'waktu berakhir',
        ];
    }
}
