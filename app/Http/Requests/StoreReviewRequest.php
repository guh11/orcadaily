<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return url()->previous() . '#ulasan';
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'comment.required' => 'Tulis ulasanmu terlebih dahulu.',
            'comment.min' => 'Ulasan minimal 10 karakter.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ];
    }
}
