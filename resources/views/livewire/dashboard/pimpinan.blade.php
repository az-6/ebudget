<?php

use Livewire\Volt\Component;
use App\Models\Submission;
use App\Models\Workprogram;
use App\Models\Report;
use App\Models\Majelis;

new class extends Component
{
    public function with(): array
    {
        // Submission Statistics
        $pendingSubmissions = Submission::whereIn('status', ['Diajukan', 'Diproses'])->count();
        $approvedSubmissions = Submission::where('status', 'Diterima')->count();
        $rejectedSubmissions = Submission::where('status', 'Ditolak')->count();
        $totalSubmissionAmount = Submission::where('status', 'Diterima')->sum('requested_amount');
        
        // Workprogram Statistics
        $pendingWorkprograms = Workprogram::where('status', 'Submitted')->count();
        $approvedWorkprograms = Workprogram::where('status', 'Accepted')->count();
        $totalWorkprograms = Workprogram::count();
        
        // Report Statistics
        $pendingReports = Report::whereIn('status', ['Diajukan', 'Diproses'])->count();
        $approvedReports = Report::where('status', 'Disetujui')->count();
        $totalReports = Report::count();
        
        // Recent data for approval
        $recentSubmissions = Submission::with(['majelis', 'submissionType'])
            ->whereIn('status', ['Diajukan', 'Diproses'])
            ->latest()
            ->take(5)
            ->get();
            
        $recentWorkprograms = Workprogram::with('majelis')
            ->where('status', 'Submitted')
            ->latest()
            ->take(5)
            ->get();
            
        $recentReports = Report::with(['majelis', 'workprogram'])
            ->whereIn('status', ['Diajukan', 'Diproses'])
            ->latest()
            ->take(5)
            ->get();

        return [
            // Counts
            'pendingSubmissions' => $pendingSubmissions,
            'approvedSubmissions' => $approvedSubmissions,
            'rejectedSubmissions' => $rejectedSubmissions,
            'totalSubmissionAmount' => $totalSubmissionAmount,
            'pendingWorkprograms' => $pendingWorkprograms,
            'approvedWorkprograms' => $approvedWorkprograms,
            'totalWorkprograms' => $totalWorkprograms,
            'pendingReports' => $pendingReports,
            'approvedReports' => $approvedReports,
            'totalReports' => $totalReports,
            'totalMajelis' => Majelis::count(),
            
            // Recent data
            'recentSubmissions' => $recentSubmissions,
            'recentWorkprograms' => $recentWorkprograms,
            'recentReports' => $recentReports,
            
            // Additional count for UI
            'pendingCount' => $pendingSubmissions,
        ];
    }
}; ?>

