<?php

use App\Models\MajelisMember;
use Livewire\Volt\Component;

new class extends Component
{
    public MajelisMember $member;
    public string $position = '';
    public string $joined_at = '';

    public function mount(int $id): void
    {
        $this->member = MajelisMember::with(['user', 'majelis'])->findOrFail($id);
        $this->position = $this->member->position;
        $this->joined_at = $this->member->joined_at->format('Y-m-d');
    }

    public function rules(): array
    {
        return [
            'position' => 'required|string|max:100',
            'joined_at' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'position.required' => 'Posisi wajib diisi.',
            'position.max' => 'Posisi maksimal 100 karakter.',
            'joined_at.required' => 'Tanggal bergabung wajib diisi.',
            'joined_at.date' => 'Tanggal bergabung tidak valid.',
        ];
    }

    public function update(): void
    {
        $validated = $this->validate();

        $this->member->update([
            'position' => $validated['position'],
            'joined_at' => $validated['joined_at'],
        ]);

        session()->flash('success', 'Data anggota majelis berhasil diperbarui!');
        
        $this->redirect('/admin/majelis-member', navigate: true);
    }
}; ?>

<div class="max-w-4xl mx-auto py-8 px-4 pb-12">
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Edit Anggota Majelis</h2>
            <p class="text-indigo-100 text-sm mt-1">Perbarui data keanggotaan majelis</p>
        </div>

        {{-- Member Info --}}
        <div class="p-6 bg-gray-50 dark:bg-zinc-900/50 border-b border-gray-200 dark:border-zinc-700">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-xl">
                        {{ $member->user->initials() }}
                    </span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ $member->user->name }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ '@' . $member->user->username }}
                        @if($member->user->role)
                            • {{ $member->user->role->name }}
                        @endif
                    </p>
                    <div class="mt-1 flex items-center gap-2">
                       
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            Anggota dari: <span class="font-semibold text-gray-900 dark:text-white">{{ $member->majelis->name }}</span>
                            @if($member->majelis->code)
                                <span class="text-xs font-mono text-gray-500">({{ $member->majelis->code }})</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form wire:submit="update" class="p-6 space-y-6 bg-white dark:bg-zinc-800 pb-8">
            {{-- Position Field --}}
            <div>
                <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Posisi <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="position"
                    wire:model="position"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('position') !border-red-500 @enderror"
                    placeholder="Contoh: Ketua, Anggota, Sekretaris"
                    autofocus
                >
                @error('position')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Posisi atau jabatan dalam majelis</p>
            </div>

            {{-- Joined At Field --}}
            <div>
                <label for="joined_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tanggal Bergabung <span class="text-red-500">*</span>
                </label>
                <input 
                    type="date" 
                    id="joined_at"
                    wire:model="joined_at"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('joined_at') !border-red-500 @enderror"
                >
                @error('joined_at')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Info Box --}}
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Informasi</h4>
                        <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                            Anda hanya dapat mengubah posisi dan tanggal bergabung. Untuk mengubah anggota atau majelis, silakan hapus data ini dan buat yang baru.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-zinc-700">
                <a 
                    href="/admin/majelis-member" 
                    wire:navigate
                    class="inline-block px-6 py-2.5 border-2 border-gray-400 rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 font-semibold hover:bg-gray-100 dark:hover:bg-zinc-700 transition-colors"
                >
                    Batal
                </a>
                <button 
                    type="submit"
                    class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 active:bg-indigo-800 transition-colors shadow-lg flex items-center gap-2"
                    style="background-color: #4f46e5; color: #ffffff;"
                >
                  
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
