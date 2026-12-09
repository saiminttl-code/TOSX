<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', Password::min(8)],
        ], [], ['name' => 'nama', 'role' => 'peran', 'password' => 'kata sandi']);

        User::create($data);

        return back()->with('status', "Pengguna {$data['name']} dibuat.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'active' => ['boolean'],
            'password' => ['nullable', Password::min(8)],
        ]);

        if ($user->is($request->user()) && ($data['role'] !== 'admin' || ! $request->boolean('active'))) {
            return back()->withErrors(['role' => 'Anda tidak bisa menurunkan peran atau menonaktifkan akun sendiri.']);
        }

        $user->role = $data['role'];
        $user->active = $request->boolean('active');
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('status', "Pengguna {$user->name} disimpan.");
    }
}
