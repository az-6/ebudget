<?php

use Livewire\Volt\Component;
use App\Models\SubmissionType;
use Livewire\WithPagination;
use Flux\Flux;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $deleteId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $submissionType = SubmissionType::find($id);
        
        // Check if submission type is being used
        if ($submissionType && $submissionType->submissions()->count() > 0) {
            Flux::toast('Tipe pengajuan tidak dapat dihapus karena masih digunakan', variant: 'danger');
            return;
        }

        $this->deleteId = $id;
    }

    public function delete()
    {
        if (!$this->deleteId) {
            return;
        }

        $submissionType = SubmissionType::find($this->deleteId);
        
        if (!$submissionType) {
            Flux::toast('Tipe pengajuan tidak ditemukan', variant: 'danger');
            return;
        }

        // Double check if not being used
        if ($submissionType->submissions()->count() > 0) {
            Flux::toast('Tipe pengajuan tidak dapat dihapus karena masih digunakan', variant: 'danger');
            return;
        }

        $submissionType->delete();
        
        Flux::toast('Tipe pengajuan berhasil dihapus', variant: 'success');
        $this->deleteId = null;
    }

    public function with(): array
    {
        $query = SubmissionType::withCount('submissions');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        $submissionTypes = $query->orderBy('name')->paginate(10);

        return [
            'submissionTypes' => $submissionTypes,
        ];
    }
}; ?>

<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Tipe Pengajuan Dana
            </h2>
            <flux:button icon="plus" wire:navigate href="{{ route('admin.submission-type.create') }}">
                Tambah Tipe
            </flux:button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Search Bar -->
                    <div class="mb-6">
                        <flux:input 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Cari tipe pengajuan..."
                            icon="magnifying-glass"
                        />
                    </div>

                    <!-- Info Card -->
                    <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950">
                        <div class="flex items-start gap-3">
                            <flux:icon.information-circle class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                            <div class="text-sm text-blue-700 dark:text-blue-300">
                                <p class="font-medium">Informasi Tipe Pengajuan:</p>
                                <ul class="mt-1 list-inside list-disc space-y-1">
                                    <li>Tipe pengajuan digunakan untuk mengkategorikan pengajuan dana</li>
                                    <li>Tipe yang sudah digunakan tidak dapat dihapus</li>
                                    <li>Contoh: Pengajuan Rutin, Insidental, Konsumsi, Transport, dll</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    @if($submissionTypes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Nama Tipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Deskripsi
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Jumlah Pengajuan
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                @foreach($submissionTypes as $type)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $type->name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-700 dark:text-gray-300">
                                            {{ $type->description ?: '-' }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <flux:badge 
                                            :color="$type->submissions_count > 0 ? 'green' : 'gray'"
                                            size="sm"
                                        >
                                            {{ $type->submissions_count }} pengajuan
                                        </flux:badge>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="pencil"
                                                wire:navigate 
                                                href="{{ route('admin.submission-type.edit', $type->id) }}"
                                            />
                                            @if($type->submissions_count === 0)
                                            <flux:modal.trigger name="delete-{{ $type->id }}">
                                                <flux:button 
                                                    size="sm" 
                                                    variant="ghost" 
                                                    icon="trash"
                                                    wire:click="confirmDelete({{ $type->id }})"
                                                />
                                            </flux:modal.trigger>
                                            @else
                                            <flux:button 
                                                size="sm" 
                                                variant="ghost" 
                                                icon="trash"
                                                disabled
                                                title="Tidak dapat dihapus karena masih digunakan"
                                            />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $submissionTypes->links() }}
                    </div>
                    @else
                    <div class="py-12 text-center">
                        <flux:icon.document-text class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Tidak ada tipe pengajuan</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            @if($search)
                                Tidak ada hasil untuk pencarian "{{ $search }}"
                            @else
                                Mulai dengan menambahkan tipe pengajuan pertama
                            @endif
                        </p>
                        @if(!$search)
                        <div class="mt-6">
                            <flux:button icon="plus" wire:navigate href="{{ route('admin.submission-type.create') }}">
                                Tambah Tipe
                            </flux:button>
                        </div>
                        @endif
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($deleteId)
    <flux:modal name="delete-{{ $deleteId }}" class="space-y-6">
        <div>
            <flux:heading size="lg">Hapus Tipe Pengajuan</flux:heading>
            <flux:subheading>
                Apakah Anda yakin ingin menghapus tipe pengajuan ini? Tindakan ini tidak dapat dibatalkan.
            </flux:subheading>
        </div>

        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
        </div>
    </flux:modal>
    @endif
</div>
