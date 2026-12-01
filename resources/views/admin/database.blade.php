<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">Administrator workspace · Read-Only Inspector</p>
                <h1 class="mt-0.5 text-2xl font-extrabold tracking-tight text-slate-950">🗄️ Live Database Viewer</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-extrabold text-emerald-700">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    {{ strtoupper($driver) }} · {{ $databaseName }}
                </span>
                <a href="{{ route('admin.database.index', ['table' => $activeTable]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-indigo-700">
                    ↻ Refresh Live Data
                </a>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                    ← Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <!-- Table Tabs with Live Row Counts -->
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Core Normalized Tables (1NF–3NF · {{ number_format($totalRecords) }} total records)</p>
                <span class="text-[11px] font-semibold text-slate-400">🔒 Passwords, tokens &amp; encrypted keys are automatically masked</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach ($tables as $tblName => $count)
                    <a
                        href="{{ route('admin.database.index', ['table' => $tblName]) }}"
                        class="inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-xs font-bold transition {{ $activeTable === $tblName
                            ? 'border-indigo-500 bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                            : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700' }}"
                    >
                        <span class="font-mono">{{ $tblName }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-extrabold {{ $activeTable === $tblName ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }}">
                            {{ number_format($count) }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Active Table Live Rows -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-mono text-base font-extrabold text-slate-950">TABLE: {{ $activeTable }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Showing latest {{ count($rows) }} of {{ number_format($tables[$activeTable] ?? 0) }} live records · {{ now()->timezone('Asia/Manila')->format('M j, Y g:i:s A') }} PHT</p>
                </div>
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-bold text-indigo-700">{{ count($columns) }} columns</span>
            </div>

            @if (empty($rows))
                <div class="px-6 py-12 text-center text-sm text-slate-400">
                    No records in <code class="font-mono font-bold text-slate-600">{{ $activeTable }}</code> yet.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach ($columns as $col)
                                    <th class="whitespace-nowrap px-4 py-3 font-mono text-[11px] font-extrabold uppercase tracking-wider text-slate-600">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($rows as $row)
                                <tr class="transition hover:bg-indigo-50/40">
                                    @foreach ($columns as $col)
                                        @php
                                            $val = $row[$col] ?? null;
                                            $display = $val === null ? 'NULL' : (is_bool($val) ? ($val ? 'true' : 'false') : (string) $val);
                                        @endphp
                                        <td class="max-w-[260px] truncate whitespace-nowrap px-4 py-2.5 font-mono text-[11px] {{ $val === null ? 'italic text-slate-400' : 'text-slate-800' }}" title="{{ $display }}">
                                            {{ \Illuminate\Support\Str::limit($display, 64) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
