<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'categories' => 'required|exists:categories,name',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'condition' => 'required|string|max:100',
        ];
    }
}
