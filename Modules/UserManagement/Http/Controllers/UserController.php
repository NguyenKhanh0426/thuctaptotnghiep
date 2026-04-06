<?php

namespace Modules\UserManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\UserManagement\Entities\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('usermanagement::index', compact('users'));
    }

    public function create()
    {
        return view('usermanagement::create');
    }

    public function store(Request $request)
    {
        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name
        ]);

        return redirect('/users')->with('success', 'Thêm thành công');
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('usermanagement::edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name
        ]);

        return redirect('/users')->with('success', 'Cập nhật thành công');
    }

    public function delete($id)
    {
        User::find($id)->delete();
        return redirect('/users')->with('success', 'Xóa thành công');
    }
}