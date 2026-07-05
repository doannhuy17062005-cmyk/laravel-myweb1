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
    $id = $this->route('id');

    return [

        'productname' => [
            'required',
            'min:3',
            'max:150',
            Rule::unique('products','productname')->ignore($id)
        ],

        'slug' => [
            'required',
            'min:5',
            'max:150',
            Rule::unique('products','slug')->ignore($id),
            'regex:/^[a-z0-9-]+$/'
        ],

        'price' => 'required|numeric|min:0',

        'status' => 'required|in:0,1',

        'cateid' => 'required',

        'brandid' => 'required',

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

        'status.in' => ':attribute không hợp lệ.'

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

        'status' => 'Trạng thái'

    ];
}
}
