<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Set ke true karena keamanan sudah dijaga middleware Sanctum
    }

    public function rules(): array
    {
        return [
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'barcode'         => 'required|string|unique:products,barcode',
            'stock'           => 'required|integer|min:0',
            'price_retail'    => 'required|numeric|min:0',
            'price_wholesale' => 'required|numeric|min:0',
        ];
    }
}
