<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $product = $this->route('product') ?? $this->route('id');
        $id = is_object($product) ? $product->id : $product;

        return [
            'productname' => [
                'required',
                'min:3',
                'max:150',
                Rule::unique('products', 'productname')->ignore($id, 'id'),
            ],

            'slug' => [
                'required',
                'min:5',
                'max:150',
                Rule::unique('products', 'slug')->ignore($id, 'id'),
                'regex:/^[a-z0-9-]+$/',
            ],

            'price' => 'required|numeric|min:0',

            'StockQuantity' => 'nullable|integer|min:0',

            'status' => 'required|in:0,1',

            'cateid' => 'required',

            'brandid' => 'required',

            'img' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:200',
            ],

            'imgs' => [
                'nullable',
                'array',
            ],

            'imgs.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:200',
            ],
        ];
    }
    public function messages(): array
    {
        return [

            'required' => ':attribute không được để trống.',

            'min' => ':attribute phải từ :min ký tự trở lên.',

            'max' => ':attribute không vượt quá :max ký tự.',

            'numeric' => ':attribute phải là số.',

            'unique' => ':attribute đã tồn tại.',

            'slug.regex' => ':attribute chỉ gồm chữ thường, số và dấu -',

            'status.in' => ':attribute không hợp lệ.',
            'img.image' => ':attribute phải là hình ảnh.',
            'img.mimes' => ':attribute chỉ chấp nhận các định dạng: jpg, jpeg, png, webp.',
            'img.max' => ':attribute không được vượt quá 200 KB.',

            'imgs.array' => ':attribute không hợp lệ.',
            'imgs.*.image' => ':attribute phải là hình ảnh.',
            'imgs.*.mimes' => ':attribute chỉ chấp nhận các định dạng: jpg, jpeg, png, webp.',
            'imgs.*.max' => ':attribute không được vượt quá 200 KB.',


        ];
    }
    public function attributes(): array
    {
        return [

            'productname' => 'Tên sản phẩm',

            'slug' => 'Đường dẫn (Slug)',

            'price' => 'Giá',

            'cateid' => 'Loại sản phẩm',

            'brandid' => 'Thương hiệu',

            'status' => 'Trạng thái',
            'img' => 'Hình ảnh chính',
            'imgs' => 'Hình ảnh phụ',
            'imgs.*' => 'Hình ảnh phụ',

        ];
    }
}
