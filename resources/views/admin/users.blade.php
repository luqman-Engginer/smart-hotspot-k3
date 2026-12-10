@extends('layouts.app')

@section('content')
@php
    $usersList = collect($users ?? []);
    $totalCount = $usersList->count();
    $activeCount = $usersList->filter(fn($u) => !data_get($u, 'disabled', false) && data_get($u, 'is_active', true))->count();
    $inactiveCount = max(0, $totalCount - $activeCount);
@endphp

<div
    x-data="{
        searchUser: '',
        statusFilter: 'all',
        addModalOpen: false,
        editModalOpen: false,
        editAction: '',
        editForm: {
            username: '',
            password: '',
            profile: 'default',
            limit_value: '2',
            limit_unit: 'h',
            is_active: true
        },
        openEdit(user) {
            this.editAction = user.update_url;
            this.editForm.username = user.username;
            this.editForm.password = '';
            this.editForm.profile = user.profile || 'default';
            this.editForm.limit_value = user.limit_value || '2';
            this.editForm.limit_unit = user.limit_unit || 'h';
            this.editForm.is_active = user.is_active;
            this.editModalOpen = true;
        }
    }"
    class="space-y-6"
>
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-blue-600">
                03 • MANAJEMEN AKUN &amp; DURASI
            </p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                User &amp; Limit Uptime
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola akun hotspot, status akses, dan batas durasi tiap pengguna.
            </p>
        </div>

        <button
            type="button"
            @click="addModalOpen = true"
            class="self-start sm:self-auto inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 text-xs font-semibold shadow-xs transition cursor-pointer"
        >
            <span>+ Tambah user</span>
        </button>
    </div>

    {{-- 3 Kartu Ringkasan Atas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">Total user</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-0.5 font-mono text-xs font-bold text-blue-700">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                {{ $totalCount }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">User aktif</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-0.5 font-mono text-xs font-bold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                {{ $activeCount }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">User nonaktif</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-3 py-0.5 font-mono text-xs font-bold text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                {{ $inactiveCount }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar user hotspot</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <input
                    type="text"
                    x-model="searchUser"
                    placeholder="Cari nama user atau profil..."
                    class="w-full sm:w-60 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white px-3.5 py-2 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/15"
                >

                <div class="relative w-full sm:w-auto min-w-[155px]">
                    <select
                        x-model="statusFilter"
                        aria-label="Filter status user"
                        class="w-full appearance-none bg-none rounded-xl border border-slate-200 bg-slate-50 focus:bg-white pl-3.5 pr-9 py-2 text-xs font-medium text-slate-700 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/15 cursor-pointer"
                    >
                        <option value="all">Semua status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>

                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 8l4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">User</th>
                        <th class="py-3 px-4">Limit Uptime</th>
                        <th class="py-3 px-4">Profil</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($usersList as $user)
                        @php
                            $uId = data_get($user, '.id', data_get($user, 'id', $loop->index));
                            $uName = data_get($user, 'name', data_get($user, 'username', '-'));
                            $uLimit = data_get($user, 'limit-uptime', data_get($user, 'limit_uptime', '2h'));
                            $uProfile = data_get($user, 'profile', 'default');
                            $isDisabled = (bool) data_get($user, 'disabled', false);
                            $isActive = !$isDisabled && (bool) data_get($user, 'is_active', true);

                            preg_match('/^(\d+)([mhd]?)$/i', (string) $uLimit, $matches);
                            $parsedVal = $matches[1] ?? '2';
                            $parsedUnit = strtolower($matches[2] ?? 'h') ?: 'h';
                        @endphp
                        <tr
                            x-show="
                                (!searchUser || '{{ strtolower($uName . ' ' . $uProfile) }}'.includes(searchUser.toLowerCase())) &&
                                (statusFilter === 'all' || (statusFilter === 'active' && {{ $isActive ? 'true' : 'false' }}) || (statusFilter === 'inactive' && {{ $isActive ? 'false' : 'true' }}))
                            "
                            class="hover:bg-slate-50/80 transition"
                        >
                            <td class="py-3.5 px-5 font-semibold text-slate-900">
                                <div class="flex items-center gap-2.5">
                                    <span class="h-6 w-6 rounded-lg bg-blue-50 text-blue-600 font-mono text-[10px] font-bold flex items-center justify-center">
                                        MT
                                    </span>
                                    <span>{{ $uName }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-700">{{ $uLimit }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $uProfile }}</td>
                            <td class="py-3.5 px-4">
                                <form method="POST" action="{{ route('admin.users.toggle', $uId) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition cursor-pointer {{ $isActive ? 'bg-blue-600' : 'bg-slate-300' }}"
                                        title="Ubah status aktif"
                                    >
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition {{ $isActive ? 'translate-x-4.5' : 'translate-x-1' }}"></span>
                                    </button>
                                    <span class="font-medium {{ $isActive ? 'text-slate-800' : 'text-slate-400' }}">
                                        {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </form>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="openEdit({
                                            update_url: '{{ route('admin.users.update', $uId) }}',
                                            username: '{{ addslashes($uName) }}',
                                            profile: '{{ addslashes($uProfile) }}',
                                            limit_value: '{{ $parsedVal }}',
                                            limit_unit: '{{ $parsedUnit }}',
                                            is_active: {{ $isActive ? 'true' : 'false' }}
                                        })"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 transition cursor-pointer"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.destroy', $uId) }}"
                                        onsubmit="return confirm('Hapus user hotspot {{ $uName }}?')"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-2.5 py-1.5 text-[11px] font-semibold transition cursor-pointer"
                                            title="Hapus user"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-xs text-slate-500">
                                Belum ada data user hotspot. Klik tombol <strong>+ Tambah user</strong> untuk membuat akun baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 bg-slate-50/70 border-t border-slate-100 text-[11px] text-slate-500">
            Menampilkan {{ $totalCount }} user
        </div>
    </div>

    {{-- MODAL 04: TAMBAH USER HOTSPOT --}}
    <div
        x-show="addModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-[1px]"
    >
        <div
            @click.outside="addModalOpen = false"
            x-transition
            class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden"
        >
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        +
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Tambah user hotspot</h3>
                        <p class="text-[11px] text-slate-500">Buat akun akses baru untuk klien hotspot.</p>
                    </div>
                </div>
                <button type="button" @click="addModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama pengguna</label>
                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="contoh: siswa-rpl01"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input
                        type="text"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Profil kecepatan</label>
                        <select
                            name="profile"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-600 focus:outline-none"
                        >
                            <option value="default">default</option>
                            <option value="Siswa">Siswa</option>
                            <option value="Guru">Guru</option>
                            <option value="Tamu">Tamu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status awal</label>
                        <label class="inline-flex items-center gap-2 pt-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20">
                            <span>Aktif</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Limit uptime</label>
                    <div class="grid grid-cols-2 gap-3">
                        <input
                            type="number"
                            name="limit_value"
                            min="1"
                            value="2"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none"
                        >
                        <select
                            name="limit_unit"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-600 focus:outline-none"
                        >
                            <option value="m">Menit</option>
                            <option value="h" selected>Jam</option>
                            <option value="d">Hari</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-xl bg-blue-50 border border-blue-100 px-3.5 py-2.5 text-[11px] text-blue-800">
                    Koneksi otomatis terputus setelah waktu mencapai batas ini.
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="addModalOpen = false"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-xs cursor-pointer"
                    >
                        Buat user
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 05: EDIT USER HOTSPOT --}}
    <div
        x-show="editModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-[1px]"
    >
        <div
            @click.outside="editModalOpen = false"
            x-transition
            class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden"
        >
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                        ED
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Edit user hotspot</h3>
                        <p class="text-[11px] text-slate-500">Perbarui data dan batas akses akun.</p>
                    </div>
                </div>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
            </div>

            <form method="POST" :action="editAction" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama pengguna</label>
                    <input
                        type="text"
                        name="name"
                        x-model="editForm.username"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password baru (opsional)</label>
                    <input
                        type="text"
                        name="password"
                        x-model="editForm.password"
                        placeholder="Kosongkan jika tidak diubah"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                    >
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Profil kecepatan</label>
                        <select
                            name="profile"
                            x-model="editForm.profile"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-600 focus:outline-none"
                        >
                            <option value="default">default</option>
                            <option value="Siswa">Siswa</option>
                            <option value="Guru">Guru</option>
                            <option value="Tamu">Tamu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status akun</label>
                        <label class="inline-flex items-center gap-2 pt-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20">
                            <span x-text="editForm.is_active ? 'Aktif' : 'Nonaktif'"></span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Limit uptime</label>
                    <div class="grid grid-cols-2 gap-3">
                        <input
                            type="number"
                            name="limit_value"
                            min="1"
                            x-model="editForm.limit_value"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-900 focus:border-blue-600 focus:outline-none"
                        >
                        <select
                            name="limit_unit"
                            x-model="editForm.limit_unit"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-600 focus:outline-none"
                        >
                            <option value="m">Menit</option>
                            <option value="h">Jam</option>
                            <option value="d">Hari</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-xl bg-blue-50 border border-blue-100 px-3.5 py-2.5 text-[11px] text-blue-800">
                    Aturan durasi baru berlaku saat waktu tersisa mencapai batas ini.
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="editModalOpen = false"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-xs cursor-pointer"
                    >
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
