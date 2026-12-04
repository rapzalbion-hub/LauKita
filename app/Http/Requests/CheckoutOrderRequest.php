<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('items') && is_array($this->input('items'))) {
            $filtered = collect($this->input('items'))
                ->map(function ($row) {
                    $row['quantity'] = isset($row['quantity']) && $row['quantity'] !== ''
                        ? (int) $row['quantity']
                        : 0;
                    return $row;
                })
                ->filter(fn ($row) => ($row['quantity'] ?? 0) !== 0)
                ->values()
                ->all();

            $this->merge(['items' => $filtered]);
        }
    }

    public function rules(): array
    {
        return [
            'delivery_date' => ['required', 'date'],
            'delivery_time' => ['nullable', 'string', 'max:20'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'delivery_area_name' => ['required', 'string', 'max:120'],
            'delivery_address' => ['required', 'string', 'min:10', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_date.required' => 'Tanggal pengiriman wajib dipilih.',
            'delivery_date.date' => 'Format tanggal pengiriman tidak valid.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan angka 8-25 digit).',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'delivery_area_name.required' => 'Area pengiriman wajib dipilih.',
            'delivery_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'delivery_address.min' => 'Alamat pengiriman minimal 10 karakter agar kurir mudah menemukan lokasi.',
            'items.required' => 'Silakan pilih minimal 1 menu pesanan dengan jumlah di atas 0.',
            'items.min' => 'Silakan pilih minimal 1 menu pesanan dengan jumlah di atas 0.',
            'items.*.quantity.min' => 'Jumlah menu yang dipilih tidak boleh kurang dari 1.',
            'items.*.quantity.integer' => 'Jumlah pesanan harus berupa angka bulat.',
        ];
    }
}
