<div class="flex flex-col lg:flex-row h-[calc(100vh-80px)] overflow-hidden"> 
    <div class="w-full lg:w-7/12 h-full overflow-y-auto bg-white border-r border-gray-200">
        
        <div class="sticky top-0 z-20 bg-white border-b border-gray-100 p-4 shadow-sm">
            
            <div class="flex gap-2 overflow-x-auto pb-2 no-scrollbar">
                <div class="relative min-w-[200px]">
                    <input wire:model.live.debounce.300ms="search" 
                           type="text" placeholder="Mekan ara..." 
                           class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm font-bold focus:border-primary-500 focus:outline-none">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <button wire:click="$set('category_slug', '')" 
                        class="px-4 py-2 rounded-full text-xs font-bold border transition whitespace-nowrap
                        {{ $category_slug == '' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-600 border-gray-200 hover:border-primary-500' }}">
                    Tümü
                </button>

                @foreach($categories as $cat)
                    <button wire:click="$set('category_slug', '{{ $cat->slug }}')" 
                            class="px-4 py-2 rounded-full text-xs font-bold border transition whitespace-nowrap
                            {{ $category_slug == $cat->slug ? 'bg-primary-500 text-white border-primary-500' : 'bg-white text-gray-600 border-gray-200 hover:border-primary-500' }}">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            <div class="flex gap-2 mt-3 overflow-x-auto pb-1">
                @foreach(['Wifi', 'Otopark', 'Teras', 'Kredi Kartı', 'Evcil Hayvan'] as $feat)
                    <label class="cursor-pointer select-none">
                        <input type="checkbox" wire:model.live="features" value="{{ $feat }}" class="peer hidden">
                        <span class="px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-gray-200 text-gray-500 peer-checked:bg-primary-50 peer-checked:text-primary-600 peer-checked:border-primary-200 transition">
                            {{ $feat }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="p-4 space-y-4">
            <h2 class="text-lg font-heading font-bold text-gray-900 px-1">
                {{ $venues->total() }} Sonuç Bulundu
            </h2>

            @foreach($venues as $venue)
                <div class="flex flex-col sm:flex-row gap-4 p-4 border border-gray-100 rounded-xl hover:border-primary-500 transition duration-300 group bg-white">
                    <div class="w-full sm:w-48 h-32 flex-shrink-0 relative rounded-lg overflow-hidden bg-gray-100">
                        @if(!empty($venue->images))
                            <img src="{{ Storage::url($venue->images[0]) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <span class="absolute top-2 left-2 bg-white/90 backdrop-blur text-gray-900 text-[10px] font-bold px-2 py-1 rounded">
                            {{ $venue->category->name }}
                        </span>
                    </div>

                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start">
                                <h3 class="text-xl font-heading font-bold text-gray-900 group-hover:text-primary-500 transition">
                                    {{ $venue->name }}
                                </h3>
                                @php $avg = 4.5; // Şimdilik statik, sonra dinamik çekeceğiz @endphp
                                <div class="flex items-center gap-1 bg-green-50 text-green-700 px-2 py-1 rounded text-xs font-bold">
                                    <span>{{ $avg }}</span>
                                    <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                {{ $venue->description ?? 'Açıklama bulunmuyor.' }}
                            </p>
                            
                            <div class="mt-2 text-xs text-gray-400 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $venue->address ?? 'Adres girilmemiş' }}
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-2">
                             @if($venue->price_level)
                                <span class="text-xs text-gray-500 font-medium border border-gray-100 px-2 py-0.5 rounded">
                                    {{ str_repeat('$', $venue->price_level) }}
                                </span>
                             @endif
                             
                             @if($venue->amenities)
                                @foreach(array_slice($venue->amenities, 0, 2) as $am)
                                    <span class="text-[10px] uppercase font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">{{ $am }}</span>
                                @endforeach
                             @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div wire:loading class="w-full text-center py-4">
                <span class="text-primary-500 font-bold animate-pulse">Yükleniyor...</span>
            </div>
            
             <div class="pt-4">
                {{ $venues->links() }}
            </div>
        </div>
    </div>

    <div class="hidden lg:block w-5/12 h-full bg-gray-100 relative">
        <div id="venuesMap" class="w-full h-full z-10"></div>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        // 1. Haritayı Başlat (Bakü Merkez)
        var map = L.map('venuesMap').setView([40.4093, 49.8671], 12);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);

        var markers = [];

        // 2. Pinleri Güncelleyen Fonksiyon
        function updateMarkers(data) {
            // Önce eski pinleri temizle
            markers.forEach(m => map.removeLayer(m));
            markers = [];

            data.forEach(venue => {
                if(venue.lat && venue.lng) {
                    // Özel Pin İkonu (Opsiyonel, şimdilik standart)
                    var marker = L.marker([venue.lat, venue.lng])
                        .addTo(map)
                        .bindPopup(`
                            <div class="text-center">
                                <h3 class="font-bold text-gray-900">${venue.name}</h3>
                                <p class="text-xs text-gray-500">${venue.category}</p>
                            </div>
                        `);
                    markers.push(marker);
                }
            });
        }

        // 3. Livewire'dan Gelen Veriyi Dinle
        // Sayfa ilk açıldığında veya filtre değiştiğinde bu çalışır
        Livewire.on('update-map', ({ markers }) => {
            updateMarkers(markers);
        });
    });
</script>