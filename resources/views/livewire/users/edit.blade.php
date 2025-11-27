<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Component;

new class extends Component
{
    public User $user;
    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public ?int $role_id = null;
    public bool $is_active = true;

    public function mount(int $id): void
    {
        $this->user = User::findOrFail($id);
        $this->name = $this->user->name;
        $this->username = $this->user->username;
        $this->email = $this->user->email ?? '';
        $this->role_id = $this->user->role_id;
        $this->is_active = $this->user->is_active;
    }

    public function with(): array
    {
        return [
            'roles' => Role::all(),
        ];
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:users,username,' . $this->user->id,
            'email' => 'nullable|email|max:150|unique:users,email,' . $this->user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
        ];
    }

    public function update(): void
    {
        $validated = $this->validate();

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?: null,
            'role_id' => $validated['role_id'],
            'is_active' => $validated['is_active'],
        ];

        // Only update password if provided
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $this->user->update($data);

        session()->flash('success', 'User berhasil diperbarui!');
        
        $this->redirect('/admin/users', navigate: true);
    }
}; ?>

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">Edit User</h2>
            <p class="text-blue-100 text-sm mt-1">Perbarui informasi user</p>
        </div>

        {{-- Form --}}
        <form wire:submit="update" class="p-6 space-y-6 bg-white dark:bg-zinc-800">
            {{-- Name Field --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="name"
                    wire:model="name"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('name') !border-red-500 @enderror"
                    placeholder="Masukkan nama lengkap"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Username Field --}}
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Username <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="username"
                    wire:model="username"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('username') !border-red-500 @enderror"
                    placeholder="Masukkan username"
                >
                @error('username')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email Field --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Email <span class="text-gray-400 dark:text-gray-500 text-xs">(Opsional)</span>
                </label>
                <input 
                    type="email" 
                    id="email"
                    wire:model="email"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('email') !border-red-500 @enderror"
                    placeholder="Masukkan email"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role Field --}}
            <div>
                <label for="role_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Role <span class="text-red-500">*</span>
                </label>
                <select 
                    id="role_id"
                    wire:model="role_id"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('role_id') !border-red-500 @enderror"
                >
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Field --}}
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input 
                        type="checkbox" 
                        wire:model="is_active"
                        class="w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                    >
                    <div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">User Aktif</span>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Centang untuk mengaktifkan user ini</p>
                    </div>
                </label>
            </div>

            {{-- Password Fields --}}
            <div class="border-t border-gray-200 dark:border-zinc-700 pt-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ubah Password (Opsional)</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Kosongkan jika tidak ingin mengubah password</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Password Field --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Password Baru
                        </label>
                        <input 
                            type="password" 
                            id="password"
                            wire:model="password"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600 @error('password') !border-red-500 @enderror"
                            placeholder="Minimal 8 karakter"
                        >
                        @error('password')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password Field --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation"
                            wire:model="password_confirmation"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white dark:bg-zinc-700 text-gray-900 dark:text-white border-gray-300 dark:border-zinc-600"
                            placeholder="Ulangi password"
                        >
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-zinc-700">
                <a 
                    href="/admin/users" 
                    wire:navigate
                    class="inline-block px-6 py-2.5 border-2 border-gray-400 rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 font-semibold hover:bg-gray-100 dark:hover:bg-zinc-700 transition-colors"
                >
                    Batal
                </a>
                <button 
                    type="submit"
                    class="inline-block px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 active:bg-blue-800 transition-colors shadow-lg"
                    style="background-color: #2563eb; color: #ffffff;"
                >
                 Perbarui User
                </button>
            </div>
        </form>
    </div>
</div>
