<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return "Hiển thị danh sách danh mục";
    }

    public function create()
    {
        return "Hiển thị form thêm danh mục";
    }

    public function store(Request $request)
    {
        return "Lưu danh mục mới";
    }

    public function show(string $id)
    {
        return "Hiển thị chi tiết danh mục có ID: " . $id;
    }

    public function edit(string $id)
    {
        return "Hiển thị form sửa danh mục có ID: " . $id;
    }

    public function update(Request $request, string $id)
    {
        return "Cập nhật danh mục có ID: " . $id;
    }

    public function destroy(string $id)
    {
        return "Xóa danh mục có ID: " . $id;
    }
}