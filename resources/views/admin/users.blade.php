@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Snaptic Studio')

@section('content')
<div>
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                    Direktori Akun &bull; Akses Studio
                </span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-none">
                Kelola <span class="italic font-normal text-[#4E131D]">Pengguna.</span>
            </h1>
            <p class="text-sm text-[#36454F] mt-2.5 max-w-xl leading-relaxed">
                Daftar seluruh akun pengguna dan administrator yang terdaftar serta aktivitas sesi pemotretan mereka.
            </p>
        </div>

        <a href="{{ route('photobooth.booth') }}" target="_blank"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-[#141B34] text-[13px] font-medium hover:border-[#4E131D]/40 hover:text-[#4E131D] transition self-start sm:mt-1 shrink-0">
            <svg class="w-4 h-4 text-[#4E131D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <circle cx="12" cy="13" r="3"/>
            </svg>
            <span>Buka Bilik Foto</span>
            <span class="text-xs text-[#36454F]">&nearr;</span>
        </a>
    </div>

    <!-- Toolbar Pencarian & Filter Peran -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-8">
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <input type="text"
                       id="userSearchInput"
                       oninput="filterUsersTable()"
                       placeholder="Cari nama pengguna..."
                       class="w-60 sm:w-64 pl-4 pr-9 py-2 rounded-full bg-white border border-[#E8DFD5] text-xs text-[#141B34] placeholder-[#36454F]/60 focus:outline-none focus:border-[#4E131D] transition">
                <svg class="w-3.5 h-3.5 text-[#36454F] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
            </div>

            <button type="button" onclick="setUserRoleFilter('all', this)"
                    class="user-role-pill px-4 py-2 rounded-full text-xs font-semibold bg-[#4E131D] !text-white transition cursor-pointer">
                Semua
            </button>
            <button type="button" onclick="setUserRoleFilter('user', this)"
                    class="user-role-pill px-4 py-2 rounded-full text-xs font-semibold bg-white border border-[#E8DFD5] text-[#36454F] hover:border-[#4E131D]/40 transition cursor-pointer">
                User
            </button>
            <button type="button" onclick="setUserRoleFilter('admin', this)"
                    class="user-role-pill px-4 py-2 rounded-full text-xs font-semibold bg-white border border-[#E8DFD5] text-[#36454F] hover:border-[#4E131D]/40 transition cursor-pointer">
                Admin
            </button>
        </div>

        <div class="font-mono text-xs text-[#36454F]">
            Total <span id="visibleUserCount" class="font-bold text-[#141B34]">{{ method_exists($users, 'total') ? $users->total() : $users->count() }}</span> pengguna terdaftar
        </div>
    </div>

    <!-- Tabel Pengguna Lebar Penuh -->
    <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-6 sm:p-8 shadow-xs mt-5 overflow-x-auto">
        <table class="w-full text-left text-xs min-w-[680px]">
            <thead>
                <tr class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#36454F] bg-[#F7F3EC] border-b border-[#E8DFD5]">
                    <th class="py-3.5 px-4 rounded-l-xl font-semibold">Pengguna</th>
                    <th class="py-3.5 px-4 font-semibold">Email (Tersamar)</th>
                    <th class="py-3.5 px-4 font-semibold">Peran</th>
                    <th class="py-3.5 px-4 font-semibold">Total Foto</th>
                    <th class="py-3.5 px-4 rounded-r-xl text-right font-semibold">Bergabung</th>
                </tr>
            </thead>
            <tbody id="usersTableBody" class="divide-y divide-[#F0E9DF]">
                @forelse($users as $user)
                    @php
                        $initials = collect(explode(' ', trim($user->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('') ?: 'U';
                        $roleVal = strtolower($user->role ?? 'user');

                        // Samarkan email untuk privasi (contoh: user@gmail.com -> us***@gmail.com)
                        $rawEmail = (string) ($user->email ?? '');
                        if (str_contains($rawEmail, '@')) {
                            [$localPart, $domainPart] = explode('@', $rawEmail, 2);
                            $visibleChars = mb_strlen($localPart) > 2 ? 2 : 1;
                            $maskedEmail = mb_substr($localPart, 0, $visibleChars) . str_repeat('*', max(3, mb_strlen($localPart) - $visibleChars)) . '@' . $domainPart;
                        } else {
                            $maskedEmail = '••••••••';
                        }
                    @endphp
                    <tr class="user-row hover:bg-[#FAF6F0]/70 transition"
                        data-role="{{ $roleVal }}"
                        data-search="{{ strtolower($user->name) }}">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3.5">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center font-mono text-[11px] font-bold shrink-0 {{ $roleVal === 'admin' ? 'bg-[#FDF2F4] border border-[#4E131D]/30 !text-[#4E131D]' : 'bg-[#F5EFEA] border border-[#E8DFD5] !text-[#36454F]' }}">
                                    {{ $initials }}
                                </span>
                                <div>
                                    <div class="font-serif text-base font-bold text-[#141B34] leading-snug">{{ $user->name }}</div>
                                    <div class="font-mono text-[10px] text-[#36454F]/75">
                                        {{ $roleVal === 'admin' ? 'Administrator Studio' : 'Anggota Studio' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-[#36454F]">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FAF6F0] border border-[#E8DFD5]/80 text-[#36454F]" title="Email dilindungi privasi">
                                <svg class="w-3 h-3 text-[#4E131D]/70 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                                </svg>
                                {{ $maskedEmail }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            @if($roleVal === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FDF2F4] border border-[#4E131D]/25 !text-[#4E131D] font-mono text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                                    Admin
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E8DFD5] !text-[#36454F] font-mono text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#36454F]/60"></span>
                                    User
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 font-mono text-xs font-semibold text-[#141B34]">
                            {{ $user->photostrips_count }} foto
                        </td>
                        <td class="py-4 px-4 text-right font-mono text-xs text-[#36454F]">
                            {{ $user->created_at->translatedFormat('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-xs text-[#36454F]">
                            Belum ada pengguna yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer Ringkasan Senada Halaman Kelola Frame -->
        <div class="mt-6 pt-4 border-t border-[#F0E9DF] flex flex-col sm:flex-row sm:items-center justify-between gap-3 font-mono text-[11px] text-[#36454F]">
            <span>
                Menampilkan <strong id="footerVisibleCount" class="text-[#141B34]">{{ $users->count() }}</strong> dari <strong class="text-[#141B34]">{{ method_exists($users, 'total') ? $users->total() : $users->count() }}</strong> pengguna terdaftar
            </span>

            @if(method_exists($users, 'links'))
                <div>
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    let currentUserRoleFilter = 'all';

    function setUserRoleFilter(role, btnEl) {
        currentUserRoleFilter = role;
        document.querySelectorAll('.user-role-pill').forEach(btn => {
            btn.className = 'user-role-pill px-4 py-2 rounded-full text-xs font-semibold bg-white border border-[#E8DFD5] text-[#36454F] hover:border-[#4E131D]/40 transition cursor-pointer';
        });
        btnEl.className = 'user-role-pill px-4 py-2 rounded-full text-xs font-semibold bg-[#4E131D] !text-white transition cursor-pointer';
        filterUsersTable();
    }

    function filterUsersTable() {
        const query = (document.getElementById('userSearchInput')?.value || '').toLowerCase().trim();
        let visible = 0;

        document.querySelectorAll('#usersTableBody .user-row').forEach(row => {
            const matchRole = currentUserRoleFilter === 'all' || row.dataset.role === currentUserRoleFilter;
            const matchQuery = !query || (row.dataset.search || '').includes(query);
            const show = matchRole && matchQuery;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const counterEl = document.getElementById('visibleUserCount');
        const footerCounterEl = document.getElementById('footerVisibleCount');
        if (counterEl) counterEl.textContent = visible;
        if (footerCounterEl) footerCounterEl.textContent = visible;
    }
</script>
@endsection