<?php

namespace App\Http\Controllers\Admin\Anggota;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class KelolaAnggotaController extends Controller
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

    private function authorizeAnggota(User $target): void
    {
        $auth = Auth::user();

        if ($target->role !== 'anggota') {
            abort(403, 'Hanya akun anggota yang dapat dikelola di halaman ini.');
        }

        if ($auth->isAdminDivisi() && $target->divisi !== $auth->divisi) {
            abort(403, 'Anda hanya dapat mengelola anggota divisi Anda.');
        }
    }

    public function index(): View
    {
        $user = Auth::user();
        $anggota = User::where('role', 'anggota')
            ->when($user->isAdminDivisi(), fn ($q) => $q->where('divisi', $user->divisi))
            ->orderBy('nama_admin')
            ->get();

        return view('admin.kelola-anggota', compact('anggota'));
    }

    public function store(Request $request): RedirectResponse
    {
        $auth = Auth::user();

        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'nama_admin' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'password' => 'required|string|min:6|max:255',
            'divisi' => 'required|string|in:'.implode(',', self::DIVISI_LIST),
        ]);

        User::create([
            'username' => $request->username,
            'nama_admin' => $request->nama_admin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'anggota',
            'divisi' => $auth->isAdminDivisi() ? $auth->divisi : $request->divisi,
            'is_active' => true,
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAnggota($user);
        $auth = Auth::user();

        $request->validate([
            'nama_admin' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,'.$user->id,
            'email' => 'nullable|email|max:255',
            'divisi' => 'nullable|string|in:'.implode(',', self::DIVISI_LIST),
            'password' => 'nullable|string|min:6|max:255',
        ]);

        $data = [
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'email' => $request->email,
            'divisi' => $auth->isAdminDivisi() ? $auth->divisi : ($request->divisi ?? $user->divisi),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Anggota berhasil diupdate!');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $this->authorizeAnggota($user);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status anggota berhasil diubah!');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeAnggota($user);
        $user->delete();

        return back()->with('success', 'Anggota berhasil dihapus!');
    }
}
