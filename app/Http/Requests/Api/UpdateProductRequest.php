<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        $productId = $this->route('product');

        return [
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'barcode'         => 'required|string|unique:products,barcode,' . $productId,
            'stock'           => 'required|integer|min:0',
            'price_retail'    => 'required|numeric|min:0',
            'price_wholesale' => 'required|numeric|min:0',
        ];
    }
}
