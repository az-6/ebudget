<?php

use Livewire\Volt\Component;
use App\Models\Report;
use Flux\Flux;

new class extends Component {
    public Report $report;

    public function mount($id)
    {
        $this->report = Report::with([
            'workprogram.majelis',
            'submission',
            'approver'
        ])->findOrFail($id);
    }

    public function approve()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menyetujui laporan', variant: 'danger');
            return;
        }

        if ($this->report->status !== 'Diajukan') {
            Flux::toast('Hanya laporan dengan status "Diajukan" yang dapat disetujui', variant: 'danger');
            return;
        }

        $this->report->update([
            'status' => 'Disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Flux::toast('Laporan berhasil disetujui', variant: 'success');
        $this->report->refresh();
    }

    public function reject()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menolak laporan', variant: 'danger');
            return;
        }

        if ($this->report->status !== 'Diajukan') {
            Flux::toast('Hanya laporan dengan status "Diajukan" yang dapat ditolak', variant: 'danger');
            return;
        }

        $this->report->update([
            'status' => 'Ditolak',
        ]);

        Flux::toast('Laporan telah ditolak', variant: 'info');
        $this->report->refresh();
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Detail Laporan Kegiatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            
            <!-- Header dengan status dan tombol aksi -->
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <flux:button size="sm" variant="ghost" icon="arrow-left" wire:navigate href="{{ route('report.index') }}">
                        Kembali
                    </flux:button>
                    @if($report->status === 'Diajukan')
                        <flux:badge color="blue" size="lg">{{ $report->status }}</flux:badge>
                    @elseif($report->status === 'Disetujui')
                        <flux:badge color="green" size="lg">{{ $report->status }}</flux:badge>
                    @else
                        <flux:badge color="red" size="lg">{{ $report->status }}</flux:badge>
                    @endif
                </div>

                @if(auth()->user()->hasRole('Pimpinan') || auth()->user()->hasRole('Super Admin'))
                    @if($report->status === 'Diajukan')
                    <div class="flex items-center gap-2">
                        <flux:button 
                            size="sm" 
                            variant="primary"
                            icon="check"
                            wire:click="approve"
                            wire:confirm="Setujui laporan ini?"
                        >
                            Setujui
                        </flux:button>
                        <flux:button 
                            size="sm" 
                            variant="danger"
                            icon="x-mark"
                            wire:click="reject"
                            wire:confirm="Tolak laporan ini?"
                        >
                            Tolak
                        </flux:button>
                    </div>
                    @endif
                @endif
            </div>

            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Informasi Program -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold">Informasi Program</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Judul Laporan</label>
                                <p class="mt-1 text-base font-semibold">
                                    {{ $report->title ?: $report->workprogram->title }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Program Kerja</label>
                                <p class="mt-1 text-base">{{ $report->workprogram->title }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Majelis</label>
                                <p class="mt-1 text-base">{{ $report->workprogram->majelis->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Pelaksanaan</label>
                                <p class="mt-1 text-base">
                                    {{ $report->report_date ? $report->report_date->format('d F Y') : '-' }}
                                </p>
                            </div>
                            @if($report->submission)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Pengajuan Dana Terkait</label>
                                <div class="mt-2 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium">{{ $report->submission->title ?: 'Pengajuan Dana' }}</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                Diajukan: {{ $report->submission->created_at->format('d F Y') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Dana Disetujui</p>
                                            <p class="text-lg font-bold text-green-600 dark:text-green-400">
                                                Rp {{ number_format($report->submission->requested_amount, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Dana Terpakai -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold">Penggunaan Dana</h3>
                        <div class="rounded-lg border-2 border-green-200 bg-green-50 p-6 dark:border-green-800 dark:bg-green-950">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-green-800 dark:text-green-300">Total Dana Terpakai</p>
                                    @if($report->submission)
                                    <p class="mt-1 text-xs text-green-600 dark:text-green-400">
                                        {{ number_format(($report->total_used / $report->submission->requested_amount) * 100, 1) }}% 
                                        dari dana yang diajukan
                                    </p>
                                    @endif
                                </div>
                                <p class="text-4xl font-bold text-green-700 dark:text-green-300">
                                    Rp {{ number_format($report->total_used, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            @if($report->submission)
                            <div class="mt-4 pt-4 border-t border-green-300 dark:border-green-700">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-green-700 dark:text-green-400">Sisa Dana</span>
                                    <span class="font-semibold text-green-800 dark:text-green-300">
                                        Rp {{ number_format($report->submission->requested_amount - $report->total_used, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Deskripsi Kegiatan -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold">Deskripsi Kegiatan</h3>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900">
                            <p class="whitespace-pre-wrap text-base leading-relaxed">{{ $report->description }}</p>
                        </div>
                    </div>

                    <!-- Status History -->
                    @if($report->status === 'Disetujui' && $report->approved_at)
                    <div>
                        <h3 class="mb-4 text-lg font-semibold">Riwayat Persetujuan</h3>
                        <div class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.check-circle class="h-5 w-5 text-green-600 dark:text-green-400" />
                                <div class="flex-1">
                                    <p class="font-medium text-green-900 dark:text-green-100">Laporan Disetujui</p>
                                    <p class="mt-1 text-sm text-green-700 dark:text-green-300">
                                        Oleh: {{ $report->approver ? $report->approver->name : 'N/A' }}
                                    </p>
                                    <p class="text-xs text-green-600 dark:text-green-400">
                                        {{ $report->approved_at->format('d F Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @elseif($report->status === 'Ditolak')
                    <div>
                        <h3 class="mb-4 text-lg font-semibold">Status Laporan</h3>
                        <div class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.x-circle class="h-5 w-5 text-red-600 dark:text-red-400" />
                                <div class="flex-1">
                                    <p class="font-medium text-red-900 dark:text-red-100">Laporan Ditolak</p>
                                    <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                                        Silakan perbaiki laporan dan ajukan kembali
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Metadata -->
                    <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                            <span>Dibuat: {{ $report->created_at->format('d F Y H:i') }}</span>
                            @if($report->created_at != $report->updated_at)
                            <span>Diperbarui: {{ $report->updated_at->format('d F Y H:i') }}</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
