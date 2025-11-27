<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Submission;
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
        $query = Submission::with(['majelis', 'submissionType', 'workprogram', 'details']);

        // Filter berdasarkan role
        if ($user->hasRole('Admin_Majelis')) {
            // Admin_Majelis hanya bisa lihat pengajuan dari majelis mereka
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $query->whereIn('majelis_id', $majelisIds);
        } elseif ($user->hasRole('Ketua_Bidang')) {
            // Ketua_Bidang bisa lihat pengajuan dari majelis yang mereka pimpin
            $majelisIds = MajelisMember::where('user_id', $user->id)
                ->where('position', 'Ketua')
                ->pluck('majelis_id');
            $query->whereIn('majelis_id', $majelisIds);
        }
        // Super Admin dan Pimpinan bisa lihat semua

        // Filter by search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhereHas('majelis', function($mq) {
                      $mq->where('name', 'like', '%' . $this->search . '%');
                  });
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

        $submissions = $query->latest()->paginate(10);

        // Get available majelis untuk filter dropdown
        $majelisList = Majelis::orderBy('name')->get();

        return [
            'submissions' => $submissions,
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
        $submission = Submission::find($id);

        if (!$submission) {
            Flux::toast('Pengajuan tidak ditemukan', variant: 'danger');
            return;
        }

        // Cek permission - hanya bisa delete jika status masih "Diajukan"
        if ($submission->status !== 'Diajukan') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" yang dapat dihapus', variant: 'danger');
            return;
        }

        $user = auth()->user();
        // Admin_Majelis dan Ketua_Bidang hanya bisa delete pengajuan dari majelis mereka
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($submission->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk menghapus pengajuan ini', variant: 'danger');
                return;
            }
        }

        $submission->delete();
        Flux::toast('Pengajuan berhasil dihapus', variant: 'success');
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Pengajuan Dana
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Header dengan tombol tambah -->
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Daftar Pengajuan Dana</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Kelola pengajuan dana majelis
                            </p>
                        </div>
                        @if(auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang'))
                        <flux:button wire:navigate href="{{ route('submission.create') }}" icon="plus">
                            Buat Pengajuan
                        </flux:button>
                        @endif
                    </div>

                    <!-- Filter dan Search -->
                    <div class="mb-6 grid gap-4 md:grid-cols-3">
                        <flux:input wire:model.live="search" placeholder="Cari judul atau majelis..." icon="magnifying-glass" />
                        
                        <flux:select wire:model.live="statusFilter" placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            <option value="Diajukan">Diajukan</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Ditolak">Ditolak</option>
                        </flux:select>

                        <flux:select wire:model.live="majelisFilter" placeholder="Semua Majelis">
                            <option value="">Semua Majelis</option>
                            @foreach($majelisList as $majelis)
                                <option value="{{ $majelis->id }}">{{ $majelis->name }}</option>
                            @endforeach
                        </flux:select>
                    </div>

                    <!-- Tabel Pengajuan -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Judul
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Majelis
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Jumlah Dana
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Tanggal
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                @forelse($submissions as $submission)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}
                                        </div>
                                        @if($submission->workprogram)
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Program: {{ $submission->workprogram->title }}
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $submission->majelis->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $submission->submissionType->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if($submission->status === 'Diajukan')
                                            <flux:badge color="blue" size="sm">{{ $submission->status }}</flux:badge>
                                        @elseif($submission->status === 'Diproses')
                                            <flux:badge color="yellow" size="sm">{{ $submission->status }}</flux:badge>
                                        @elseif($submission->status === 'Diterima')
                                            <flux:badge color="green" size="sm">{{ $submission->status }}</flux:badge>
                                        @else
                                            <flux:badge color="red" size="sm">{{ $submission->status }}</flux:badge>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $submission->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button size="sm" variant="ghost" icon="eye" wire:navigate href="{{ route('submission.show', $submission->id) }}" />
                                            
                                            @if($submission->status === 'Diajukan' && (auth()->user()->hasRole('Admin_Majelis') || auth()->user()->hasRole('Ketua_Bidang')))
                                            <flux:button size="sm" variant="ghost" icon="pencil" wire:navigate href="{{ route('submission.edit', $submission->id) }}" />
                                            
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="trash"
                                                wire:click="delete({{ $submission->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus pengajuan ini?"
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
                                                Belum ada pengajuan dana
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
                        {{ $submissions->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
