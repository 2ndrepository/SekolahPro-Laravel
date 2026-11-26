<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $users = User::query()
            ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($request->role, fn ($w, $r) => $w->where('role', $r))
            ->orderBy('name')->paginate((int) setting('per_page', 15))->withQueryString();

        return view('users.index', ['users' => $users, 'q' => $q, 'roles' => config('permissions.roles'), 'matrix' => config('permissions.matrix'), 'permissions' => config('permissions.permissions')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(array_keys(array_diff_key(config('permissions.roles'), ['pendaftar' => 1])))],
            'password' => ['required', 'string', 'min:6'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        User::create($data);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        if ($user->isApplicant()) {
            $request->merge(['role' => 'pendaftar']); // akun pendaftar tidak dapat dialihkan ke role staf
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(array_keys(config('permissions.roles')))],
            'password' => ['nullable', 'string', 'min:6'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($user->id === auth()->id()) {
            $data['role'] = $user->role;
            $data['is_active'] = true;
        } elseif ($user->isAdmin() && ($data['role'] !== 'admin' || ! $data['is_active']) && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu Administrator aktif.');
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu Administrator.');
        }
        delete_upload($user->avatar);
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
