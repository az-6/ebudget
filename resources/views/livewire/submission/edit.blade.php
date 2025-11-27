<?php

use Livewire\Volt\Component;
use App\Models\Submission;
use App\Models\SubmissionDetail;
use App\Models\Majelis;
use App\Models\MajelisMember;
use App\Models\SubmissionType;
use App\Models\Workprogram;
use Flux\Flux;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public Submission $submission;
    public $majelis_id;
    public $submission_type_id;
    public $workprogram_id;
    public $title;
    public $description;
    
    // Detail items
    public $items = [];
    public $newItem = [
        'item_name' => '',
        'unit' => '',
        'quantity' => 1,
        'unit_price' => 0,
        'notes' => '',
    ];

    public function mount($id)
    {
        $this->submission = Submission::with(['details', 'majelis'])->findOrFail($id);

        // Cek apakah masih bisa diedit (status Diajukan)
        if ($this->submission->status !== 'Diajukan') {
            Flux::toast('Hanya pengajuan dengan status "Diajukan" yang dapat diedit', variant: 'danger');
            $this->redirect(route('submission.index'), navigate: true);
            return;
        }

        // Cek akses
        $user = auth()->user();
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($this->submission->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk mengedit pengajuan ini', variant: 'danger');
                $this->redirect(route('submission.index'), navigate: true);
                return;
            }
        }

        // Load data
        $this->majelis_id = $this->submission->majelis_id;
        $this->submission_type_id = $this->submission->submission_type_id;
        $this->workprogram_id = $this->submission->workprogram_id;
        $this->title = $this->submission->title;
        $this->description = $this->submission->description;

        // Load existing items
        foreach ($this->submission->details as $detail) {
            $this->items[] = [
                'item_name' => $detail->item_name,
                'unit' => $detail->unit,
                'quantity' => $detail->quantity,
                'unit_price' => $detail->unit_price,
                'notes' => $detail->notes,
            ];
        }
    }

    public function with(): array
    {
        $user = auth()->user();
        
        // Get available majelis
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisList = Majelis::whereIn('id', MajelisMember::where('user_id', $user->id)->pluck('majelis_id'))
                ->orderBy('name')->get();
        } else {
            $majelisList = Majelis::orderBy('name')->get();
        }

        // Get submission types
        $submissionTypes = SubmissionType::orderBy('name')->get();

        // Get workprograms untuk majelis yang dipilih
        $workprograms = [];
        if ($this->majelis_id) {
            $workprograms = Workprogram::where('majelis_id', $this->majelis_id)
                ->where('status', 'Accepted')
                ->orderBy('title')
                ->get();
        }

        return [
            'majelisList' => $majelisList,
            'submissionTypes' => $submissionTypes,
            'workprograms' => $workprograms,
        ];
    }

    public function addItem()
    {
        $this->validate([
            'newItem.item_name' => 'required|string|max:200',
            'newItem.unit' => 'nullable|string|max:50',
            'newItem.quantity' => 'required|integer|min:1',
            'newItem.unit_price' => 'required|numeric|min:0',
        ], [
            'newItem.item_name.required' => 'Nama item harus diisi',
            'newItem.quantity.required' => 'Jumlah harus diisi',
            'newItem.quantity.min' => 'Jumlah minimal 1',
            'newItem.unit_price.required' => 'Harga satuan harus diisi',
            'newItem.unit_price.min' => 'Harga satuan tidak boleh negatif',
        ]);

        $this->items[] = $this->newItem;
        
        // Reset form
        $this->newItem = [
            'item_name' => '',
            'unit' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'notes' => '',
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items); // Re-index array
    }

    public function getTotalAmount()
    {
        return collect($this->items)->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });
    }

    public function save()
    {
        $this->validate([
            'majelis_id' => 'required|exists:majelis,id',
            'submission_type_id' => 'required|exists:submission_type,id',
            'workprogram_id' => 'nullable|exists:workprogram,id',
            'title' => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
        ], [
            'majelis_id.required' => 'Majelis harus dipilih',
            'submission_type_id.required' => 'Tipe pengajuan harus dipilih',
            'items.required' => 'Minimal harus ada 1 item',
            'items.min' => 'Minimal harus ada 1 item',
        ]);

        try {
            DB::beginTransaction();

            // Update submission
            $this->submission->update([
                'majelis_id' => $this->majelis_id,
                'submission_type_id' => $this->submission_type_id,
                'workprogram_id' => $this->workprogram_id ?: null,
                'title' => $this->title,
                'description' => $this->description,
                'requested_amount' => $this->getTotalAmount(),
            ]);

            // Delete old details
            $this->submission->details()->delete();

            // Create new details
            foreach ($this->items as $item) {
                SubmissionDetail::create([
                    'submission_id' => $this->submission->id,
                    'item_name' => $item['item_name'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'notes' => $item['notes'],
                ]);
            }

            DB::commit();

            Flux::toast('Pengajuan berhasil diperbarui', variant: 'success');
            $this->redirect(route('submission.show', $this->submission->id), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            Flux::toast('Gagal memperbarui pengajuan: ' . $e->getMessage(), variant: 'danger');
        }
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Edit Pengajuan Dana
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form wire:submit="save" class="space-y-6">
                        
                        <!-- Informasi Pengajuan -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Informasi Pengajuan</h3>
                            
                            <div class="grid gap-6 md:grid-cols-2">
                                <flux:field>
                                    <flux:label>Majelis <span class="text-red-500">*</span></flux:label>
                                    <flux:select wire:model.live="majelis_id" placeholder="Pilih Majelis">
                                        @foreach($majelisList as $majelis)
                                            <option value="{{ $majelis->id }}">{{ $majelis->name }}</option>
                                        @endforeach
                                    </flux:select>
                                    <flux:error name="majelis_id" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Tipe Pengajuan <span class="text-red-500">*</span></flux:label>
                                    <flux:select wire:model="submission_type_id" placeholder="Pilih Tipe">
                                        @foreach($submissionTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </flux:select>
                                    <flux:error name="submission_type_id" />
                                </flux:field>
                            </div>

                            <div class="mt-4">
                                <flux:field>
                                    <flux:label>Program Kerja (Opsional)</flux:label>
                                    <flux:select wire:model="workprogram_id" placeholder="Pilih Program Kerja">
                                        @foreach($workprograms as $program)
                                            <option value="{{ $program->id }}">{{ $program->title }}</option>
                                        @endforeach
                                    </flux:select>
                                    <flux:description>Kosongkan jika tidak terkait program kerja</flux:description>
                                    <flux:error name="workprogram_id" />
                                </flux:field>
                            </div>

                            <div class="mt-4">
                                <flux:field>
                                    <flux:label>Judul (Opsional)</flux:label>
                                    <flux:input wire:model="title" placeholder="Judul pengajuan" />
                                    <flux:description>Akan otomatis menggunakan judul program kerja jika kosong</flux:description>
                                    <flux:error name="title" />
                                </flux:field>
                            </div>

                            <div class="mt-4">
                                <flux:field>
                                    <flux:label>Deskripsi</flux:label>
                                    <flux:textarea wire:model="description" rows="3" placeholder="Deskripsi pengajuan" />
                                    <flux:error name="description" />
                                </flux:field>
                            </div>
                        </div>

                        <!-- Item Details -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Detail Item <span class="text-red-500">*</span></h3>

                            <!-- Form tambah item -->
                            <div class="mb-6 rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                                <div class="grid gap-4 md:grid-cols-5">
                                    <div class="md:col-span-2">
                                        <flux:field>
                                            <flux:label>Nama Item</flux:label>
                                            <flux:input wire:model="newItem.item_name" placeholder="Nama item" />
                                            <flux:error name="newItem.item_name" />
                                        </flux:field>
                                    </div>
                                    <div>
                                        <flux:field>
                                            <flux:label>Satuan</flux:label>
                                            <flux:input wire:model="newItem.unit" placeholder="pcs, unit, dll" />
                                            <flux:error name="newItem.unit" />
                                        </flux:field>
                                    </div>
                                    <div>
                                        <flux:field>
                                            <flux:label>Jumlah</flux:label>
                                            <flux:input type="number" wire:model="newItem.quantity" min="1" />
                                            <flux:error name="newItem.quantity" />
                                        </flux:field>
                                    </div>
                                    <div>
                                        <flux:field>
                                            <flux:label>Harga Satuan</flux:label>
                                            <flux:input type="number" wire:model="newItem.unit_price" min="0" step="0.01" />
                                            <flux:error name="newItem.unit_price" />
                                        </flux:field>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <flux:field>
                                        <flux:label>Catatan</flux:label>
                                        <flux:input wire:model="newItem.notes" placeholder="Catatan tambahan" />
                                    </flux:field>
                                </div>
                                <div class="mt-4">
                                    <flux:button type="button" wire:click="addItem" icon="plus" size="sm">
                                        Tambah Item
                                    </flux:button>
                                </div>
                            </div>

                            <!-- List items -->
                            @if(count($items) > 0)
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
                                            <th class="px-4 py-3 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        @foreach($items as $index => $item)
                                        <tr>
                                            <td class="px-4 py-3 text-sm">
                                                {{ $item['item_name'] }}
                                                @if($item['notes'])
                                                <div class="text-xs text-gray-500">{{ $item['notes'] }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm">{{ $item['unit'] ?: '-' }}</td>
                                            <td class="px-4 py-3 text-right text-sm">{{ number_format($item['quantity'], 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-medium">
                                                Rp {{ number_format($item['quantity'] * $item['unit_price'], 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <flux:button 
                                                    type="button"
                                                    size="sm" 
                                                    variant="ghost" 
                                                    icon="trash"
                                                    wire:click="removeItem({{ $index }})"
                                                />
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-50 dark:bg-gray-900">
                                        <tr>
                                            <td colspan="4" class="px-4 py-3 text-right text-sm font-semibold">
                                                Total Pengajuan:
                                            </td>
                                            <td class="px-4 py-3 text-right text-base font-bold text-green-600 dark:text-green-400">
                                                Rp {{ number_format($this->getTotalAmount(), 0, ',', '.') }}
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @else
                            <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                                <flux:icon.document-text class="mx-auto h-12 w-12" />
                                <p class="mt-2 text-sm">Belum ada item. Tambahkan item menggunakan form di atas.</p>
                            </div>
                            @endif
                            <flux:error name="items" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                            <flux:button variant="ghost" wire:navigate href="{{ route('submission.show', $submission->id) }}">
                                Batal
                            </flux:button>
                            <flux:button type="submit" variant="primary" icon="check">
                                Simpan Perubahan
                            </flux:button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
