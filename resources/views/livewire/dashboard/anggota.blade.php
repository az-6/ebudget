<?php

use App\Models\MajelisMember;
use Livewire\Volt\Component;

new class extends Component
{
    public function with(): array
    {
        // Get majelis where current user is a member
        $memberships = MajelisMember::where('user_id', auth()->id())
            ->with(['majelis'])
            ->get();

        $majelisIds = $memberships->pluck('majelis_id')->toArray();

        return [
            'memberships' => $memberships,
            // Read-only statistics from their majelis
            'totalPrograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->count(),
            'approvedPrograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)->where('status', 'Accepted')->count(),
            'totalSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->count(),
            'approvedSubmissions' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diterima')->count(),
            'totalReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->count(),
            'approvedReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })->where('status', 'Disetujui')->count(),
            'totalApprovedAmount' => \App\Models\Submission::whereIn('majelis_id', $majelisIds)->where('status', 'Diterima')->sum('requested_amount'),
            
            // Recent Data
            'recentPrograms' => \App\Models\Workprogram::whereIn('majelis_id', $majelisIds)
                ->with('majelis')
                ->latest()
                ->take(5)
                ->get(),
            'recentReports' => \App\Models\Report::whereHas('workprogram', function($query) use ($majelisIds) {
                $query->whereIn('majelis_id', $majelisIds);
            })
                ->with(['workprogram.majelis'])
                ->latest()
                ->take(5)
                ->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    {{-- Welcome Header --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border border-gray-200 dark:border-zinc-700 shadow-lg">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 dark:text-gray-300">Dashboard Anggota - Lihat program kerja dan status pengajuan Anda</p>
    </div>

    {{-- My Memberships --}}
    @if($memberships->count() > 0)
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Keanggotaan Majelis Saya</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($memberships as $membership)
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-lg p-5 border border-indigo-200 dark:border-indigo-800">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="bg-indigo-600 rounded-lg p-2">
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
                            <span class="px-2.5 py-1 bg-indigo-600 text-white text-xs font-medium rounded-full">
                                {{ $membership->position }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Bergabung: {{ $membership->joined_at->format('d M Y') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Belum Terdaftar</h4>
                    <p class="text-sm text-yellow-700 dark:text-yellow-400 mt-1">
                        Anda belum terdaftar sebagai anggota majelis manapun. Hubungi Admin untuk ditambahkan ke majelis.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Program Kerja --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Program Kerja</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalPrograms }}</p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $approvedPrograms }} disetujui</p>
                </div>
                <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('workprogram.index') }}" wire:navigate class="mt-4 text-sm text-yellow-600 dark:text-yellow-400 hover:underline flex items-center gap-1">
                Lihat Program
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
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $approvedSubmissions }} disetujui</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('submission.index') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                Lihat Pengajuan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Laporan --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Laporan</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalReports }}</p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $approvedReports }} disetujui</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('report.index') }}" wire:navigate class="mt-4 text-sm text-purple-600 dark:text-purple-400 hover:underline flex items-center gap-1">
                Lihat Laporan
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
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">Total majelis</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                Dari semua majelis
            </div>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Programs --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Program Terbaru</h2>
            <div class="space-y-3">
                @forelse($recentPrograms as $program)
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

        {{-- Recent Reports --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Laporan Terbaru</h2>
            <div class="space-y-3">
                @forelse($recentReports as $report)
                    <div class="p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $report->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $report->workprogram->majelis->name ?? 'N/A' }}</p>
                            </div>
                            @if($report->status === 'Diajukan')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Diajukan</span>
                            @elseif($report->status === 'Disetujui')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Disetujui</span>
                            @elseif($report->status === 'Ditolak')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">Ditolak</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">{{ $report->status }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $report->created_at->diffForHumans() }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">Belum ada laporan</p>
                @endforelse
            </div>
            <a href="{{ route('report.index') }}" wire:navigate class="mt-4 text-sm text-purple-600 dark:text-purple-400 hover:underline inline-flex items-center gap-1">
                Lihat Semua Laporan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Profil Saya</h2>
        <div class="flex items-start gap-4">
            <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-white font-bold text-2xl">{{ auth()->user()->initials() }}</span>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ '@' . auth()->user()->username }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ auth()->user()->email }}</p>
                @if(auth()->user()->role)
                    <span class="inline-block mt-2 px-3 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300 rounded-full text-xs font-medium">
                        {{ auth()->user()->role->name }}
                    </span>
                @endif
            </div>
            <a href="{{ route('profile.edit') }}" wire:navigate class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition">
                Edit Profil
            </a>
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
                    Fitur Program Kerja dan Pengajuan akan tersedia setelah modul terkait dibuat. 
                    Anda akan dapat melihat dan berpartisipasi dalam kegiatan majelis Anda.
                </p>
            </div>
        </div>
    </div>
</div>
