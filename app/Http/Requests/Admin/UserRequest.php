<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $id = $this->route('user') ?? $this->route('id');

        return [
            'fullname' => 'required|min:3|max:100',

            'username' => [
                'required',
                'min:3',
                'max:100',
                Rule::unique('users', 'username')->ignore($id, 'id'),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($id, 'id'),
            ],

            'phone' => [
                'required',
                'min:10',
                'max:15',
                Rule::unique('users', 'phone')->ignore($id, 'id'),
            ],

            'password' => $this->isMethod('post')
                ? 'required|min:6|max:100'
                : 'nullable|min:6|max:100',

            'status' => 'required|in:0,1',
        ];
    }
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'min' => ':attribute phải từ :min ký tự trở lên.',
            'max' => ':attribute không vượt quá :max ký tự.',
            'unique' => ':attribute đã tồn tại.',
            'email' => ':attribute không đúng định dạng.',
            'status.in' => ':attribute không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'fullname' => 'Họ tên',
            'username' => 'Tên đăng nhập',
            'email' => 'Email',
            'phone' => 'Số điện thoại',
            'password' => 'Mật khẩu',
            'status' => 'Trạng thái',
        ];
    }
}
