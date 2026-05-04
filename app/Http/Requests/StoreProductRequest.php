<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'name' => 'required',
            'price' => 'required',
            'sale' => 'required',
            'count' => 'required',
            'category_id' => 'required',
            'images' => 'required|array',
            'images.*' => 'required|image|max:2048'
        ];
    }

    public function messages(): array
    {
        return [
            'images.required'   => 'must upload at least one image for product',
            'images.*.image'    => 'Sorry uploaded file must be any of image types only',
            'images.*.max'      => 'image size must not be more than 2MB',
        ];
    }
}