<div class="space-y-6">
    {{-- Welcome Header --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border border-gray-200 dark:border-zinc-700 shadow-lg">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 dark:text-gray-300">Dashboard Pimpinan - Kelola persetujuan dan monitor laporan</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Pending Programs --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Program Menunggu</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $pendingWorkprograms }}</p>
                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">Perlu approval</p>
                </div>
                <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('workprogram.index') }}" wire:navigate class="mt-4 text-sm text-yellow-600 dark:text-yellow-400 hover:underline flex items-center gap-1">
                Review Program
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Pending Submissions --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Dana Menunggu</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $pendingSubmissions }}</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">Perlu approval</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('submission.approval') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                Review Pengajuan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Pending Reports --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Laporan Menunggu</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $pendingReports }}</p>
                    <p class="text-xs text-purple-600 dark:text-purple-400 mt-1">Perlu approval</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('report.index') }}" wire:navigate class="mt-4 text-sm text-purple-600 dark:text-purple-400 hover:underline flex items-center gap-1">
                Review Laporan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Approved --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Dana Disetujui</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white mt-2">
                        Rp {{ number_format($totalSubmissionAmount, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $approvedSubmissions }} pengajuan</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Total Program</p>
                    <p class="text-2xl font-bold text-blue-900 dark:text-blue-100 mt-2">{{ $totalWorkprograms }}</p>
                </div>
                <div class="bg-blue-200 dark:bg-blue-800 rounded-full p-2">
                    <svg class="w-6 h-6 text-blue-900 dark:text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl p-6 border border-green-200 dark:border-green-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-900 dark:text-green-300">Program Disetujui</p>
                    <p class="text-2xl font-bold text-green-900 dark:text-green-100 mt-2">{{ $approvedWorkprograms }}</p>
                </div>
                <div class="bg-green-200 dark:bg-green-800 rounded-full p-2">
                    <svg class="w-6 h-6 text-green-900 dark:text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 rounded-xl p-6 border border-purple-200 dark:border-purple-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-900 dark:text-purple-300">Total Laporan</p>
                    <p class="text-2xl font-bold text-purple-900 dark:text-purple-100 mt-2">{{ $totalReports }}</p>
                </div>
                <div class="bg-purple-200 dark:bg-purple-800 rounded-full p-2">
                    <svg class="w-6 h-6 text-purple-900 dark:text-purple-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 rounded-xl p-6 border border-indigo-200 dark:border-indigo-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-indigo-900 dark:text-indigo-300">Total Majelis</p>
                    <p class="text-2xl font-bold text-indigo-900 dark:text-indigo-100 mt-2">{{ $totalMajelis }}</p>
                </div>
                <div class="bg-indigo-200 dark:bg-indigo-800 rounded-full p-2">
                    <svg class="w-6 h-6 text-indigo-900 dark:text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('workprogram.index') }}" wire:navigate class="flex items-center gap-3 p-4 bg-yellow-50 dark:bg-yellow-900/20 hover:bg-yellow-100 dark:hover:bg-yellow-900/30 rounded-lg transition border border-yellow-200 dark:border-yellow-800">
                <div class="bg-yellow-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Review Program</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $pendingWorkprograms }} menunggu</p>
                </div>
            </a>

            <a href="{{ route('submission.approval') }}" wire:navigate class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition border border-blue-200 dark:border-blue-800">
                <div class="bg-blue-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Setujui Dana</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $pendingSubmissions }} menunggu</p>
                </div>
            </a>

            <a href="{{ route('report.index') }}" wire:navigate class="flex items-center gap-3 p-4 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition border border-purple-200 dark:border-purple-800">
                <div class="bg-purple-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Review Laporan</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $pendingReports }} menunggu</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Pending Submissions --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pengajuan Menunggu Persetujuan</h2>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 rounded-full text-sm font-medium">
                    {{ $pendingCount }} pending
                </span>
                <flux:button size="sm" wire:navigate href="{{ route('submission.approval') }}" icon="clipboard-document-check">
                    Lihat Semua
                </flux:button>
            </div>
        </div>

        @if(count($recentSubmissions) > 0)
            <div class="space-y-3">
                @foreach($recentSubmissions as $submission)
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-zinc-900/50 rounded-lg border border-gray-200 dark:border-zinc-700 hover:bg-gray-100 dark:hover:bg-zinc-900 transition">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 dark:text-white">
                                {{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}
                            </p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $submission->majelis->name }}</p>
                                <span class="text-gray-400">•</span>
                                <p class="text-sm font-semibold text-green-600 dark:text-green-400">
                                    Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                @if($submission->status === 'Diajukan')
                                    <flux:badge color="blue" size="sm">{{ $submission->status }}</flux:badge>
                                @else
                                    <flux:badge color="yellow" size="sm">{{ $submission->status }}</flux:badge>
                                @endif
                                <p class="text-xs text-gray-500 dark:text-gray-500">{{ $submission->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <flux:button 
                                size="sm" 
                                variant="ghost"
                                icon="eye"
                                wire:navigate 
                                href="{{ route('submission.show', $submission->id) }}"
                            />
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($pendingCount > 5)
            <div class="mt-4 text-center">
                <flux:button variant="ghost" wire:navigate href="{{ route('submission.approval') }}" icon="arrow-right">
                    Lihat {{ $pendingCount - 5 }} pengajuan lainnya
                </flux:button>
            </div>
            @endif
        @else
            <div class="text-center py-12">
                <flux:icon.check-circle class="w-16 h-16 mx-auto text-green-400 dark:text-green-600 mb-3" />
                <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">Tidak ada pengajuan pending</p>
                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Semua pengajuan sudah ditinjau</p>
            </div>
        @endif
    </div>

    {{-- Quick Stats & Reports --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Budget Statistics --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Statistik Anggaran</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Diajukan</span>
                    <span class="text-lg font-bold text-blue-600 dark:text-blue-400">
                        Rp {{ number_format(App\Models\Submission::sum('requested_amount'), 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Disetujui</span>
                    <span class="text-lg font-bold text-green-600 dark:text-green-400">
                        Rp {{ number_format(App\Models\Submission::where('status', 'Diterima')->sum('requested_amount'), 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Pending</span>
                    <span class="text-lg font-bold text-yellow-600 dark:text-yellow-400">
                        Rp {{ number_format(App\Models\Submission::whereIn('status', ['Diajukan', 'Diproses'])->sum('requested_amount'), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h2>
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                    <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-700 dark:text-gray-300">Sistem dashboard diperbarui</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Baru saja</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Notice --}}
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Informasi</h4>
                <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                    Fitur pengajuan dan laporan akan tersedia setelah modul terkait dibuat. 
                    Saat ini dashboard menampilkan data placeholder.
                </p>
            </div>
        </div>
    </div>
</div>
