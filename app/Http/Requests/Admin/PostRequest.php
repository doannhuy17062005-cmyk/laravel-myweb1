<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
        $post = $this->route('post') ?? $this->route('id');
        $id = is_object($post) ? $post->id : $post;

        return [
            'title' => [
                'required',
                'min:3',
                'max:150',
                Rule::unique('posts', 'title')->ignore($id, 'id'),
            ],
            'slug' => [
                'required',
                'min:5',
                'max:150',
                Rule::unique('posts', 'slug')->ignore($id, 'id'),
                'regex:/^[a-z0-9-]+$/',
            ],
            'content' => 'required|min:10',
            'user_id' => 'required',
            'status' => 'required|in:0,1',
            'img' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:2048',
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'min' => ':attribute phải từ :min ký tự trở lên.',
            'max' => ':attribute không vượt quá :max ký tự.',
            'unique' => ':attribute đã tồn tại.',
            'slug.regex' => ':attribute chỉ được chứa chữ thường, số và dấu gạch ngang (-).',
            'status.in' => ':attribute không hợp lệ.',
            'content.required' => ':attribute không được để trống.',
            'content.min' => ':attribute phải từ :min ký tự trở lên.',
            'img.required' => ':attribute không được để trống.',
            'img.image' => ':attribute phải là hình ảnh.',
            'img.mimes' => ':attribute chỉ chấp nhận các định dạng: jpg, jpeg, png, webp, gif.',
            'img.max' => ':attribute không được vượt quá 2048 KB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'slug' => 'Đường dẫn (Slug)',
            'userid' => 'Người viết',
            'status' => 'Trạng thái',
            'content' => 'Nội dung bài viết',
            'img' => 'Ảnh bài viết',
        ];
    }
}
