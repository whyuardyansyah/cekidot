<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ManajemenUserController extends Controller
{
    private const DIVISI_LIST = [
        'Kepegawaian',
        'Program',
        'Keuangan',
        'Ekraf',
        'Destinasi',
        'Pemasaran',
        'Sdm',
    ];

    private function authorizeTargetUser(User $target): void
    {
        $auth = Auth::user();

        if ($target->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        if ($auth->isAdminDivisi() && ($target->role !== 'anggota' || $target->divisi !== $auth->divisi)) {
            abort(403, 'Anda hanya dapat mengelola akun anggota divisi Anda.');
        }
    }

    public function index(): View
    {
        $user = Auth::user();
        $query = User::where('role', '!=', 'super_admin');

        if ($user->isAdminDivisi()) {
            $query->where('divisi', $user->divisi)->where('role', 'anggota');
        }

        $users = $query->orderBy('divisi')->orderBy('nama_admin')->get();
        $divisi_list = self::DIVISI_LIST;

        return view('admin.manajemen-user', compact('users', 'divisi_list'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'nama_admin' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'password' => 'required|string|min:6|max:255',
            'divisi' => 'required|string|in:'.implode(',', self::DIVISI_LIST),
            'role' => 'nullable|string|in:admin_divisi,anggota',
        ]);

        $role = 'anggota';
        if ($user->isSuperAdmin() && in_array($request->role, ['admin_divisi', 'anggota'], true)) {
            $role = $request->role;
        }

        $divisi = $user->isAdminDivisi() ? $user->divisi : $request->divisi;

        User::create([
            'username' => $request->username,
            'nama_admin' => $request->nama_admin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'divisi' => $divisi,
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun berhasil dibuat!');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeTargetUser($user);
        $auth = Auth::user();

        $request->validate([
            'nama_admin' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,'.$user->id,
            'email' => 'nullable|email|max:255',
            'divisi' => 'nullable|string|in:'.implode(',', self::DIVISI_LIST),
            'role' => 'nullable|string|in:admin_divisi,anggota',
            'password' => 'nullable|string|min:6|max:255',
        ]);

        $data = [
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'email' => $request->email,
            'divisi' => $auth->isAdminDivisi() ? $auth->divisi : ($request->divisi ?? $user->divisi),
        ];

        if ($auth->isSuperAdmin() && in_array($request->role, ['admin_divisi', 'anggota'], true)) {
            $data['role'] = $request->role;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Akun berhasil diupdate!');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeTargetUser($user);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus!');
    }
}
