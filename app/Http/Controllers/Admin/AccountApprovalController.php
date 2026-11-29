<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AccountApprovalController extends Controller
{
    // Menampilkan daftar akun Karyawan yang menunggu persetujuan
    public function index(): View
    {
        $pendingUsers = User::where('role', 'user')
            ->where('account_status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('content.admin.account-approval', compact('pendingUsers'));
    }

    // Menyetujui pendaftaran Karyawan
    public function approve(int $id): JsonResponse|RedirectResponse
    {
        $user = User::where('role', 'user')
            ->where('account_status', 'pending')
            ->findOrFail($id);

        $user->update([
            'account_status' => 'approved',
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun Karyawan berhasil disetujui.',
            ]);
        }

        return redirect()
            ->route('admin.account-approval.index')
            ->with('success', 'Akun Karyawan berhasil disetujui.');
    }

    // Menolak pendaftaran Karyawan
    public function reject(int $id): JsonResponse|RedirectResponse
    {
        $user = User::where('role', 'user')
            ->where('account_status', 'pending')
            ->findOrFail($id);

        $user->update([
            'account_status' => 'rejected',
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran akun Karyawan berhasil ditolak.',
            ]);
        }

        return redirect()
            ->route('admin.account-approval.index')
            ->with('success', 'Pendaftaran Karyawan berhasil ditolak.');
    }

    public function delete(int $id): JsonResponse
    {
        $user = User::where('role', 'user')
            ->whereIn('account_status', ['approved', 'rejected'])
            ->findOrFail($id);

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dihapus.',
        ]);
    }

    // Mengambil daftar akun untuk notifikasi Admin
    public function notifications(): \Illuminate\Http\JsonResponse
    {
        $users = User::where('role', 'user')
            ->whereIn('account_status', ['pending', 'approved', 'rejected'])
            ->orderBy('created_at', 'desc')
            ->get([
                'id',
                'name',
                'email',
                'account_status',
                'created_at',
            ]);

        return response()->json([
            'pending' => $users->where('account_status', 'pending')->values(),
            'approved' => $users->where('account_status', 'approved')->values(),
            'rejected' => $users->where('account_status', 'rejected')->values(),
            'pending_count' => $users->where('account_status', 'pending')->count(),
        ]);
    }
}
