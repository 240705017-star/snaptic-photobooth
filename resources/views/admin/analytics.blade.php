@extends('layouts.admin')

@section('title', 'Analitik Studio — Snaptic Studio')

@section('content')
<div class="space-y-8">
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                    Analitik Studio &bull; Laporan Periode
                </span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-none">
                Statistik <span class="italic font-normal text-[#4E131D]">Pemotretan.</span>
            </h1>
            <p class="text-sm text-[#36454F] mt-2.5 max-w-xl leading-relaxed">
                Pantau perkembangan jumlah sesi photostrip berdasarkan rentang harian, bulanan, maupun tahunan.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-[#141B34] text-[13px] font-medium hover:border-[#4E131D]/40 hover:text-[#4E131D] transition self-start sm:mt-1 shrink-0">
            <span>&larr;</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Toolbar Filter Periode & Rentang (0 KB JS, murni link GET) -->
    <div class="bg-white border border-[#E8DFD5] rounded-[24px] p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Tab Jenis Periode -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#36454F] mr-1">Kelompok:</span>
            <a href="{{ route('admin.analytics', ['period' => 'daily', 'range' => 7]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $period === 'daily' ? 'bg-[#4E131D] !text-white' : 'bg-[#F7F3EC] border border-[#E8DFD5] text-[#36454F] hover:text-[#141B34]' }}">
                Per Hari (Sen–Min)
            </a>
            <a href="{{ route('admin.analytics', ['period' => 'monthly', 'range' => 6]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $period === 'monthly' ? 'bg-[#4E131D] !text-white' : 'bg-[#F7F3EC] border border-[#E8DFD5] text-[#36454F] hover:text-[#141B34]' }}">
                Per Bulan
            </a>
            <a href="{{ route('admin.analytics', ['period' => 'yearly', 'range' => 5]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $period === 'yearly' ? 'bg-[#4E131D] !text-white' : 'bg-[#F7F3EC] border border-[#E8DFD5] text-[#36454F] hover:text-[#141B34]' }}">
                Per Tahun
            </a>
        </div>

        <!-- Sub-filter Rentang Waktu -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#36454F] mr-1">Rentang:</span>
            @if($period === 'daily')
                <span class="px-4 py-2 rounded-full text-xs font-semibold bg-[#4E131D] !text-white">
                    Minggu Ini (7 Hari)
                </span>
            @elseif($period === 'monthly')
                @foreach([3 => '3 Bulan Terakhir', 6 => '6 Bulan Terakhir', 12 => '12 Bulan Terakhir'] as $mVal => $mLabel)
                    <a href="{{ route('admin.analytics', ['period' => 'monthly', 'range' => $mVal]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $range === $mVal ? 'bg-[#4E131D] !text-white' : 'bg-[#F7F3EC] border border-[#E8DFD5] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34]' }}">
                        {{ $mLabel }}
                    </a>
                @endforeach
            @else
                @foreach([3 => '3 Tahun Terakhir', 5 => '5 Tahun Terakhir'] as $yVal => $yLabel)
                    <a href="{{ route('admin.analytics', ['period' => 'yearly', 'range' => $yVal]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $range === $yVal ? 'bg-[#4E131D] !text-white' : 'bg-[#F7F3EC] border border-[#E8DFD5] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34]' }}">
                        {{ $yLabel }}
                    </a>
                @endforeach
            @endif
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Angka -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E8DFD5] rounded-[24px] p-6">
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] font-bold">Total Periode</span>
            <div class="font-serif text-4xl font-bold text-[#141B34] mt-2">
                {{ number_format($totalInPeriod, 0, ',', '.') }} <span class="font-sans text-sm font-normal text-[#36454F]">foto</span>
            </div>
            <p class="text-xs text-[#36454F] mt-1">Akumulasi pada {{ strtolower($periodTitle) }}.</p>
        </div>

        <div class="bg-white border border-[#E8DFD5] rounded-[24px] p-6">
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] font-bold">Rata-rata / {{ ucfirst($unitLabel) }}</span>
            <div class="font-serif text-4xl font-bold text-[#141B34] mt-2">
                {{ number_format($avgPerBucket, 1, ',', '.') }} <span class="font-sans text-sm font-normal text-[#36454F]">foto</span>
            </div>
            <p class="text-xs text-[#36454F] mt-1">Rata-rata produksi per {{ $unitLabel }}.</p>
        </div>

        <div class="bg-white border border-[#E8DFD5] rounded-[24px] p-6">
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] font-bold">Puncak Tertinggi</span>
            <div class="font-serif text-4xl font-bold text-[#4E131D] mt-2">
                {{ number_format($peakItem['count'] ?? 0, 0, ',', '.') }} <span class="font-sans text-sm font-normal text-[#36454F]">foto</span>
            </div>
            <p class="text-xs text-[#36454F] mt-1 truncate">{{ ($peakItem['count'] ?? 0) > 0 ? $peakItem['label'] : 'Belum ada data tercatat' }}</p>
        </div>
    </div>

    <!-- Grafik Batang CSS Murni (Super Ringan & Tanpa Animasi Gerak) -->
    <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Visualisasi Data</span>
                <h2 class="font-serif text-2xl font-bold text-[#141B34] mt-1">{{ $periodTitle }}</h2>
            </div>
            <span class="font-mono text-xs text-[#36454F] px-3.5 py-1.5 rounded-full bg-[#F7F3EC] border border-[#E8DFD5] self-start sm:self-auto">
                {{ count($series) }} interval ditampilkan
            </span>
        </div>

        @php
            $maxVal = max(collect($series)->max('count'), 1);
            $colCount = count($series);
        @endphp

        <div class="overflow-x-auto pb-2">
            <div class="grid gap-3 items-end h-64 pt-10 px-2 border-t border-[#E8DFD5]"
                 style="grid-template-columns: repeat({{ $colCount }}, minmax(44px, 1fr)); min-width: {{ $colCount > 7 ? ($colCount * 58) . 'px' : '100%' }};">
                @foreach($series as $row)
                    @php
                        $hasVal = $row['count'] > 0;
                        $pct = $hasVal ? max(round(($row['count'] / $maxVal) * 100), 14) : 6;
                    @endphp
                    <div class="flex flex-col items-center h-full justify-end">
                        <span class="font-mono text-[11px] font-bold mb-1.5 {{ $hasVal ? 'text-[#141B34]' : 'text-[#36454F]/50' }}">
                            {{ $row['count'] }}
                        </span>
                        <div class="w-full max-w-[44px] rounded-xl border"
                             title="{{ $row['label'] }}: {{ $row['count'] }} foto"
                             style="height: {{ $pct }}%; background-color: {{ $hasVal ? '#4E131D' : '#F5EFEA' }}; border-color: {{ $hasVal ? '#4E131D' : '#E8DFD5' }};">
                        </div>
                        <span class="font-mono text-[11px] mt-3 whitespace-nowrap {{ $hasVal ? 'text-[#141B34] font-semibold' : 'text-[#36454F]' }}">
                            {{ $row['short'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Angka -->
    <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-6 sm:p-8 overflow-x-auto">
        <h3 class="font-serif text-xl font-bold text-[#141B34] mb-4">Rincian per {{ ucfirst($unitLabel) }}</h3>
        <table class="w-full text-left text-xs min-w-[420px]">
            <thead>
                <tr class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#36454F] bg-[#F7F3EC] border-b border-[#E8DFD5]">
                    <th class="py-3 px-4 rounded-l-xl font-semibold">Periode</th>
                    <th class="py-3 px-4 font-semibold">Jumlah Foto</th>
                    <th class="py-3 px-4 rounded-r-xl text-right font-semibold">Kontribusi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0E9DF]">
                @foreach($series as $row)
                    @php
                        $sharePct = $totalInPeriod > 0 ? round(($row['count'] / $totalInPeriod) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="py-3.5 px-4 font-medium text-[#141B34]">{{ $row['label'] }}</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-[#4E131D]">{{ $row['count'] }} foto</td>
                        <td class="py-3.5 px-4 text-right font-mono text-[#36454F]">{{ number_format($sharePct, 1, ',', '.') }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection