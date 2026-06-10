<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_name' => 'required',
            'price' => 'required|numeric|max:99999.99',
            'product_image' => 'required|image',
            
            'product_performance' => 'required|integer|min:0|max:100',
            'product_control' => 'required|integer|min:0|max:100',
            'product_spin' => 'required|integer|min:0|max:100',
        ];
    }
}
