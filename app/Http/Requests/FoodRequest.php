<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FoodRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:3',
            'category' => 'required',
            'price' => 'required',
            'description' => 'required|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên món ăn không được để trống.',
            'name.min' => 'Tên món ăn phải có ít nhất 3 ký tự.',
            'category.required' => 'Vui lòng chọn danh mục.',
            'price.required' => 'Giá món ăn không được để trống.',
            'description.required' => 'Mô tả không được để trống.',
            'description.min' => 'Mô tả phải có ít nhất 10 ký tự.',
        ];
    }
}
