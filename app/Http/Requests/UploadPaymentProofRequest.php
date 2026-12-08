<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isCustomer();
    }

    public function rules(): array
    {
        return [
            'bank_name' => ['required', 'string', 'max:60'],
            'account_name' => ['required', 'string', 'max:100'],
            'transfer_reference' => ['nullable', 'string', 'max:100'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ];
    }

    public function messages(): array
    {
        return [
            'bank_name.required' => 'Nama bank pengirim wajib diisi.',
            'account_name.required' => 'Nama pemilik rekening pengirim wajib diisi.',
            'proof.required' => 'File bukti pembayaran wajib diunggah.',
            'proof.mimes' => 'Format file harus JPG, JPEG, PNG, WEBP, atau PDF.',
            'proof.max' => 'Ukuran file bukti pembayaran maksimal 3 MB.',
        ];
    }
}
