<?php

use Livewire\Volt\Component;
use App\Models\Workprogram;
use Flux\Flux;

new class extends Component {
    public Workprogram $workprogram;

    public function mount($id)
    {
        $this->workprogram = Workprogram::with(['majelis', 'details', 'submissions', 'reports'])
            ->findOrFail($id);

        // Check access
        $user = auth()->user();
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = \App\Models\MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($this->workprogram->majelis_id)) {
                abort(403, 'Anda tidak memiliki akses untuk melihat program ini');
            }
        }
    }

    public function approve()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menyetujui program', variant: 'danger');
            return;
        }

        if ($this->workprogram->status !== 'Submitted') {
            Flux::toast('Program hanya dapat disetujui jika berstatus Diajukan', variant: 'warning');
            return;
        }

        $this->workprogram->update([
            'status' => 'Accepted',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        Flux::toast('Program berhasil disetujui', variant: 'success');
        $this->redirect(route('workprogram.index'), navigate: true);
    }

    public function decline()
    {
        if (!auth()->user()->hasRole('Pimpinan') && !auth()->user()->hasRole('Super Admin')) {
            Flux::toast('Anda tidak memiliki akses untuk menolak program', variant: 'danger');
            return;
        }

        if ($this->workprogram->status !== 'Submitted') {
            Flux::toast('Program hanya dapat ditolak jika berstatus Diajukan', variant: 'warning');
            return;
        }

        $this->workprogram->update([
            'status' => 'Declined',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        Flux::toast('Program ditolak. Program dapat direvisi dan diajukan kembali', variant: 'warning');
        $this->redirect(route('workprogram.index'), navigate: true);
    }

    public function with(): array
    {
        return [
            'canApprove' => (auth()->user()->hasRole('Pimpinan') || auth()->user()->hasRole('Super Admin')) 
                && $this->workprogram->status === 'Submitted',
        ];
    }
}; ?>

<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Detail Program Kerja
            </h2>
            <div class="flex items-center gap-2">
                @if($workprogram->status === 'Draft' || $workprogram->status === 'Declined')
                <flux:button 
                    variant="primary" 
                    icon="pencil" 
                    wire:navigate 
                    href="{{ route('workprogram.edit', $workprogram->id) }}"
                >
                    Edit
                </flux:button>
                @endif
                <flux:button variant="ghost" icon="arrow-left" wire:navigate href="{{ route('workprogram.index') }}">
                    Kembali
                </flux:button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <!-- Status and Approval Section -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Status Program
                            </h3>
                            <div class="mt-2 flex items-center gap-3">
                                @if($workprogram->status === 'Draft')
                                <flux:badge color="gray" size="lg">Draft</flux:badge>
                                @elseif($workprogram->status === 'Submitted')
                                <flux:badge color="blue" size="lg">Diajukan</flux:badge>
                                @elseif($workprogram->status === 'Accepted')
                                <flux:badge color="green" size="lg">Disetujui</flux:badge>
                                @elseif($workprogram->status === 'Declined')
                                <flux:badge color="red" size="lg">Ditolak</flux:badge>
                                @endif

                                @if($workprogram->approved_at)
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $workprogram->status === 'Accepted' ? 'Disetujui' : 'Ditolak' }} pada 
                                    {{ \Carbon\Carbon::parse($workprogram->approved_at)->format('d M Y H:i') }}
                                </span>
                                @endif
                            </div>
                        </div>

                        @if($canApprove)
                        <div class="flex items-center gap-2">
                            <flux:modal.trigger name="approve-program">
                                <flux:button variant="primary" icon="check-circle" size="sm">
                                    Setujui
                                </flux:button>
                            </flux:modal.trigger>
                            <flux:modal.trigger name="decline-program">
                                <flux:button variant="danger" icon="x-circle" size="sm">
                                    Tolak
                                </flux:button>
                            </flux:modal.trigger>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Program Info -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">
                        Informasi Program
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Majelis</label>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">{{ $workprogram->majelis->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul Program</label>
                            <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ $workprogram->title }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                            <p class="mt-1 whitespace-pre-line text-base text-gray-900 dark:text-gray-100">{{ $workprogram->description }}</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Anggaran</label>
                                <p class="mt-1 text-xl font-bold text-green-600 dark:text-green-400">
                                    Rp {{ number_format($workprogram->budget, 0, ',', '.') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Pelaksanaan</label>
                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ \Carbon\Carbon::parse($workprogram->implementation_date)->format('d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Budget Details -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">
                        Rincian Anggaran
                    </h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                        Nama Item
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                        Satuan
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                        Jumlah
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                        Harga Satuan
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                        Total
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                @forelse($workprogram->details as $detail)
                                <tr>
                                    <td class="px-4 py-3 text-sm">
                                        {{ $detail->item_name }}
                                        @if($detail->notes)
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $detail->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">{{ $detail->unit ?: '-' }}</td>
                                    <td class="px-4 py-3 text-right text-sm">{{ number_format($detail->quantity, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right text-sm font-medium">
                                        Rp {{ number_format($detail->quantity * $detail->unit_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Tidak ada rincian anggaran
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($workprogram->details->count() > 0)
                            <tfoot class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right text-sm font-semibold">
                                        Total:
                                    </td>
                                    <td class="px-4 py-3 text-right text-base font-bold text-green-600 dark:text-green-400">
                                        Rp {{ number_format($workprogram->budget, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <!-- Related Documents -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Submissions -->
                <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">
                            Pengajuan Dana Terkait
                        </h3>
                        @if($workprogram->submissions->count() > 0)
                        <div class="space-y-2">
                            @foreach($workprogram->submissions as $submission)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $submission->title }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Rp {{ number_format($submission->total_amount, 0, ',', '.') }}
                                    </p>
                                </div>
                                <flux:button 
                                    size="sm" 
                                    variant="ghost" 
                                    icon="eye"
                                    wire:navigate 
                                    href="{{ route('submission.show', $submission->id) }}"
                                />
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada pengajuan dana</p>
                        @endif
                    </div>
                </div>

                <!-- Reports -->
                <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-gray-100">
                            Laporan Kegiatan Terkait
                        </h3>
                        @if($workprogram->reports->count() > 0)
                        <div class="space-y-2">
                            @foreach($workprogram->reports as $report)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $report->title }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Dana Terpakai: Rp {{ number_format($report->dana_terpakai, 0, ',', '.') }}
                                    </p>
                                </div>
                                <flux:button 
                                    size="sm" 
                                    variant="ghost" 
                                    icon="eye"
                                    wire:navigate 
                                    href="{{ route('report.show', $report->id) }}"
                                />
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada laporan kegiatan</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Approval Modal -->
    <flux:modal name="approve-program" class="space-y-6">
        <div>
            <flux:heading size="lg">Setujui Program Kerja</flux:heading>
            <flux:subheading>Apakah Anda yakin ingin menyetujui program "{{ $workprogram->title }}"?</flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="primary" wire:click="approve">Setujui Program</flux:button>
        </div>
    </flux:modal>

    <!-- Decline Modal -->
    <flux:modal name="decline-program" class="space-y-6">
        <div>
            <flux:heading size="lg">Tolak Program Kerja</flux:heading>
            <flux:subheading>
                Apakah Anda yakin ingin menolak program "{{ $workprogram->title }}"?
                Program yang ditolak dapat direvisi dan diajukan kembali.
            </flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="danger" wire:click="decline">Tolak Program</flux:button>
        </div>
    </flux:modal>
</div>
