<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => 'E-BudgetMu - PCM Sukajadi'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col antialiased">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
                <!-- Left panel: Welcome copy & CTA -->
                <div class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-es-lg rounded-ee-lg lg:rounded-ss-lg lg:rounded-ee-none flex flex-col justify-center">
                    <div class="mb-8 flex flex-col items-center lg:items-start text-center lg:text-start">
                        <x-app-logo-icon class="size-16 mb-4 object-contain shadow-md border border-zinc-100 dark:border-zinc-800" />
                        <h1 class="text-2xl font-bold text-emerald-700 dark:text-emerald-400">E-BudgetMu</h1>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1 font-semibold">Pimpinan Cabang Muhammadiyah Sukajadi</p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-3 leading-relaxed">
                            Sistem Informasi Pengelolaan Anggaran Pendapatan dan Belanja PCM Sukajadi Kota Bandung. Dirancang untuk transparansi, akuntabilitas, dan efisiensi pelaporan keuangan persyarikatan.
                        </p>
                    </div>

                    <div class="mt-2 flex flex-col gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full inline-flex justify-center items-center px-5 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors shadow-xs text-center">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full inline-flex justify-center items-center px-5 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors shadow-xs text-center">
                                Masuk / Log In
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-full inline-flex justify-center items-center px-5 py-2.5 text-sm font-semibold text-emerald-700 dark:text-emerald-400 border border-emerald-600/30 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 rounded-lg transition-colors text-center">
                                    Daftar Akun Baru
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Right panel: Building image -->
                <div class="relative lg:-ms-px -mb-px lg:mb-0 rounded-t-lg lg:rounded-t-none lg:rounded-e-lg! aspect-[335/376] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden bg-zinc-900">
                    <img src="{{ asset('assets/pcm_sukajadi.jpeg') }}" class="w-full h-full object-cover transition-opacity duration-700 opacity-90" alt="Gedung Dakwah Muhammadiyah Sukajadi">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-transparent flex flex-col justify-end p-8 text-white">
                        <h2 class="font-bold text-base leading-snug">Gedung Dakwah Muhammadiyah Sukajadi</h2>
                        <p class="text-xs text-zinc-300 mt-1">Pimpinan Cabang Muhammadiyah Sukajadi, Kota Bandung</p>
                    </div>
                    <div class="absolute inset-0 rounded-t-lg lg:rounded-t-none lg:rounded-e-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]"></div>
                </div>
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
        @fluxScripts
    </body>
</html>
