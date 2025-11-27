<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Report;
use App\Models\Workprogram;
use App\Models\MajelisMember;
use Flux\Flux;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $workprogramFilter = '';

    public function with(): array
    {
        $user = auth()->user();
        $query = Report::with(['workprogram.majelis', 'submission', 'approver']);

        // Filter berdasarkan role
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            // Hanya bisa lihat laporan dari majelis mereka
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $query->whereHas('workprogram', function($q) use ($majelisIds) {
                $q->whereIn('majelis_id', $majelisIds);
            });
        }
        // Super Admin dan Pimpinan bisa lihat semua

        // Filter by search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhereHas('workprogram', function($wq) {
                      $wq->where('title', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Filter by status
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        // Filter by workprogram
        if ($this->workprogramFilter) {
            $query->where('workprogram_id', $this->workprogramFilter);
        }

        $reports = $query->latest()->paginate(10);

        // Get available workprograms untuk filter dropdown
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $workprograms = Workprogram::whereIn('majelis_id', $majelisIds)->orderBy('title')->get();
        } else {
            $workprograms = Workprogram::orderBy('title')->get();
        }

        return [
            'reports' => $reports,
            'workprograms' => $workprograms,
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingWorkprogramFilter()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $report = Report::find($id);

        if (!$report) {
            Flux::toast('Laporan tidak ditemukan', variant: 'danger');
            return;
        }

        // Cek permission - hanya bisa delete jika status masih "Diajukan"
        if ($report->status !== 'Diajukan') {
            Flux::toast('Hanya laporan dengan status "Diajukan" yang dapat dihapus', variant: 'danger');
            return;
        }

        $user = auth()->user();
        // Admin_Majelis dan Ketua_Bidang hanya bisa delete laporan dari majelis mereka
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($report->workprogram->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk menghapus laporan ini', variant: 'danger');
                return;
            }
        }

        $report->delete();
        Flux::toast('Laporan berhasil dihapus', variant: 'success');
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Laporan Kegiatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Header dengan tombol tambah -->
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Daftar Laporan Kegiatan</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Kelola laporan kegiatan dan penggunaan dana
                            </p>
                        </div>
                        @if(auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang'))
                        <flux:button wire:navigate href="{{ route('report.create') }}" icon="plus">
                            Buat Laporan
                        </flux:button>
                        @endif
                    </div>

                    <!-- Filter dan Search -->
                    <div class="mb-6 grid gap-4 md:grid-cols-3">
                        <flux:input wire:model.live="search" placeholder="Cari judul laporan atau program..." icon="magnifying-glass" />
                        
                        <flux:select wire:model.live="statusFilter" placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            <option value="Diajukan">Diajukan</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                        </flux:select>

                        <flux:select wire:model.live="workprogramFilter" placeholder="Semua Program">
                            <option value="">Semua Program</option>
                            @foreach($workprograms as $program)
                                <option value="{{ $program->id }}">{{ $program->title }}</option>
                            @endforeach
                        </flux:select>
                    </div>

                    <!-- Tabel Laporan -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Judul Laporan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Program Kerja
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Majelis
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Dana Terpakai
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tanggal Laporan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                @forelse($reports as $report)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $report->title ?: $report->workprogram->title }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ Str::limit($report->workprogram->title, 40) }}
                                        </div>
                                        @if($report->submission)
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Pengajuan: Rp {{ number_format($report->submission->requested_amount, 0, ',', '.') }}
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $report->workprogram->majelis->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($report->total_used, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $report->report_date ? $report->report_date->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if($report->status === 'Diajukan')
                                            <flux:badge color="blue" size="sm">{{ $report->status }}</flux:badge>
                                        @elseif($report->status === 'Disetujui')
                                            <flux:badge color="green" size="sm">{{ $report->status }}</flux:badge>
                                        @else
                                            <flux:badge color="red" size="sm">{{ $report->status }}</flux:badge>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button size="sm" variant="ghost" icon="eye" wire:navigate href="{{ route('report.show', $report->id) }}" />
                                            
                                            @if($report->status === 'Diajukan' && (auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang')))
                                            <flux:button size="sm" variant="ghost" icon="pencil" wire:navigate href="{{ route('report.edit', $report->id) }}" />
                                            
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="trash"
                                                wire:click="delete({{ $report->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus laporan ini?"
                                            />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <flux:icon.document-text class="h-12 w-12 text-gray-400 dark:text-gray-600" />
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada laporan kegiatan
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $reports->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
