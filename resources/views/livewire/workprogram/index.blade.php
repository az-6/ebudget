<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Workprogram;
use App\Models\Majelis;
use App\Models\MajelisMember;
use Flux\Flux;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $majelisFilter = '';

    public function with(): array
    {
        $user = auth()->user();
        $query = Workprogram::with(['majelis', 'details']);

        // Filter berdasarkan role
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            // Hanya bisa lihat program dari majelis mereka
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $query->whereIn('majelis_id', $majelisIds);
        }
        // Super Admin dan Pimpinan bisa lihat semua

        // Filter by search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by status
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        // Filter by majelis
        if ($this->majelisFilter) {
            $query->where('majelis_id', $this->majelisFilter);
        }

        $workprograms = $query->latest()->paginate(10);

        // Get available majelis untuk filter dropdown
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $majelisList = Majelis::whereIn('id', $majelisIds)->orderBy('name')->get();
        } else {
            $majelisList = Majelis::orderBy('name')->get();
        }

        return [
            'workprograms' => $workprograms,
            'majelisList' => $majelisList,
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

    public function updatingMajelisFilter()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $workprogram = Workprogram::find($id);

        if (!$workprogram) {
            Flux::toast('Program kerja tidak ditemukan', variant: 'danger');
            return;
        }

        // Cek permission - hanya bisa delete jika status masih "Draft"
        if ($workprogram->status !== 'Draft') {
            Flux::toast('Hanya program dengan status "Draft" yang dapat dihapus', variant: 'danger');
            return;
        }

        $user = auth()->user();
        // Admin_Majelis dan Ketua_Bidang hanya bisa delete program dari majelis mereka
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($workprogram->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk menghapus program ini', variant: 'danger');
                return;
            }
        }

        $workprogram->delete();
        Flux::toast('Program kerja berhasil dihapus', variant: 'success');
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Program Kerja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Header dengan tombol tambah -->
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Daftar Program Kerja</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Kelola program kerja dan kegiatan majelis
                            </p>
                        </div>
                        @if(auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang'))
                        <flux:button wire:navigate href="{{ route('workprogram.create') }}" icon="plus">
                            Buat Program
                        </flux:button>
                        @endif
                    </div>

                    <!-- Filter dan Search -->
                    <div class="mb-6 grid gap-4 md:grid-cols-3">
                        <flux:input wire:model.live="search" placeholder="Cari judul atau deskripsi..." icon="magnifying-glass" />
                        
                        <flux:select wire:model.live="statusFilter" placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            <option value="Draft">Draft</option>
                            <option value="Submitted">Submitted</option>
                            <option value="Accepted">Accepted</option>
                            <option value="Declined">Declined</option>
                        </flux:select>

                        <flux:select wire:model.live="majelisFilter" placeholder="Semua Majelis">
                            <option value="">Semua Majelis</option>
                            @foreach($majelisList as $majelis)
                                <option value="{{ $majelis->id }}">{{ $majelis->name }}</option>
                            @endforeach
                        </flux:select>
                    </div>

                    <!-- Tabel Program -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Judul Program
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Majelis
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Anggaran
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tanggal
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
                                @forelse($workprograms as $program)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $program->title }}
                                        </div>
                                        @if($program->description)
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ Str::limit($program->description, 50) }}
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $program->majelis->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($program->budget, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $program->implementation_date ? $program->implementation_date->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if($program->status === 'Draft')
                                            <flux:badge color="gray" size="sm">{{ $program->status }}</flux:badge>
                                        @elseif($program->status === 'Submitted')
                                            <flux:badge color="blue" size="sm">{{ $program->status }}</flux:badge>
                                        @elseif($program->status === 'Accepted')
                                            <flux:badge color="green" size="sm">{{ $program->status }}</flux:badge>
                                        @else
                                            <flux:badge color="red" size="sm">{{ $program->status }}</flux:badge>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button size="sm" variant="ghost" icon="eye" wire:navigate href="{{ route('workprogram.show', $program->id) }}" />
                                            
                                            @if(($program->status === 'Draft' || $program->status === 'Declined') && (auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang')))
                                            <flux:button size="sm" variant="ghost" icon="pencil" wire:navigate href="{{ route('workprogram.edit', $program->id) }}" />
                                            
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="trash"
                                                wire:click="delete({{ $program->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus program ini?"
                                            />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <flux:icon.document-text class="h-12 w-12 text-gray-400 dark:text-gray-600" />
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada program kerja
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
                        {{ $workprograms->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
