<?php

use App\Models\User;
use App\Models\Majelis;
use App\Models\MajelisMember;
use App\Models\Workprogram;
use App\Models\Submission;
use App\Models\Report;
use App\Models\SubmissionType;
use Livewire\Volt\Component;

new class extends Component
{
    public function with(): array
    {
        return [
            // User Statistics
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            
            // Majelis Statistics
            'totalMajelis' => Majelis::count(),
            'totalMembers' => MajelisMember::count(),
            
            // Workprogram Statistics
            'totalWorkprograms' => Workprogram::count(),
            'pendingWorkprograms' => Workprogram::where('status', 'Submitted')->count(),
            'approvedWorkprograms' => Workprogram::where('status', 'Accepted')->count(),
            
            // Submission Statistics
            'totalSubmissions' => Submission::count(),
            'pendingSubmissions' => Submission::whereIn('status', ['Diajukan', 'Diproses'])->count(),
            'approvedSubmissions' => Submission::where('status', 'Diterima')->count(),
            'totalSubmissionAmount' => Submission::where('status', 'Diterima')->sum('requested_amount'),
            
            // Report Statistics
            'totalReports' => Report::count(),
            'pendingReports' => Report::where('status', 'Diajukan')->count(),
            'approvedReports' => Report::where('status', 'Disetujui')->count(),
            
            // Recent Data
            'recentUsers' => User::with('role')->latest()->take(5)->get(),
            'recentSubmissions' => Submission::with(['majelis', 'submissionType'])->latest()->take(5)->get(),
            'recentWorkprograms' => Workprogram::with('majelis')->latest()->take(5)->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    {{-- Welcome Header --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border border-gray-200 dark:border-zinc-700 shadow-lg">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 dark:text-gray-300">Dashboard Super Admin - Kelola semua aspek sistem eBudget</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Users --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total User</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalUsers }}</p>
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $activeUsers }} aktif</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                Kelola User
                <svg class=" w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Total Majelis --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Majelis</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalMajelis }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Lembaga/Bidang</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.majelis.index') }}" wire:navigate class="mt-4 text-sm text-purple-600 dark:text-purple-400 hover:underline flex items-center gap-1">
                Kelola Majelis
                <svg class=" w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Total Members --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Anggota Majelis</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalMembers }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Keanggotaan</p>
                </div>
                <div class="bg-indigo-100 dark:bg-indigo-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.majelis-member.index') }}" wire:navigate class="mt-4 text-sm text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
                Kelola Anggota
                <svg class=" w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Pengajuan & Laporan --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Program Kerja</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalWorkprograms }}</p>
                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">{{ $pendingWorkprograms }} menunggu</p>
                </div>
                <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('workprogram.index') }}" wire:navigate class="mt-4 text-sm text-yellow-600 dark:text-yellow-400 hover:underline flex items-center gap-1">
                Lihat Program
                <svg class=" w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                Lihat Pengajuan
                <svg class=" w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <p class="text-xs text-green-600 dark:text-green-400 mt-1">{{ $pendingReports }} menunggu</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('report.index') }}" wire:navigate class="mt-4 text-sm text-green-600 dark:text-green-400 hover:underline flex items-center gap-1">
                Lihat Laporan
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Total Dana --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Dana Disetujui</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                        Rp {{ number_format($totalSubmissionAmount, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $approvedSubmissions }} pengajuan</p>
                </div>
                <div class="bg-emerald-100 dark:bg-emerald-900/30 rounded-full p-3">
                    <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                Total dana yang disetujui
            </div>
        </div>
    </div>

    {{-- Secondary Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Program Disetujui</p>
                    <p class="text-3xl font-bold text-blue-900 dark:text-blue-100 mt-2">{{ $approvedWorkprograms }}</p>
                </div>
                <div class="bg-blue-200 dark:bg-blue-800 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-900 dark:text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl p-6 border border-green-200 dark:border-green-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-900 dark:text-green-300">Dana Disetujui</p>
                    <p class="text-3xl font-bold text-green-900 dark:text-green-100 mt-2">{{ $approvedSubmissions }}</p>
                </div>
                <div class="bg-green-200 dark:bg-green-800 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-900 dark:text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition border border-blue-200 dark:border-blue-800">
                <div class="bg-blue-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Tambah User</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Buat user baru</p>
                </div>
            </a>

            <a href="{{ route('admin.majelis.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 rounded-lg transition border border-purple-200 dark:border-purple-800">
                <div class="bg-purple-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Tambah Majelis</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Buat majelis baru</p>
                </div>
            </a>

            <a href="{{ route('admin.submission-type.create') }}" wire:navigate class="flex items-center gap-3 p-4 bg-indigo-50 dark:bg-indigo-900/20 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 rounded-lg transition border border-indigo-200 dark:border-indigo-800">
                <div class="bg-indigo-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Tambah Tipe</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Tipe pengajuan</p>
                </div>
            </a>

            <a href="{{ route('workprogram.index') }}" wire:navigate class="flex items-center gap-3 p-4 bg-yellow-50 dark:bg-yellow-900/20 hover:bg-yellow-100 dark:hover:bg-yellow-900/30 rounded-lg transition border border-yellow-200 dark:border-yellow-800">
                <div class="bg-yellow-600 rounded-lg p-2">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Lihat Program</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Program kerja</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Users --}}
        <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">User Terbaru</h2>
            <div class="space-y-3">
                @forelse($recentUsers as $user)
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ $user->initials() }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->role?->name ?? '-' }}</p>
                            </div>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">Belum ada user</p>
                @endforelse
            </div>
            <a href="{{ route('admin.users.index') }}" wire:navigate class="mt-4 text-sm text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                Lihat Semua User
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
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $submission->majelis->name }}</p>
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
                            Rp {{ number_format($submission->total_amount, 0, ',', '.') }}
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
