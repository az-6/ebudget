<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>

                @if(auth()->user()->hasRole('Super Admin'))
                    <flux:navlist.group :heading="__('Administration')" class="grid">
                        <flux:navlist.item icon="users" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')" wire:navigate>{{ __('Manajemen User') }}</flux:navlist.item>
                    </flux:navlist.group>
                @endif

                @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Admin_Majelis'))
                    <flux:navlist.group :heading="__('Data Master')" class="grid">
                        <flux:navlist.item icon="building-office-2" :href="route('admin.majelis.index')" :current="request()->routeIs('admin.majelis.*') && !request()->routeIs('admin.majelis-member.*')" wire:navigate>{{ __('Manajemen Majelis') }}</flux:navlist.item>
                        <flux:navlist.item icon="user-group" :href="route('admin.majelis-member.index')" :current="request()->routeIs('admin.majelis-member.*')" wire:navigate>{{ __('Anggota Majelis') }}</flux:navlist.item>
                    </flux:navlist.group>
                @endif

                @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Pimpinan'))
                    <flux:navlist.group :heading="__('Konfigurasi')" class="grid">
                        <flux:navlist.item icon="tag" :href="route('admin.submission-type.index')" :current="request()->routeIs('admin.submission-type.*')" wire:navigate>{{ __('Tipe Pengajuan') }}</flux:navlist.item>
                    </flux:navlist.group>
                @endif

                @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Pimpinan') || auth()->user()->hasRole('Ketua_Bidang') || auth()->user()->hasRole('Admin_Majelis'))
                    <flux:navlist.group :heading="__('Keuangan')" class="grid">
                        <flux:navlist.item icon="calendar" :href="route('workprogram.index')" :current="request()->routeIs('workprogram.*')" wire:navigate>{{ __('Program Kerja') }}</flux:navlist.item>
                        @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Pimpinan'))
                            <flux:navlist.item icon="clipboard-document-check" :href="route('submission.approval')" :current="request()->routeIs('submission.approval')" wire:navigate>{{ __('Persetujuan Dana') }}</flux:navlist.item>
                        @endif
                        <flux:navlist.item icon="currency-dollar" :href="route('submission.index')" :current="request()->routeIs('submission.*') && !request()->routeIs('submission.approval')" wire:navigate>{{ __('Pengajuan Dana') }}</flux:navlist.item>
                        <flux:navlist.item icon="document-text" :href="route('report.index')" :current="request()->routeIs('report.*')" wire:navigate>{{ __('Laporan Kegiatan') }}</flux:navlist.item>
                    </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist>

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
