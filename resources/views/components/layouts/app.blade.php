<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mekan Rehberi' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans text-secondary antialiased">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-20 flex items-center justify-between">
            <a href="/" class="text-3xl font-heading font-bold text-gray-900 flex items-center gap-2">
                <span class="text-primary-500">●</span> Listee
            </a>

            <nav class="hidden md:flex items-center gap-8 font-medium text-gray-600">
                <a href="/" class="hover:text-primary-500 transition">Anasayfa</a>
                <a href="/mekanlar" class="hover:text-primary-500 transition">Keşfet</a>
                <a href="#" class="hover:text-primary-500 transition">Kategoriler</a>
            </nav>

            <div class="flex items-center gap-4" x-data> @auth
                    <a href="/dashboard" class="text-sm font-medium hover:text-primary-500 flex items-center gap-2">
                        @if(auth()->user()->avatar)
                            <img src="{{ Storage::url(auth()->user()->avatar) }}" class="w-8 h-8 rounded-full object-cover border border-gray-100">
                        @else
                            <div class="w-8 h-8 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center font-bold text-xs">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                        {{ auth()->user()->name }}
                    </a>
                @else
                    <button @click="$dispatch('open-auth-modal')" class="text-sm font-bold text-gray-900 hover:text-primary-500 transition">
                        Giriş Yap
                    </button>
                    
                    <button @click="$dispatch('open-auth-modal')" class="bg-primary-500 hover:bg-primary-600 text-white px-5 py-2.5 rounded-full font-bold text-sm transition shadow-lg shadow-primary-500/30">
                        Kayıt Ol
                    </button>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div>
                    <span class="text-2xl font-heading font-bold text-white">Listee.</span>
                    <p class="mt-4 text-gray-400 text-sm leading-relaxed">
                        Şehrin en iyi mekanlarını keşfedin, yorumlayın ve paylaşın.
                    </p>
                </div>
                </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Tüm hakları saklıdır.
            </div>
        </div>
    </footer>

    @livewireScripts
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @livewire('auth-modal') @livewireScripts
</body>
</html>