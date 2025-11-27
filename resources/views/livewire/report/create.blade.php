<?php

use Livewire\Volt\Component;
use App\Models\Report;
use App\Models\Workprogram;
use App\Models\Submission;
use App\Models\MajelisMember;
use Flux\Flux;

new class extends Component {
    public $workprogram_id = '';
    public $submission_id = '';
    public $title = '';
    public $description = '';
    public $total_used = 0;
    public $report_date = '';

    public function mount()
    {
        // Set default date to today
        $this->report_date = now()->format('Y-m-d');
    }

    public function with(): array
    {
        $user = auth()->user();
        
        // Get available workprograms (hanya yang sudah accepted)
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            $workprograms = Workprogram::whereIn('majelis_id', $majelisIds)
                ->where('status', 'Accepted')
                ->with('majelis')
                ->orderBy('title')
                ->get();
        } else {
            $workprograms = Workprogram::where('status', 'Accepted')
                ->with('majelis')
                ->orderBy('title')
                ->get();
        }

        // Get submissions untuk workprogram yang dipilih
        $submissions = [];
        if ($this->workprogram_id) {
            $submissions = Submission::where('workprogram_id', $this->workprogram_id)
                ->where('status', 'Diterima')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return [
            'workprograms' => $workprograms,
            'submissions' => $submissions,
        ];
    }

    public function save()
    {
        $this->validate([
            'workprogram_id' => 'required|exists:workprogram,id',
            'submission_id' => 'nullable|exists:submission,id',
            'title' => 'nullable|string|max:200',
            'description' => 'required|string',
            'total_used' => 'required|numeric|min:0',
            'report_date' => 'required|date',
        ], [
            'workprogram_id.required' => 'Program kerja harus dipilih',
            'description.required' => 'Deskripsi laporan harus diisi',
            'total_used.required' => 'Total dana terpakai harus diisi',
            'total_used.min' => 'Total dana tidak boleh negatif',
            'report_date.required' => 'Tanggal laporan harus diisi',
        ]);

        // Cek akses
        $user = auth()->user();
        $workprogram = Workprogram::find($this->workprogram_id);
        
        if ($user->hasRole('Admin_Majelis') || $user->hasRole('Ketua_Bidang')) {
            $majelisIds = MajelisMember::where('user_id', $user->id)->pluck('majelis_id');
            if (!$majelisIds->contains($workprogram->majelis_id)) {
                Flux::toast('Anda tidak memiliki akses untuk program kerja ini', variant: 'danger');
                return;
            }
        }

        try {
            Report::create([
                'workprogram_id' => $this->workprogram_id,
                'submission_id' => $this->submission_id ?: null,
                'title' => $this->title,
                'description' => $this->description,
                'total_used' => $this->total_used,
                'report_date' => $this->report_date,
                'status' => 'Diajukan',
            ]);

            Flux::toast('Laporan berhasil dibuat', variant: 'success');
            $this->redirect(route('report.index'), navigate: true);

        } catch (\Exception $e) {
            Flux::toast('Gagal membuat laporan: ' . $e->getMessage(), variant: 'danger');
        }
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Buat Laporan Kegiatan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form wire:submit="save" class="space-y-6">
                        
                        <!-- Informasi Program -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Informasi Program</h3>
                            
                            <div class="space-y-4">
                                <flux:field>
                                    <flux:label>Program Kerja <span class="text-red-500">*</span></flux:label>
                                    <flux:select wire:model.live="workprogram_id" placeholder="Pilih Program Kerja">
                                        @foreach($workprograms as $program)
                                            <option value="{{ $program->id }}">
                                                {{ $program->title }} - {{ $program->majelis->name }}
                                            </option>
                                        @endforeach
                                    </flux:select>
                                    <flux:description>Pilih program kerja yang akan dilaporkan</flux:description>
                                    <flux:error name="workprogram_id" />
                                </flux:field>

                                @if(count($submissions) > 0)
                                <flux:field>
                                    <flux:label>Pengajuan Dana Terkait (Opsional)</flux:label>
                                    <flux:select wire:model="submission_id" placeholder="Pilih Pengajuan (Opsional)">
                                        @foreach($submissions as $submission)
                                            <option value="{{ $submission->id }}">
                                                {{ $submission->title ?: 'Pengajuan' }} - 
                                                Rp {{ number_format($submission->requested_amount, 0, ',', '.') }} - 
                                                {{ $submission->created_at->format('d/m/Y') }}
                                            </option>
                                        @endforeach
                                    </flux:select>
                                    <flux:description>Hubungkan dengan pengajuan dana yang sudah disetujui</flux:description>
                                    <flux:error name="submission_id" />
                                </flux:field>
                                @endif

                                <flux:field>
                                    <flux:label>Judul Laporan (Opsional)</flux:label>
                                    <flux:input wire:model="title" placeholder="Judul laporan (kosongkan untuk gunakan judul program)" />
                                    <flux:description>Akan otomatis menggunakan judul program kerja jika kosong</flux:description>
                                    <flux:error name="title" />
                                </flux:field>
                            </div>
                        </div>

                        <!-- Detail Laporan -->
                        <div class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
                            <h3 class="mb-4 text-lg font-semibold">Detail Laporan</h3>
                            
                            <div class="space-y-4">
                                <flux:field>
                                    <flux:label>Tanggal Pelaksanaan <span class="text-red-500">*</span></flux:label>
                                    <flux:input type="date" wire:model="report_date" />
                                    <flux:error name="report_date" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Total Dana Terpakai <span class="text-red-500">*</span></flux:label>
                                    <flux:input 
                                        type="number" 
                                        wire:model="total_used" 
                                        min="0" 
                                        step="0.01"
                                        placeholder="0"
                                    />
                                    <flux:description>Masukkan total dana yang digunakan dalam kegiatan</flux:description>
                                    <flux:error name="total_used" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Deskripsi Kegiatan <span class="text-red-500">*</span></flux:label>
                                    <flux:textarea 
                                        wire:model="description" 
                                        rows="8" 
                                        placeholder="Jelaskan detail pelaksanaan kegiatan, hasil yang dicapai, dan penggunaan dana..."
                                    />
                                    <flux:description>Jelaskan secara detail pelaksanaan kegiatan dan penggunaan dana</flux:description>
                                    <flux:error name="description" />
                                </flux:field>
                            </div>
                        </div>

                        <!-- Preview Dana -->
                        @if($total_used > 0)
                        <div class="rounded-lg border-2 border-green-200 bg-green-50 p-6 dark:border-green-800 dark:bg-green-950">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-green-800 dark:text-green-300">Total Dana Terpakai</p>
                                    <p class="mt-1 text-xs text-green-600 dark:text-green-400">Akan dilaporkan ke Pimpinan</p>
                                </div>
                                <p class="text-3xl font-bold text-green-700 dark:text-green-300">
                                    Rp {{ number_format($total_used, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <!-- Info Notice -->
                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.information-circle class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                <div class="text-sm text-blue-700 dark:text-blue-300">
                                    <p class="font-medium">Informasi:</p>
                                    <ul class="mt-1 list-inside list-disc space-y-1">
                                        <li>Laporan akan diajukan dengan status "Diajukan"</li>
                                        <li>Pimpinan akan meninjau dan menyetujui laporan Anda</li>
                                        <li>Pastikan semua informasi yang diisi sudah benar</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                            <flux:button variant="ghost" wire:navigate href="{{ route('report.index') }}">
                                Batal
                            </flux:button>
                            <flux:button type="submit" variant="primary" icon="document-text">
                                Buat Laporan
                            </flux:button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
