<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $admins = Admin::query()->orderBy('id')->get();

        return view('admin.admin-users.index', [
            'admins' => $admins,
            'currentId' => auth('admin')->id(),
        ]);
    }

    public function create(): View
    {
        return view('admin.admin-users.form', [
            'adminUser' => new Admin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('admins', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password belum cocok.',
        ], [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'password',
        ]);

        Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        return redirect()->route('admin.admin-users.index')->with('status', 'Akun superadmin berhasil ditambahkan.');
    }

    public function edit(Admin $adminUser): View
    {
        return view('admin.admin-users.form', [
            'adminUser' => $adminUser,
        ]);
    }

    public function update(Request $request, Admin $adminUser): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($adminUser->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password belum cocok.',
        ], [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'password',
        ]);

        $adminUser->name = $data['name'];
        $adminUser->email = $data['email'];

        if (! empty($data['password'])) {
            $adminUser->password = Hash::make($data['password']);
        }

        $adminUser->save();

        if ($adminUser->id === auth('admin')->id()) {
            $request->session()->regenerate();
        }

        return redirect()->route('admin.admin-users.index')->with('status', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, Admin $adminUser): RedirectResponse
    {
        if ($adminUser->id === auth('admin')->id()) {
            return back()->withErrors(['admin' => 'Kamu tidak bisa menghapus akun yang sedang dipakai.']);
        }

        if (Admin::query()->count() <= 1) {
            return back()->withErrors(['admin' => 'Minimal harus ada satu akun admin.']);
        }

        $adminUser->delete();

        return redirect()->route('admin.admin-users.index')->with('status', 'Akun admin berhasil dihapus.');
    }
}
