@extends('layouts.admin')

@section('title', 'Pengguna — SnapBox Admin')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-4xl font-extrabold text-white tracking-tight">Pengguna</h1>

    <div class="bg-[#13161C] border border-[#222631] rounded-2xl p-6 mt-8">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 border-b border-[#222631]">
                    <th class="pb-3.5 font-medium">Nama</th>
                    <th class="pb-3.5 font-medium">Email</th>
                    <th class="pb-3.5 font-medium">Role</th>
                    <th class="pb-3.5 font-medium">Total Foto</th>
                    <th class="pb-3.5 font-medium">Bergabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#222631]/60">
                @foreach($users as $user)
                    <tr>
                        <td class="py-4 font-medium text-white">{{ $user->name }}</td>
                        <td class="py-4 text-gray-300">{{ $user->email }}</td>
                        <td class="py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $user->role === 'admin' ? 'bg-[#D4FF33] text-black' : 'bg-[#0B0D11] border border-[#222631] text-gray-300' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-4 text-gray-300">{{ $user->photostrips_count }} foto</td>
                        <td class="py-4 text-gray-400">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection