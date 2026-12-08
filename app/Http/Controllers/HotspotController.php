<?php

namespace App\Http\Controllers;

use App\Services\MikrotikService;
use Illuminate\Http\Request;

class HotspotController extends Controller
{
    public function __construct(protected MikrotikService $mikrotik) {}

    public function dashboard()
    {
        $stats = $this->mikrotik->getDashboardStats();
        $recentActive = array_slice($this->mikrotik->getActiveUsers(), 0, 5);
        return view('admin.dashboard', compact('stats', 'recentActive'));
    }

    public function activeUsers(Request $request)
    {
        $activeUsers = $this->mikrotik->getActiveUsers();

        // Mendukung Auto-Refresh AJAX agar tabel interaktif tanpa reload halaman
        if ($request->wantsJson()) {
            return response()->json(['data' => $activeUsers]);
        }

        return view('admin.active-users', compact('activeUsers'));
    }

    public function kickUser(string $id)
    {
        $this->mikrotik->kickActiveUser($id);
        return back()->with('success', 'Sesi pengguna berhasil diputus dari jaringan.');
    }

    public function users()
    {
        $users = $this->mikrotik->getUsers();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'username'     => 'required|string|max:50',
            'password'     => 'required|string|min:3|max:50',
            'limit_uptime' => 'nullable|string', // Format MikroTik: 30m, 1h, 02:00:00
        ]);

        $this->mikrotik->createUser($validated);
        return back()->with('success', "Akun {$validated['username']} berhasil ditambahkan ke MikroTik.");
    }

    public function updateUser(Request $request, string $id)
    {
        $validated = $request->validate([
            'username'     => 'required|string|max:50',
            'password'     => 'nullable|string|min:3|max:50',
            'limit_uptime' => 'nullable|string',
        ]);

        $this->mikrotik->updateUser($id, $validated);
        return back()->with('success', 'Data akun hotspot berhasil diperbarui.');
    }

    public function toggleUser(Request $request, string $id)
    {
        $disable = $request->boolean('disable');
        $this->mikrotik->toggleUserStatus($id, $disable);
        $statusText = $disable ? 'dinonaktifkan' : 'diaktifkan';
        return back()->with('success', "Akun berhasil {$statusText}.");
    }

    public function destroyUser(string $id)
    {
        $this->mikrotik->deleteUser($id);
        return back()->with('success', 'Akun berhasil dihapus dari MikroTik.');
    }
}
