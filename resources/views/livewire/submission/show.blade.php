<?php

use Livewire\Volt\Component;
use App\Models\Submission;
use Flux\Flux;

new class extends Component {
    public Submission $submission;

    public function mount($id)
    {
        $this->submission = Submission::with([
            'majelis',
            'submissionType',
            'workprogram',
            'details',
            'approver',
            'rejecter'
        ])->findOrFail($id);
    }

    public function approve()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menyetujui pengajuan', variant: 'danger');
            return;
        }

        if ($this->submission->status !== 'Diajukan' && $this->submission->status !== 'Diproses') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" atau "Diproses" yang dapat disetujui', variant: 'danger');
            return;
        }

        $this->submission->update([
            'status' => 'Diterima',
            'approved_by' => auth()->id(),
            'accepted_at' => now(),
        ]);

        Flux::toast('Pengajuan berhasil disetujui', variant: 'success');
        $this->submission->refresh();
    }

    public function reject()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menolak pengajuan', variant: 'danger');
            return;
        }

        if ($this->submission->status !== 'Diajukan' && $this->submission->status !== 'Diproses') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" atau "Diproses" yang dapat ditolak', variant: 'danger');
            return;
        }

        $this->submission->update([
            'status' => 'Ditolak',
            'rejected_by' => auth()->id(),
            'rejected_at' => now(),
        ]);

        Flux::toast('Pengajuan telah ditolak', variant: 'info');
        $this->submission->refresh();
    }

    public function process()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk memproses pengajuan', variant: 'danger');
            return;
        }

        if ($this->submission->status !== 'Diajukan') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" yang dapat diproses', variant: 'danger');
            return;
        }

        $this->submission->update([
            'status' => 'Diproses',
        ]);

        Flux::toast('Pengajuan sedang diproses', variant: 'info');
        $this->submission->refresh();
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Detail Pengajuan Dana
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- Header dengan status dan tombol aksi -->
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <flux:button size="sm" variant="ghost" icon="arrow-left" wire:navigate href="{{ route('submission.index') }}">
                        Kembali
                    </flux:button>
                    @if($submission->status === 'Diajukan')
                        <flux:badge color="blue" size="lg">{{ $submission->status }}</flux:badge>
                    @elseif($submission->status === 'Diproses')
                        <flux:badge color="yellow" size="lg">{{ $submission->status }}</flux:badge>
                    @elseif($submission->status === 'Diterima')
                        <flux:badge color="green" size="lg">{{ $submission->status }}</flux:badge>
                    @else
                        <flux:badge color="red" size="lg">{{ $submission->status }}</flux:badge>
                    @endif
                </div>

                @if(auth()->user()->hasRole('Pimpinan') || auth()->user()->hasRole('Super Admin'))
                    @if($submission->status === 'Diajukan' || $submission->status === 'Diproses')
                    <div class="flex items-center gap-2">
                        @if($submission->status === 'Diajukan')
                        <flux:modal.trigger name="process-submission">
                            <flux:button size="sm">
                                Proses
                            </flux:button>
                        </flux:modal.trigger>
                        @endif
                        <flux:modal.trigger name="approve-submission">
                            <flux:button size="sm" variant="primary" icon="check">
                                Setujui
                            </flux:button>
                        </flux:modal.trigger>
                        <flux:modal.trigger name="reject-submission">
                            <flux:button size="sm" variant="danger" icon="x-mark">
                                Tolak
                            </flux:button>
                        </flux:modal.trigger>
                    </div>
                    @endif
                @endif
            </div>

            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Informasi Pengajuan -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold">Informasi Pengajuan</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Judul</label>
                                <p class="mt-1 text-base">
                                    {{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Majelis</label>
                                <p class="mt-1 text-base">{{ $submission->majelis->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tipe Pengajuan</label>
                                <p class="mt-1 text-base">{{ $submission->submissionType->name }}</p>
                            </div>
                            @if($submission->workprogram)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Program Kerja</label>
                                <p class="mt-1 text-base">{{ $submission->workprogram->title }}</p>
                            </div>
                            @endif
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Pengajuan</label>
                                <p class="mt-1 text-base">{{ $submission->created_at->format('d F Y H:i') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Total Dana Diminta</label>
                                <p class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400">
                                    Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        @if($submission->description)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Deskripsi</label>
                            <p class="mt-1 whitespace-pre-wrap text-base">{{ $submission->description }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Detail Items -->
                    <div class="mb-8">
                        <h3 class="mb-4 text-lg font-semibold">Detail Item</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                            Nama Item
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                            Satuan
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                            Jumlah
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                            Harga Satuan
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                            Total
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    @foreach($submission->details as $detail)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium">{{ $detail->item_name }}</div>
                                            @if($detail->notes)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $detail->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ $detail->unit ?: '-' }}</td>
                                        <td class="px-6 py-4 text-right text-sm">{{ number_format($detail->quantity, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-right text-sm">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-right text-base font-semibold">
                                            Total:
                                        </td>
                                        <td class="px-6 py-4 text-right text-lg font-bold text-green-600 dark:text-green-400">
                                            Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Status History -->
                    @if($submission->status !== 'Diajukan')
                    <div>
                        <h3 class="mb-4 text-lg font-semibold">Riwayat Status</h3>
                        <div class="space-y-3">
                            @if($submission->accepted_at)
                            <div class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-950">
                                <div class="flex items-start gap-3">
                                    <flux:icon.check-circle class="h-5 w-5 text-green-600 dark:text-green-400" />
                                    <div class="flex-1">
                                        <p class="font-medium text-green-900 dark:text-green-100">Disetujui</p>
                                        <p class="mt-1 text-sm text-green-700 dark:text-green-300">
                                            Oleh: {{ $submission->approver ? $submission->approver->name : 'N/A' }}
                                        </p>
                                        <p class="text-xs text-green-600 dark:text-green-400">
                                            {{ $submission->accepted_at->format('d F Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($submission->rejected_at)
                            <div class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-950">
                                <div class="flex items-start gap-3">
                                    <flux:icon.x-circle class="h-5 w-5 text-red-600 dark:text-red-400" />
                                    <div class="flex-1">
                                        <p class="font-medium text-red-900 dark:text-red-100">Ditolak</p>
                                        <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                                            Oleh: {{ $submission->rejecter ? $submission->rejecter->name : 'N/A' }}
                                        </p>
                                        <p class="text-xs text-red-600 dark:text-red-400">
                                            {{ $submission->rejected_at->format('d F Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Process Modal -->
    <flux:modal name="process-submission" class="space-y-6">
        <div>
            <flux:heading size="lg">Proses Pengajuan Dana</flux:heading>
            <flux:subheading>
                Apakah Anda yakin ingin memproses pengajuan "{{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}"?
            </flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button wire:click="process">Proses Pengajuan</flux:button>
        </div>
    </flux:modal>

    <!-- Approval Modal -->
    <flux:modal name="approve-submission" class="space-y-6">
        <div>
            <flux:heading size="lg">Setujui Pengajuan Dana</flux:heading>
            <flux:subheading>
                Apakah Anda yakin ingin menyetujui pengajuan "{{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}"?
            </flux:subheading>
        </div>

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
            <p class="text-sm text-gray-600 dark:text-gray-400">Total Dana Diminta:</p>
            <p class="text-lg font-bold text-green-600 dark:text-green-400">
                Rp {{ number_format($submission->requested_amount, 0, ',', '.') }}
            </p>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="primary" wire:click="approve">Setujui Pengajuan</flux:button>
        </div>
    </flux:modal>

    <!-- Reject Modal -->
    <flux:modal name="reject-submission" class="space-y-6">
        <div>
            <flux:heading size="lg">Tolak Pengajuan Dana</flux:heading>
            <flux:subheading>
                Apakah Anda yakin ingin menolak pengajuan "{{ $submission->title ?: ($submission->workprogram ? $submission->workprogram->title : 'N/A') }}"?
                Pengajuan yang ditolak dapat direvisi dan diajukan kembali.
            </flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="danger" wire:click="reject">Tolak Pengajuan</flux:button>
        </div>
    </flux:modal>
</div>
