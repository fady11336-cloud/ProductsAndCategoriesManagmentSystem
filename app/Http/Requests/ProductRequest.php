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
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required|string',
            'description'=>'string',
            'price'=>'required|numeric',
            'stock_quantity'=>'required|integer',
            'product_image'=>'string',
            'user_id'=>'required|exists:users,id',
            'category_id'=>'required|exists:categories,id',
        ];
    }
}
