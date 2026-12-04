<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id ?? $this->route('product');

        return [
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'code' => ['required', 'string', 'max:40', 'unique:products,code,' . $productId],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'contents_text' => ['nullable', 'string', 'max:1000'],
            'min_order' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:40'],
            'capacity_people' => ['nullable', 'integer', 'min:1'],
            'counts_toward_box_capacity' => ['nullable', 'boolean'],
            'uses_rice' => ['nullable', 'boolean'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'custom_lead_time_days' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
