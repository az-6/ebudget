<?php

use Livewire\Volt\Component;
use App\Models\Workprogram;
use App\Models\WorkprogramDetail;
use App\Models\Majelis;
use App\Models\MajelisMember;
use Flux\Flux;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public $majelis_id = '';
    public $title = '';
    public $description = '';
    public $implementation_date = '';
    
    // Detail items
    public $items = [];
    public $newItem = [
        'item_name' => '',
        'unit' => '',
        'quantity' => 1,
        'unit_price' => 0,
        'notes' => '',
    ];

    public function mount()
    {
        // Jika user adalah Admin_Majelis atau Ketua_Bidang, set majelis otomatis jika hanya 1
        $user = auth()->user();
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if ($majelisIds->count() === 1) {
                $this->majelis_id = $majelisIds->first();
            }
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

        return [
            'majelisList' => $majelisList,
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

    public function getTotalBudget()
    {
        return collect($this->items)->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });
    }

    public function saveDraft()
    {
        $this->saveProgram('Draft');
    }

    public function saveAndSubmit()
    {
        $this->saveProgram('Submitted');
    }

    private function saveProgram($status)
    {
        $this->validate([
            'majelis_id' => 'required|exists:majelis,id',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'implementation_date' => 'required|date',
            'items' => 'required|array|min:1',
        ], [
            'majelis_id.required' => 'Majelis harus dipilih',
            'title.required' => 'Judul program harus diisi',
            'description.required' => 'Deskripsi program harus diisi',
            'implementation_date.required' => 'Tanggal pelaksanaan harus diisi',
            'items.required' => 'Minimal harus ada 1 item anggaran',
            'items.min' => 'Minimal harus ada 1 item anggaran',
        ]);

        // Cek akses
        $user = auth()->user();
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($this->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk majelis ini', variant: 'danger');
                return;
            }
        }

        try {
            DB::beginTransaction();

            // Create workprogram
            $workprogram = Workprogram::create([
                'majelis_id' => $this->majelis_id,
                'title' => $this->title,
                'description' => $this->description,
                'budget' => $this->getTotalBudget(),
                'implementation_date' => $this->implementation_date,
                'status' => $status,
            ]);

            // Create workprogram details
            foreach ($this->items as $item) {
                WorkprogramDetail::create([
                    'workprogram_id' => $workprogram->id,
                    'item_name' => $item['item_name'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'notes' => $item['notes'],
                ]);
            }

            DB::commit();

            $message = $status === 'Draft' 
                ? 'Program berhasil disimpan sebagai draft' 
                : 'Program berhasil diajukan';
            
            Flux::toast($message, variant: 'success');
            $this->redirect(route('workprogram.index'), navigate: true);

        } catch (\Exception $e) {
            DB::rollBack();
            Flux::toast('Gagal membuat program: ' . $e->getMessage(), variant: 'danger');
        }
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Buat Program Kerja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form wire:submit="saveAndSubmit" class="space-y-6">
                        
                        <!-- Informasi Program -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Informasi Program</h3>
                            
                            <div class="space-y-4">
                                <flux:field>
                                    <flux:label>Majelis <span class="text-red-500">*</span></flux:label>
                                    <flux:select wire:model="majelis_id" placeholder="Pilih Majelis">
                                        @foreach($majelisList as $majelis)
                                            <option value="{{ $majelis->id }}">{{ $majelis->name }}</option>
                                        @endforeach
                                    </flux:select>
                                    <flux:error name="majelis_id" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Judul Program <span class="text-red-500">*</span></flux:label>
                                    <flux:input wire:model="title" placeholder="Contoh: Kajian Bulanan Ramadhan" />
                                    <flux:error name="title" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Deskripsi Program <span class="text-red-500">*</span></flux:label>
                                    <flux:textarea 
                                        wire:model="description" 
                                        rows="4" 
                                        placeholder="Jelaskan tujuan, target, dan rencana pelaksanaan program..."
                                    />
                                    <flux:error name="description" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Tanggal Rencana Pelaksanaan <span class="text-red-500">*</span></flux:label>
                                    <flux:input type="date" wire:model="implementation_date" />
                                    <flux:error name="implementation_date" />
                                </flux:field>
                            </div>
                        </div>

                        <!-- Rincian Anggaran -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Rincian Anggaran <span class="text-red-500">*</span></h3>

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
                                                Total Anggaran:
                                            </td>
                                            <td class="px-4 py-3 text-right text-base font-bold text-green-600 dark:text-green-400">
                                                Rp {{ number_format($this->getTotalBudget(), 0, ',', '.') }}
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @else
                            <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                                <flux:icon.document-text class="mx-auto h-12 w-12" />
                                <p class="mt-2 text-sm">Belum ada item anggaran. Tambahkan item menggunakan form di atas.</p>
                            </div>
                            @endif
                            <flux:error name="items" />
                        </div>

                        <!-- Info Notice -->
                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.information-circle class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                <div class="text-sm text-blue-700 dark:text-blue-300">
                                    <p class="font-medium">Informasi:</p>
                                    <ul class="mt-1 list-inside list-disc space-y-1">
                                        <li><strong>Simpan Draft:</strong> Program disimpan untuk dilanjutkan nanti</li>
                                        <li><strong>Ajukan Program:</strong> Program diajukan untuk persetujuan Pimpinan</li>
                                        <li>Program yang sudah diajukan tidak dapat diedit sampai mendapat feedback</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                            <flux:button variant="ghost" wire:navigate href="{{ route('workprogram.index') }}">
                                Batal
                            </flux:button>
                            <div class="flex items-center gap-2">
                                <flux:button 
                                    type="button" 
                                    variant="subtle"
                                    wire:click="saveDraft"
                                    icon="document"
                                >
                                    Simpan Draft
                                </flux:button>
                                <flux:button type="submit" variant="primary" icon="paper-airplane">
                                    Ajukan Program
                                </flux:button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
