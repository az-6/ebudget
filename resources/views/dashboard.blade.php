<x-layouts.app :title="__('Dashboard')">
    @if(auth()->user()->hasRole('Super Admin'))
        @livewire('dashboard.super-admin')
    @elseif(auth()->user()->hasRole('Pimpinan'))
        @livewire('dashboard.pimpinan')
    @elseif(auth()->user()->hasRole('Ketua_Bidang'))
        @livewire('dashboard.ketua-bidang')
    @elseif(auth()->user()->hasRole('Admin_Majelis'))
        @livewire('dashboard.admin-majelis')
    @elseif(auth()->user()->hasRole('Anggota'))
        @livewire('dashboard.anggota')
    @else
        {{-- Default Dashboard untuk role yang tidak terdefinisi --}}
        <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-zinc-700">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Selamat Datang!</h1>
                <p class="text-gray-600 dark:text-gray-400">Anda belum memiliki role yang valid. Hubungi administrator.</p>
                @if(auth()->user()->role)
                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Role Anda: <strong>{{ auth()->user()->role->name }}</strong></p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Anda belum memiliki role.</p>
                @endif
            </div>
        </div>
    @endif
</x-layouts.app>
