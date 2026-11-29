<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminManagementController extends Controller
{
    // Menampilkan daftar akun Admin
    public function index(): View
    {
        // Daftar akun Admin
        $admins = User::where('role', 'admin')
            ->orderBy('created_at', 'asc')
            ->get();

        // Daftar akun Karyawan yang sudah disetujui
        $approvedEmployees = User::where('role', 'user')
            ->where('account_status', 'approved')
            ->orderBy('created_at', 'asc')
            ->get();

        return view(
            'content.admin.admin-management',
            compact('admins', 'approvedEmployees')
        );
    }

    // Menambahkan akun Admin baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name'),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        User::create([
            'name' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'account_status' => 'approved',
        ]);

        return redirect()
            ->route('admin.management.index')
            ->with('success', 'Akun Admin berhasil ditambahkan.');
    }

    // Mengubah akun Karyawan menjadi Admin
    public function promote(int $id): RedirectResponse
    {
        $employee = User::where('role', 'user')
            ->where('account_status', 'approved')
            ->findOrFail($id);

        $employee->update([
            'role' => 'admin',
            'account_status' => 'approved',
        ]);

        return redirect()
            ->route('admin.management.index')
            ->with('success', 'Akun Karyawan berhasil diubah menjadi Admin.');
    }

    public function demote(int $id): RedirectResponse
    {
        $admin = User::where('role', 'admin')
            ->findOrFail($id);

        if ($admin->id === auth()->id()) {
            return redirect()
                ->route('admin.management.index')
                ->with('error', 'Anda tidak dapat mengubah akun Admin yang sedang digunakan menjadi Karyawan.');
        }

        $admin->update([
            'role' => 'user',
            'account_status' => 'approved',
        ]);

        return redirect()
            ->route('admin.management.index')
            ->with('success', 'Akun Admin berhasil dikembalikan menjadi Karyawan.');
    }

    // Menghapus akun Admin
    public function destroy(int $id): RedirectResponse
    {
        $admin = User::where('role', 'admin')
            ->findOrFail($id);

        // Mencegah Admin menghapus akunnya sendiri
        if ($admin->id === auth()->id()) {
            return redirect()
                ->route('admin.management.index')
                ->with('error', 'Anda tidak dapat menghapus akun Admin yang sedang digunakan.');
        }

        // Mencegah penghapusan Admin terakhir
        $totalAdmins = User::where('role', 'admin')->count();

        if ($totalAdmins <= 1) {
            return redirect()
                ->route('admin.management.index')
                ->with('error', 'Akun Admin terakhir tidak dapat dihapus.');
        }

        $admin->delete();

        return redirect()
            ->route('admin.management.index')
            ->with('success', 'Akun Admin berhasil dihapus.');
    }
}
