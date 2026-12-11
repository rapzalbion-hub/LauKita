<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_type' => ['nullable', 'in:dp,tambahan,pelunasan'],
            'payment_method' => ['required', 'in:transfer_bank,qris,tunai,ewallet'],
            'sender_bank' => ['nullable', 'string', 'max:80'],
            'amount' => ['nullable', 'numeric', 'min:1000'],
            'transaction_date' => ['nullable', 'date'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'proof_file.required' => 'Bukti pembayaran wajib diunggah.',
            'proof_file.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file bukti pembayaran maksimal 2MB.',
        ];
    }
}
