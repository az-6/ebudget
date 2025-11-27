<?php

use App\Models\Majelis;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $code = '';
    public string $description = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50|unique:majelis,code',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama majelis wajib diisi.',
            'name.max' => 'Nama majelis maksimal 150 karakter.',
            'code.max' => 'Kode maksimal 50 karakter.',
            'code.unique' => 'Kode sudah digunakan.',
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        Majelis::create([
            'name' => $validated['name'],
            'code' => $validated['code'] ?: null,
            'description' => $validated['description'] ?: null,
        ]);

        session()->flash('success', 'Majelis berhasil dibuat!');
        
        $this->redirect('/admin/majelis', navigate: true);
    }
}; ?>

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Tambah Majelis Baru</h2>
            <p class="text-purple-100 text-sm mt-1">Tambahkan data majelis/lembaga baru</p>
        </div>

        {{-- Form --}}
        <form wire:submit="save" class="p-6 space-y-6 bg-white dark:bg-zinc-800">
            {{-- Name Field --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nama Majelis <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="name"
                    wire:model="name"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('name') !border-red-500 @enderror"
                    placeholder="Contoh: Bidang Pendidikan"
                    autofocus
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Code Field --}}
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Kode <span class="text-gray-400 dark:text-gray-500 text-xs">(Opsional)</span>
                </label>
                <input 
                    type="text" 
                    id="code"
                    wire:model="code"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('code') !border-red-500 @enderror font-mono"
                    placeholder="Contoh: BID-DIKBUD"
                >
                @error('code')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kode unik untuk identifikasi majelis</p>
            </div>

            {{-- Description Field --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Deskripsi <span class="text-gray-400 dark:text-gray-500 text-xs">(Opsional)</span>
                </label>
                <textarea 
                    id="description"
                    wire:model="description"
                    rows="4"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600"
                    placeholder="Jelaskan tentang majelis ini..."
                ></textarea>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Deskripsi singkat tentang tugas dan fungsi majelis</p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-zinc-700">
                <a 
                    href="/admin/majelis" 
                    wire:navigate
                    class="inline-block px-6 py-2.5 border-2 border-gray-400 rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 font-semibold hover:bg-gray-100 dark:hover:bg-zinc-700 transition-colors"
                >
                    Batal
                </a>
                <button 
                    type="submit"
                    class="inline-block px-6 py-2.5 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 active:bg-purple-800 transition-colors shadow-lg"
                    style="background-color: #9333ea; color: #ffffff;"
                >
                    Simpan Majelis
                </button>
            </div>
        </form>
    </div>
</div>
