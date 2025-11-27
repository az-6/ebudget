<?php

use Livewire\Volt\Component;
use App\Models\SubmissionType;
use Flux\Flux;

new class extends Component {
    public SubmissionType $submissionType;
    
    public $name = '';
    public $description = '';

    public function mount($id)
    {
        $this->submissionType = SubmissionType::findOrFail($id);
        $this->name = $this->submissionType->name;
        $this->description = $this->submissionType->description;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:150|unique:submission_type,name,' . $this->submissionType->id,
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama tipe harus diisi',
            'name.max' => 'Nama tipe maksimal 150 karakter',
            'name.unique' => 'Nama tipe sudah digunakan',
            'description.max' => 'Deskripsi maksimal 255 karakter',
        ]);

        try {
            $this->submissionType->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);

            Flux::toast('Tipe pengajuan berhasil diperbarui', variant: 'success');
            $this->redirect(route('admin.submission-type.index'), navigate: true);

        } catch (\Exception $e) {
            Flux::toast('Gagal memperbarui tipe pengajuan: ' . $e->getMessage(), variant: 'danger');
        }
    }

    public function with(): array
    {
        $submissionsCount = $this->submissionType->submissions()->count();
        
        return [
            'submissionsCount' => $submissionsCount,
        ];
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Edit Tipe Pengajuan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form wire:submit="save" class="space-y-6">
                        
                        <!-- Usage Info (if being used) -->
                        @if($submissionsCount > 0)
                        <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.exclamation-triangle class="h-5 w-5 text-yellow-600 dark:text-yellow-400" />
                                <div class="text-sm text-yellow-700 dark:text-yellow-300">
                                    <p class="font-medium">Tipe Pengajuan Sedang Digunakan</p>
                                    <p class="mt-1">
                                        Tipe ini digunakan oleh <strong>{{ $submissionsCount }} pengajuan</strong>. 
                                        Perubahan nama akan mempengaruhi tampilan di semua pengajuan yang menggunakan tipe ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Info Card -->
                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                            <div class="flex items-start gap-3">
                                <flux:icon.information-circle class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                <div class="text-sm text-blue-700 dark:text-blue-300">
                                    <p class="font-medium">Tips Edit Tipe Pengajuan:</p>
                                    <ul class="mt-1 list-inside list-disc space-y-1">
                                        <li>Gunakan nama yang jelas dan mudah dipahami</li>
                                        <li>Nama tipe harus unik (tidak boleh duplikat)</li>
                                        <li>Perubahan akan berlaku untuk semua pengajuan yang menggunakan tipe ini</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="space-y-4">
                            <flux:field>
                                <flux:label>
                                    Nama Tipe <span class="text-red-500">*</span>
                                </flux:label>
                                <flux:input 
                                    wire:model="name" 
                                    placeholder="Contoh: Pengajuan Rutin, Insidental, Konsumsi..."
                                />
                                <flux:error name="name" />
                                <flux:description>
                                    Nama tipe pengajuan yang akan muncul di dropdown saat membuat pengajuan dana
                                </flux:description>
                            </flux:field>

                            <flux:field>
                                <flux:label>Deskripsi</flux:label>
                                <flux:textarea 
                                    wire:model="description" 
                                    rows="4" 
                                    placeholder="Jelaskan kapan tipe pengajuan ini digunakan..."
                                />
                                <flux:error name="description" />
                                <flux:description>
                                    Deskripsi opsional untuk menjelaskan penggunaan tipe ini
                                </flux:description>
                            </flux:field>
                        </div>

                        <!-- Stats Box -->
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                            <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Statistik Penggunaan:</p>
                            <div class="flex items-center gap-2">
                                <flux:badge :color="$submissionsCount > 0 ? 'green' : 'gray'" size="lg">
                                    {{ $submissionsCount }} Pengajuan
                                </flux:badge>
                                @if($submissionsCount > 0)
                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                    menggunakan tipe ini
                                </span>
                                @else
                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                    Belum ada pengajuan yang menggunakan tipe ini
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                            <flux:button 
                                variant="ghost" 
                                wire:navigate 
                                href="{{ route('admin.submission-type.index') }}"
                            >
                                Batal
                            </flux:button>
                            <flux:button type="submit" variant="primary" icon="check">
                                Perbarui Tipe
                            </flux:button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
