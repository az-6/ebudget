@props([
    'title' => 'Budget-Mu'
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="antialiased text-black bg-gray-50 h-full">

    <div class="min-h-screen relative flex items-center justify-center md:justify-end overflow-hidden">
        
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=2072&auto=format&fit=crop" 
                alt="Background" 
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/40 via-gray-900/60 to-gray-900/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative z-10 w-full sm:max-w-md m-4 md:mr-24 lg:mr-32 animate-fade-in-up">
            
            <div class="bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] border border-gray-200 sm:rounded-2xl overflow-hidden ring-1 ring-black/5">
                
                <div class="h-2 bg-gradient-to-r from-emerald-500 to-green-600"></div>

                <div class="pt-8 pb-6 px-8 text-center bg-gradient-to-b from-white to-gray-50/50">
                    <div class="flex justify-center mb-4">
                        <div class="bg-emerald-50 rounded-2xl p-3 shadow-sm ring-1 ring-emerald-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold tracking-tight text-black">
                        Budget-<span class="text-emerald-600">Mu</span>
                    </h2>
                    
                    <p class="text-sm text-black mt-1 font-medium">
                        {{ $title }}
                    </p>
                </div>

                <div class="relative">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-gray-100"></div>
                    </div>
                </div>

                <div class="p-8 pt-6">
                    {{ $slot }}
                </div>

                <div class="bg-gray-50 border-t border-gray-100 p-6">
                    <div class="flex flex-col items-center space-y-3 text-center">
                        
                        <div class="space-y-1">
                            <p class="text-xs font-bold text-black uppercase tracking-wider">
                                PCM Muhammadiyah Sukajadi
                            </p>
                            <div class="flex items-start justify-center text-[11px] text-black leading-tight gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mt-0.5 text-black shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Jl. Sukajadi No.1, Sukabungah, Kec. Sukajadi, Kota Bandung<br>Jawa Barat 40162 Indonesia</span>
                            </div>
                        </div>

                        <div class="text-[10px] text-black border-t border-gray-200/60 w-full pt-3">
                            &copy; {{ date('Y') }} — Developed by <span class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors cursor-default">Team</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="absolute -bottom-4 left-4 right-4 h-4 bg-black/20 blur-xl rounded-[100%] z-[-1]"></div>
        </div>
    </div>
</body>
</html>
