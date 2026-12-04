<?php

namespace App\Http\Controllers\Admin;

use App\Services\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nim_nip' => 'nullable|string|max:255|unique:users,nim_nip',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,laboran,pengguna',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $newUser = User::create([
            'name' => $data['name'],
            'nim_nip' => $data['nim_nip'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        ActivityLogger::log('CREATE_USER', 'Buat akun ID ' . $newUser->id . ' (' . $newUser->email . ', role ' . $newUser->role . ')');

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nim_nip' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'nim_nip')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:admin,laboran,pengguna',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $oldRole = $user->role;

        $user->name = $data['name'];
        $user->nim_nip = $data['nim_nip'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        ActivityLogger::log('UPDATE_USER', 'Ubah akun ID ' . $user->id . ($oldRole !== $user->role ? ' (role ' . $oldRole . ' -> ' . $user->role . ')' : ''));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'user' => 'Administrator tidak boleh menghapus akunnya sendiri.',
            ]);
        }

        try {
            $user->delete();
            ActivityLogger::log('DELETE_USER', 'Hapus akun ID ' . $user->id . ' (' . $user->email . ')');
        } catch (QueryException $e) {
            return back()->withErrors([
                'user' => 'Akun tidak dapat dihapus karena masih memiliki riwayat peminjaman.',
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}