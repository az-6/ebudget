<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Submission;
use App\Models\Majelis;
use Flux\Flux;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $statusFilter = 'Diajukan'; // Default filter untuk pending approvals
    public $majelisFilter = '';

    public function with(): array
    {
        $query = Submission::with(['majelis', 'submissionType', 'workprogram', 'details']);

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

        // Statistics
        $stats = [
            'pending' => Submission::where('status', 'Diajukan')->count(),
            'processing' => Submission::where('status', 'Diproses')->count(),
            'approved' => Submission::where('status', 'Diterima')->count(),
            'rejected' => Submission::where('status', 'Ditolak')->count(),
        ];

        return [
            'submissions' => $submissions,
            'majelisList' => $majelisList,
            'stats' => $stats,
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

    public function approve($id)
    {
        $submission = Submission::find($id);

        if (!$submission) {
            Flux::toast('Pengajuan tidak ditemukan', variant: 'danger');
            return;
        }

        if ($submission->status !== 'Diajukan' && $submission->status !== 'Diproses') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" atau "Diproses" yang dapat disetujui', variant: 'danger');
            return;
        }

        $submission->update([
            'status' => 'Diterima',
            'approved_by' => auth()->id(),
            'accepted_at' => now(),
        ]);

        Flux::toast('Pengajuan berhasil disetujui', variant: 'success');
    }

    public function reject($id)
    {
        $submission = Submission::find($id);

        if (!$submission) {
            Flux::toast('Pengajuan tidak ditemukan', variant: 'danger');
            return;
        }

        if ($submission->status !== 'Diajukan' && $submission->status !== 'Diproses') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" atau "Diproses" yang dapat ditolak', variant: 'danger');
            return;
        }

        $submission->update([
            'status' => 'Ditolak',
            'rejected_by' => auth()->id(),
            'rejected_at' => now(),
        ]);

        Flux::toast('Pengajuan telah ditolak', variant: 'info');
    }

    public function process($id)
    {
        $submission = Submission::find($id);

        if (!$submission) {
            Flux::toast('Pengajuan tidak ditemukan', variant: 'danger');
            return;
        }

        if ($submission->status !== 'Diajukan') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" yang dapat diproses', variant: 'danger');
            return;
        }

        $submission->update([
            'status' => 'Diproses',
        ]);

        Flux::toast('Pengajuan sedang diproses', variant: 'info');
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Persetujuan Pengajuan Dana
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- Statistics Cards -->
            <div class="mb-6 grid gap-4 md:grid-cols-4">
                <div class="rounded-lg bg-white dark:bg-zinc-800 p-6 shadow-lg border border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Menunggu</p>
                            <h3 class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['pending'] }}</h3>
                        </div>
                        <div class="p-3 bg-blue-50 dark:bg-blue-900/30 rounded-full">
                            <flux:icon.clock class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white dark:bg-zinc-800 p-6 shadow-lg border border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Diproses</p>
                            <h3 class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['processing'] }}</h3>
                        </div>
                        <div class="p-3 bg-yellow-50 dark:bg-yellow-900/30 rounded-full">
                            <flux:icon.arrow-path class="h-6 w-6 text-yellow-600 dark:text-yellow-400" />
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white dark:bg-zinc-800 p-6 shadow-lg border border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Disetujui</p>
                            <h3 class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['approved'] }}</h3>
                        </div>
                        <div class="p-3 bg-green-50 dark:bg-green-900/30 rounded-full">
                            <flux:icon.check-circle class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white dark:bg-zinc-800 p-6 shadow-lg border border-gray-200 dark:border-zinc-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ditolak</p>
                            <h3 class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['rejected'] }}</h3>
                        </div>
                        <div class="p-3 bg-red-50 dark:bg-red-900/30 rounded-full">
                            <flux:icon.x-circle class="h-6 w-6 text-red-600 dark:text-red-400" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Header -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold">Daftar Pengajuan Dana</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Review dan setujui pengajuan dana dari majelis
                        </p>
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
                                    <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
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
                                            Program: {{ Str::limit($submission->workprogram->title, 30) }}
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
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="eye" 
                                                wire:navigate 
                                                href="{{ route('submission.show', $submission->id) }}"
                                                title="Lihat Detail"
                                            />
                                            
                                            @if($submission->status === 'Diajukan')
                                            <flux:button 
                                                size="sm" 
                                                variant="filled"
                                                icon="arrow-path"
                                                wire:click="process({{ $submission->id }})"
                                                wire:confirm="Proses pengajuan ini?"
                                                title="Proses"
                                            />
                                            @endif
                                            
                                            @if($submission->status === 'Diajukan' || $submission->status === 'Diproses')
                                            <flux:button 
                                                size="sm" 
                                                variant="primary"
                                                icon="check"
                                                wire:click="approve({{ $submission->id }})"
                                                wire:confirm="Setujui pengajuan dana sebesar Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}?"
                                                title="Setujui"
                                            />
                                            
                                            <flux:button 
                                                size="sm" 
                                                variant="danger"
                                                icon="x-mark"
                                                wire:click="reject({{ $submission->id }})"
                                                wire:confirm="Tolak pengajuan ini?"
                                                title="Tolak"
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
                                                Tidak ada pengajuan dana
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
