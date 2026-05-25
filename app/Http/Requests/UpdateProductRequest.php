<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // لازم تكون true عشان تسمح بمرور الريكويست
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => 'required',
            'price'       => 'required|numeric',
            'sale'        => 'required|numeric',
            'count'       => 'required|integer',
            'category_id' => 'required',


            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'images.*.image' => 'Sorry uploaded file must be any of image types only',
            'images.*.mimes' => 'Images must be of type: jpeg, png, jpg, or gif',
            'images.*.max'   => 'Image size must not be more than 2MB',
        ];
    }
}
