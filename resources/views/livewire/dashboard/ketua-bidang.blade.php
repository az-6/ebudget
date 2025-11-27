<?php

use App\Models\Majelis;
use App\Models\MajelisMember;
use Livewire\Volt\Component;

new class extends Component
{
    public function with(): array
    {
        // Get majelis where current user is a member
        $userMajelis = MajelisMember::where('user_id', auth()->id())
            ->with(['majelis' => function($query) {
                $query->withCount('members');
            }])
            ->get();

        $majelisIds = $userMajelis->pluck('majelis_id')->toArray();

        return [
            'userMajelis' => $userMajelis,
            'totalMembers' => $userMajelis->sum(function($membership) {
                return $membership->majelis->members_count ?? 0;
            }),
            // Workprogram Statistics
            'totalWorkprograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->count(),
            'draftWorkprograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->where('status', 'Draft')->count(),
            'pendingWorkprograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->where('status', 'Submitted')->count(),
            'approvedWorkprograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->where('status', 'Accepted')->count(),
            
            // Submission Statistics
            'totalSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->count(),
            'draftSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diajukan')->count(),
            'pendingSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diproses')->count(),
            'approvedSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diterima')->count(),
            'totalApprovedAmount' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diterima')->sum('requested_amount'),
            
            // Report Statistics
            'totalReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->count(),
            'draftReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->where('status', 'Diajukan')->count(),
            'pendingReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->where('status', 'Diajukan')->count(),
            'approvedReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->where('status', 'Disetujui')->count(),

            // Recent Data
            'recentWorkprograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)
                ->with('majelis')
                ->latest()
                ->take(5)
                ->get(),
            'recentSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)
                ->with('submissionType')
                ->latest()
                ->take(5)
                ->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    {{-- Welcome Header --}}
    <div class="bg-gradient-to-r from-teal-600 to-cyan-600 rounded-xl p-6 text-dark shadow-lg">
        <h1 class="text-3xl font-bold text-dark mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-teal-100">Dashboard Ketua Bidang - Pimpin dan kelola majelis Anda</p>
    </div>

    {{-- My Majelis as Ketua --}}
    @if($userMajelis->count() > 0)
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Majelis yang Saya Pimpin</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($userMajelis as $membership)
                    <div class="bg-gradient-to-br from-teal-50 to-cyan-50 dark:from-teal-900/20 dark:to-cyan-900/20 rounded-lg p-5 border border-teal-200 dark:border-teal-800">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="bg-teal-600 rounded-lg p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-white">{{ $membership->majelis->name }}</h3>
                                    @if($membership->majelis->code)
                                        <p class="text-xs text-gray-600 dark:text-gray-400 font-mono">{{ $membership->majelis->code }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600 dark:text-gray-400">Posisi:</span>
                                <span class="px-2 py-1 bg-teal-600 text-dark text-xs font-medium rounded-full">
                                    {{ $membership->position }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600 dark:text-gray-400">Anggota:</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $membership->majelis->members_count }} orang
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Perhatian</h4>
                    <p class="text-sm text-yellow-700 dark:text-yellow-400 mt-1">
                        Anda belum ditunjuk sebagai ketua di majelis manapun. Hubungi Super Admin untuk ditambahkan.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Program Kerja --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Program Kerja</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalWorkprograms }}</p>
                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">{{ $draftWorkprograms }} draft</p>
                </div>
                <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('workprogram.index') }}" wire:navigate class="mt-4 text-sm text-yellow-600 dark:text-yellow-400 hover:underline flex items-center gap-1">
                Kelola Program
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Pengajuan Dana --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pengajuan Dana</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalSubmissions }}</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">{{ $pendingSubmissions }} diajukan</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('submission.index') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                Kelola Pengajuan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Laporan --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Laporan Kegiatan</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalReports }}</p>
                    <p class="text-xs text-purple-600 dark:text-purple-400 mt-1">{{ $pendingReports }} menunggu</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('report.index') }}" wire:navigate class="mt-4 text-sm text-purple-600 dark:text-purple-400 hover:underline flex items-center gap-1">
                Kelola Laporan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Dana Disetujui --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Dana Disetujui</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white mt-2">
                        Rp {{ number_format($totalApprovedAmount, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $approvedSubmissions }} pengajuan</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                Total yang disetujui
            </div>
        </div>
    </div>

    {{-- Secondary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl p-6 border border-green-200 dark:border-green-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-900 dark:text-green-300">Program Disetujui</p>
                    <p class="text-3xl font-bold text-green-900 dark:text-green-100 mt-2">{{ $approvedWorkprograms }}</p>
                </div>
                <div class="bg-green-200 dark:bg-green-800 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-900 dark:text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Pengajuan Disetujui</p>
                    <p class="text-3xl font-bold text-blue-900 dark:text-blue-100 mt-2">{{ $approvedSubmissions }}</p>
                </div>
                <div class="bg-blue-200 dark:bg-blue-800 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-900 dark:text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 rounded-xl p-6 border border-purple-200 dark:border-purple-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-900 dark:text-purple-300">Laporan Disetujui</p>
                    <p class="text-3xl font-bold text-purple-900 dark:text-purple-100 mt-2">{{ $approvedReports }}</p>
                </div>
                <div class="bg-purple-200 dark:bg-purple-800 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-900 dark:text-purple-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('workprogram.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-yellow-50 dark:bg-yellow-900/20 hover:bg-yellow-100 dark:hover:bg-yellow-900/30 rounded-lg transition border border-yellow-200 dark:border-yellow-800">
                <div class="bg-yellow-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Buat Program</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Program kerja baru</p>
                </div>
            </a>

            <a href="{{ route('submission.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition border border-blue-200 dark:border-blue-800">
                <div class="bg-blue-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Ajukan Dana</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Pengajuan dana baru</p>
                </div>
            </a>

            <a href="{{ route('report.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition border border-purple-200 dark:border-purple-800">
                <div class="bg-purple-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Buat Laporan</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Laporan kegiatan</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Programs --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Program Terbaru</h2>
            <div class="space-y-3">
                @forelse($recentWorkprograms as $program)
                    <div class="p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $program->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $program->majelis->name }}</p>
                            </div>
                            @if($program->status === 'Draft')
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Draft</span>
                            @elseif($program->status === 'Submitted')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Diajukan</span>
                            @elseif($program->status === 'Accepted')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Disetujui</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">{{ $program->status }}</span>
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-green-600 dark:text-green-400">
                            Rp {{ number_format($program->budget, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">Belum ada program</p>
                @endforelse
            </div>
            <a href="{{ route('workprogram.index') }}" wire:navigate class="mt-4 text-sm text-yellow-600 dark:text-yellow-400 hover:underline inline-flex items-center gap-1">
                Lihat Semua Program
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Recent Submissions --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Pengajuan Terbaru</h2>
            <div class="space-y-3">
                @forelse($recentSubmissions as $submission)
                    <div class="p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $submission->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $submission->submissionType->name }}</p>
                            </div>
                            @if($submission->status === 'Diajukan')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Diajukan</span>
                            @elseif($submission->status === 'Diproses')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">Diproses</span>
                            @elseif($submission->status === 'Diterima')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Diterima</span>
                            @elseif($submission->status === 'Ditolak')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">Ditolak</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">{{ $submission->status }}</span>
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-green-600 dark:text-green-400">
                            Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">Belum ada pengajuan</p>
                @endforelse
            </div>
            <a href="{{ route('submission.index') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                Lihat Semua Pengajuan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>

