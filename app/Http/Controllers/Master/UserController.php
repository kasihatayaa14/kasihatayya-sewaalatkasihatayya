<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = DB::table('users')->get();
        return view('user.user.index', compact('data'));
    }

    public function create()
    {
        return view('user.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required',
            'role' => 'required'
        ]);

        DB::table('users')->insert([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('user.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = DB::table('users')->where('id', $id)->first();
        return view('user.user.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'role' => 'required'
        ]);

        $update = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
            'updated_at' => now()
        ];

        if ($request->password) {
            $update['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->update($update);

        return redirect()->route('user.index')->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }

    // ✅ DETAIL USER (FIX)
    public function show($id)
    {
        $data = DB::table('users')->where('id', $id)->first();

        if (!$data) {
            abort(404);
        }

        return view('user.user.show', compact('data'));
    }
}