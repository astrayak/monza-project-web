<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile', [
            'admin' => $request->user('admin'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($admin->id)],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required_with' => 'Masukkan password saat ini untuk mengganti password.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru belum cocok.',
        ]);

        if (! empty($data['password']) && ! Hash::check((string) $data['current_password'], $admin->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $passwordChanged = ! empty($data['password']);

        $admin->name = $data['name'];
        $admin->email = $data['email'];

        if ($passwordChanged) {
            $admin->password = $data['password'];
        }

        $admin->save();
        $request->session()->regenerate();

        return redirect()->route('admin.profile.edit')->with(
            'status',
            $passwordChanged ? 'Profil dan password berhasil diperbarui.' : 'Profil berhasil diperbarui.'
        );
    }
}
