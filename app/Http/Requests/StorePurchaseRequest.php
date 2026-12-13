<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isOwner() || $user->isEmployeeType('pengadaan'));
    }

    public function rules(): array
    {
        $isOwner = (bool) $this->user()?->isOwner();

        return [
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'payment_method' => ['required', 'in:tunai,transfer_bank,qris'],
            'notes' => ['nullable', 'string', 'max:500'],
            'receipt_photo' => [$isOwner ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ingredient_id' => [
                'required',
                $isOwner
                    ? 'exists:ingredients,id'
                    : Rule::exists('daily_ingredient_checklists', 'ingredient_id')->where(fn ($query) => $query
                        ->where('assigned_buyer_id', $this->user()->id)
                        ->where('approval_status', 'approved')
                        ->where('shopping_status', 'ditugaskan_belanja')),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:1'],
        ];
    }
}
