<?php

use App\Models\Majelis;
use Livewire\Volt\Component;

new class extends Component
{
    public Majelis $majelis;
    public string $name = '';
    public string $code = '';
    public string $description = '';

    public function mount(int $id): void
    {
        $this->majelis = Majelis::findOrFail($id);
        $this->name = $this->majelis->name;
        $this->code = $this->majelis->code ?? '';
        $this->description = $this->majelis->description ?? '';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:50|unique:majelis,code,' . $this->majelis->id,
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

    public function update(): void
    {
        $validated = $this->validate();

        $this->majelis->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?: null,
            'description' => $validated['description'] ?: null,
        ]);

        session()->flash('success', 'Majelis berhasil diperbarui!');
        
        $this->redirect('/admin/majelis', navigate: true);
    }
}; ?>

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Edit Majelis</h2>
            <p class="text-purple-100 text-sm mt-1">Perbarui data majelis/lembaga</p>
        </div>

        {{-- Form --}}
        <form wire:submit="update" class="p-6 space-y-6 bg-white dark:bg-zinc-800">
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

            {{-- Info Box --}}
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm text-blue-800 dark:text-blue-200">
                        <p class="font-medium mb-1">Informasi Majelis</p>
                        <p>Saat ini majelis memiliki <strong>{{ $majelis->members_count ?? 0 }} anggota</strong>. Perubahan data majelis tidak akan mempengaruhi data anggota.</p>
                    </div>
                </div>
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
                Perbarui Majelis
                </button>
            </div>
        </form>
    </div>
</div>
