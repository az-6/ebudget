<?php

use App\Models\MajelisMember;
use App\Models\User;
use App\Models\Majelis;
use Livewire\Volt\Component;

new class extends Component
{
    public ?int $user_id = null;
    public ?int $majelis_id = null;
    public string $position = '';
    public string $joined_at = '';

    public function mount(): void
    {
        // Set default joined_at to today
        $this->joined_at = now()->format('Y-m-d');
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'majelis_id' => 'required|exists:majelis,id',
            'position' => 'required|string|max:100',
            'joined_at' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Anggota wajib dipilih.',
            'user_id.exists' => 'Anggota tidak valid.',
            'majelis_id.required' => 'Majelis wajib dipilih.',
            'majelis_id.exists' => 'Majelis tidak valid.',
            'position.required' => 'Posisi wajib diisi.',
            'position.max' => 'Posisi maksimal 100 karakter.',
            'joined_at.required' => 'Tanggal bergabung wajib diisi.',
            'joined_at.date' => 'Tanggal bergabung tidak valid.',
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        // Check for duplicate user_id + majelis_id
        $exists = MajelisMember::where('user_id', $validated['user_id'])
            ->where('majelis_id', $validated['majelis_id'])
            ->exists();

        if ($exists) {
            $this->addError('user_id', 'Anggota sudah terdaftar di majelis ini.');
            return;
        }

        MajelisMember::create([
            'user_id' => $validated['user_id'],
            'majelis_id' => $validated['majelis_id'],
            'position' => $validated['position'],
            'joined_at' => $validated['joined_at'],
        ]);

        session()->flash('success', 'Anggota majelis berhasil ditambahkan!');
        
        $this->redirect('/admin/majelis-member', navigate: true);
    }

    public function with(): array
    {
        return [
            'users' => User::where('is_active', true)->orderBy('name')->get(),
            'majelisList' => Majelis::orderBy('name')->get(),
        ];
    }
}; ?>

<div class="max-w-4xl mx-auto py-8 px-4 pb-12">
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Tambah Anggota Majelis</h2>
            <p class="text-indigo-100 text-sm mt-1">Tambahkan anggota baru ke majelis/lembaga</p>
        </div>

        {{-- Form --}}
        <form wire:submit="save" class="p-6 space-y-6 bg-white dark:bg-zinc-800 pb-8">
            {{-- User Selection --}}
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Anggota <span class="text-red-500">*</span>
                </label>
                <select 
                    id="user_id"
                    wire:model="user_id"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('user_id') !border-red-500 @enderror"
                >
                    <option value="">Pilih Anggota</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ '@' . $user->username }})
                            @if($user->role)
                                - {{ $user->role->name }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pilih user yang akan ditambahkan sebagai anggota</p>
            </div>

            {{-- Majelis Selection --}}
            <div>
                <label for="majelis_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Majelis <span class="text-red-500">*</span>
                </label>
                <select 
                    id="majelis_id"
                    wire:model="majelis_id"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('majelis_id') !border-red-500 @enderror"
                >
                    <option value="">Pilih Majelis</option>
                    @foreach($majelisList as $majelis)
                        <option value="{{ $majelis->id }}">
                            {{ $majelis->name }}
                            @if($majelis->code)
                                ({{ $majelis->code }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('majelis_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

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
                
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
