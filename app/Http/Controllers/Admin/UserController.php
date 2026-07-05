<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Admin\UserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($limit = 10)
    {
        $list = User::select(
            'id',
            'fullname',
            'username',
            'email',
            'phone',
            'status'
        )
            ->orderBy('fullname')
            ->paginate($limit);

        return view('admin.users.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    public function store(UserRequest $request)
    {
        try {
            User::create([
                'fullname' => $request->fullname,
                'username' => $request->username,
                'email' => $request->email,
                'password' => $request->password,
                'phone' => $request->phone,
                'gender' => $request->gender ?? 1,
                'birthday' => $request->birthday ?? '2000-01-01',
                'role' => $request->role ?? 1,
                'status' => $request->status ?? 1
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Thêm người dùng thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Người dùng không tồn tại');
            }

            $user->update([
                'fullname' => $request->fullname,
                'username' => $request->username,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender ?? $user->gender ?? 1,
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Cập nhật người dùng thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    $user = User::find($id);

    if (!$user) {
        return redirect()
            ->route('admin.users.index')
            ->with('error', 'Người dùng không tồn tại');
    }

    $user->delete();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Xóa người dùng thành công');
}
}
