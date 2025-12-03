<div class="bg-white pb-20 font-sans"> <div class="container mx-auto px-4 pt-8 pb-4">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-gray-900 mb-3 tracking-tight">
                    {{ $venue->name }}
                </h1>
                
                <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 text-gray-600 text-sm mb-4 leading-relaxed">
                    <div class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>{{ $venue->address ?? 'Adres Yok' }}</span>
                    </div>
                    <span class="hidden md:inline text-gray-300">&bull;</span>
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-900">{{ $venue->category->name }}</span>
                        <span class="text-gray-300">&bull;</span>
                        @if($venue->price_level)
                            <span>Ortalama Fiyat: <span class="font-bold text-gray-900">{{ str_repeat('$', $venue->price_level) }}</span></span>
                        @else
                            <span>Fiyat bilgisi yok</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 mb-6">
                    <div class="flex items-center gap-1 text-primary-500">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <span class="font-bold text-lg">{{ number_format($avgRating, 1) }}</span>
                    </div>
                    <span class="text-gray-400 text-sm">({{ $reviewCount }} değerlendirme)</span>
                </div>
            </div>

            <div>
                <button wire:click="toggleFavorite" 
                        class="w-12 h-12 flex items-center justify-center rounded-full transition duration-300 border 
                        {{ $isFavorited 
                            ? 'bg-primary-50 text-primary-500 border-primary-100 shadow-inner' 
                            : 'bg-gray-50 text-gray-400 hover:text-primary-500 hover:bg-primary-50 border-gray-100' 
                        }}">
                    
                    @if($isFavorited)
                        <svg class="w-6 h-6 fill-current animate-pulse-once" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-2 h-[400px] md:h-[500px] rounded-3xl overflow-hidden">
            <div class="md:col-span-2 md:row-span-2 relative group h-full">
                 @if(!empty($venue->images[0]))
                    <img src="{{ Storage::url($venue->images[0]) }}" class="w-full h-full object-cover cursor-pointer transition duration-700 group-hover:scale-105">
                 @else
                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold">Resim Yok</div>
                 @endif
            </div>
            <div class="relative group overflow-hidden h-full hidden md:block">
                 @if(!empty($venue->images[1])) <img src="{{ Storage::url($venue->images[1]) }}" class="w-full h-full object-cover cursor-pointer transition duration-700 group-hover:scale-105"> @else <div class="w-full h-full bg-gray-50"></div> @endif
            </div>
            <div class="relative group overflow-hidden h-full hidden md:block">
                 @if(!empty($venue->images[2])) <img src="{{ Storage::url($venue->images[2]) }}" class="w-full h-full object-cover cursor-pointer transition duration-700 group-hover:scale-105"> @else <div class="w-full h-full bg-gray-50"></div> @endif
            </div>
            <div class="relative group overflow-hidden h-full hidden md:block">
                 @if(!empty($venue->images[3])) <img src="{{ Storage::url($venue->images[3]) }}" class="w-full h-full object-cover cursor-pointer transition duration-700 group-hover:scale-105"> @else <div class="w-full h-full bg-gray-50"></div> @endif
            </div>
            <div class="relative group overflow-hidden h-full hidden md:block">
                 @if(!empty($venue->images[4]))
                    <img src="{{ Storage::url($venue->images[4]) }}" class="w-full h-full object-cover cursor-pointer transition duration-700 group-hover:scale-105">
                    @if(count($venue->images) > 5)
                        <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center text-white cursor-pointer hover:bg-black/60 transition">
                            <span class="font-heading font-bold text-xl">+{{ count($venue->images) - 5 }}</span>
                            <span class="text-sm font-medium">Fotoğraf</span>
                        </div>
                    @endif
                 @else <div class="w-full h-full bg-gray-50"></div> @endif
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 mb-8 border-b border-gray-100 sticky top-0 bg-white z-20">
        <div class="flex items-center gap-8 text-gray-600 font-bold text-sm overflow-x-auto no-scrollbar">
            <a href="#about" class="py-4 border-b-2 border-primary-500 text-gray-900 whitespace-nowrap">Hakkında</a>
            <a href="#" class="py-4 border-b-2 border-transparent hover:text-primary-500 whitespace-nowrap opacity-50 cursor-not-allowed">Menü (Yakında)</a>
            <a href="#reviews" class="py-4 border-b-2 border-transparent hover:text-primary-500 whitespace-nowrap">Değerlendirmeler</a>
        </div>
    </div>

    <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-12 relative">
        
        <div class="lg:col-span-2 space-y-12 pt-4">
            
            <section id="about" class="scroll-mt-24">
                <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6">Mekan Hakkında</h2>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line text-lg">
                    {{ $venue->description ?? 'Bu mekan için henüz detaylı bir açıklama girilmemiş.' }}
                </p>

                @if(!empty($venue->amenities))
                <div class="mt-8 pt-8 border-t border-gray-100">
                     <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">Sunulan Olanaklar</h3>
                     <div class="grid grid-cols-2 gap-4">
                        @foreach($venue->amenities as $amenity)
                            <div class="flex items-center gap-3 text-gray-700 font-medium">
                                <div class="w-8 h-8 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                {{ $amenity }}
                            </div>
                        @endforeach
                     </div>
                </div>
                @endif
            </section>

            <section id="reviews" class="scroll-mt-24 border-t border-gray-100 pt-12">
                 <div class="flex items-center justify-between mb-8">
                     <h2 class="text-2xl font-heading font-bold text-gray-900">Değerlendirmeler</h2>
                     @auth
                        <button wire:click="$set('showReviewModal', true)" class="bg-primary-500 text-white px-8 py-3 rounded-full font-bold hover:bg-primary-600 transition ">
                            Yorum Yap
                        </button>
                    @else
                    <button x-data wire:click="$dispatch('open-auth-modal')" class="text-primary-500 font-bold hover:underline">
                        Yorum yapmak için giriş yapın
                    </button>
                    @endauth
                 </div>

                 <div class="bg-white border border-gray-200 rounded-3xl p-6 md:p-10 mb-12 shadow-sm">
                    <div class="flex flex-col md:flex-row items-center gap-10">
                        <div class="relative w-32 h-32 flex-shrink-0">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle cx="64" cy="64" r="60" stroke="#f3f4f6" stroke-width="8" fill="transparent" />
                                @php
                                    $circumference = 377;
                                    $offset = $circumference - ($circumference * ($avgRating / 5)); 
                                @endphp
                                <circle cx="64" cy="64" r="60" stroke="#FF5A5F" stroke-width="8" fill="transparent"
                                        stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}" stroke-linecap="round" class="transition-all duration-1000 ease-out" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-900">
                                <span class="text-3xl font-heading font-black leading-none">{{ number_format($avgRating, 1) }}</span>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wide mt-1">5 Üzerinden</span>
                            </div>
                        </div>
                        <div class="flex-1 w-full space-y-4">
                            @forelse($detailedStats as $criteria => $score)
                                <div class="flex items-center gap-4">
                                    <span class="text-sm font-bold text-gray-700 w-24">{{ $criteria }}</span>
                                    <div class="flex-1 h-2.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary-500 rounded-full" style="width: {{ ($score / 5) * 100 }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-gray-900 w-8 text-right">{{ $score }}</span>
                                </div>
                            @empty
                                <div class="text-center text-gray-400 text-sm py-2">Detaylı puan verisi yok.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="mt-8 bg-gray-50 rounded-2xl p-6 border border-gray-100 flex items-start gap-4 md:p-5">
                        <div class="flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900 mb-1">Gerçek kullanıcılardan gerçek deneyimler</h4>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Puanlar ve yorumlar sadece Listee üzerinden rezervasyon yapan veya mekanı ziyaret eden onaylı kullanıcılar tarafından bırakılabilir.
                            </p>
                            <a href="#" class="text-xs font-bold text-primary-500 hover:underline mt-2 inline-block">
                                Puanları nasıl hesaplıyoruz?
                            </a>
                        </div>
                    </div>
                 </div>

                <div class="flex flex-wrap items-center gap-3 mb-8">
                     
                     <button class="flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-bold hover:bg-primary-500 transition duration-300 shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>
                        En Yeniler
                     </button>

                     <button class="flex items-center gap-2 px-5 py-2.5 rounded-lg border border-gray-200 text-gray-600 text-sm font-bold hover:border-gray-900 hover:text-gray-900 transition bg-white">
                        Sadece Yorumlu
                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                     </button>

                     <button class="flex items-center gap-2 px-5 py-2.5 rounded-lg border border-gray-200 text-gray-600 text-sm font-bold hover:border-gray-900 hover:text-gray-900 transition bg-white">
                        Puana Göre
                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                     </button>
                 </div>

                 <div class="space-y-0">
                    @forelse($venue->reviews as $review)
                        <div class="border-b border-gray-100 py-10 last:border-0">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-4">
                                    @if($review->user->avatar)
                                        <img src="{{ Storage::url($review->user->avatar) }}" class="w-12 h-12 rounded-full object-cover border border-gray-100">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center font-bold text-lg">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-base">{{ $review->user->name }}</h4>
                                        <span class="text-xs text-gray-400">{{ $review->created_at->translatedFormat('d F Y') }}</span>
                                    </div>
                                </div>
                                <div class="bg-gray-900 text-white px-3 py-1 rounded-lg font-bold text-sm">
                                    {{ $review->rating }}/5
                                </div>
                            </div>
                            <p class="text-gray-700 leading-relaxed text-[15px] mb-5">
                                {{ $review->content }}
                            </p>
                             @if(!empty($review->images))
                             <div class="flex gap-2 mb-5">
                                 @foreach($review->images as $rImage)
                                    <img src="{{ Storage::url($rImage) }}" class="w-24 h-24 object-cover rounded-lg border border-gray-100">
                                 @endforeach
                             </div>
                             @endif
                             <div class="flex items-center gap-6">
                                 <button class="flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13a1 1 0 011-1h1.5as1 1 0 011 1v5a1 1 0 01-1 1h-1.5a1 1 0 01-1-1v-5z"></path></svg>
                                     Bildir
                                 </button>
                             </div>
                        </div>
                    @empty
                        <p class="text-gray-500 py-4">Henüz yorum yok.</p>
                    @endforelse
                 </div>
            </section>
        </div>

        <div class="lg:col-span-1 relative">
            <div class="sticky top-24 z-10">
                <div class="bg-white border border-gray-200 rounded-3xl p-8">
                    <h3 class="font-heading font-bold text-gray-900 text-2xl mb-6">İletişim & Konum</h3>
                    <div class="bg-gray-100 rounded-2xl h-48 overflow-hidden relative mb-6 border border-gray-200">
                        <div id="venueDetailMap" class="w-full h-full z-10"></div>
                        @if(!$venue->latitude) <div class="absolute inset-0 flex items-center justify-center text-gray-500 font-bold text-sm">Harita bilgisi yok</div> @endif
                    </div>
                    <div class="space-y-5 mb-8">
                        <div class="flex items-start gap-4 text-gray-700">
                             <svg class="w-6 h-6 text-gray-400 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                             <span class="font-medium leading-tight">{{ $venue->address ?? 'Adres belirtilmemiş.' }}</span>
                        </div>
                        @if($venue->phone)
                        <a href="tel:{{ $venue->phone }}" class="flex items-center gap-4 text-gray-700 hover:text-primary-500 transition group">
                             <svg class="w-6 h-6 text-gray-400 group-hover:text-primary-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                             <span class="font-bold">{{ $venue->phone }}</span>
                        </a>
                        @endif
                    </div>
                    <button class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold text-lg hover:bg-primary-500 transition duration-300">Yol Tarifi Al</button>
                </div>
            </div>
        </div>
    </div>

    @if($showReviewModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="$set('showReviewModal', false)"></div>
        <div class="relative bg-white w-full max-w-2xl rounded-3xl shadow-2xl p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-heading font-bold text-gray-900">Deneyimini Paylaş</h3>
                <button wire:click="$set('showReviewModal', false)" class="text-gray-400 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form wire:submit.prevent="submitReview">
                <div class="mb-6 text-center">
                    <label class="block text-sm font-bold text-gray-500 uppercase tracking-widest mb-3">Genel Puanınız</label>
                    <div class="flex justify-center gap-2">
                        @for($i=1; $i<=5; $i++)
                            <button type="button" wire:click="$set('myRating', {{ $i }})" class="transition hover:scale-110">
                                <svg class="w-10 h-10 {{ $myRating >= $i ? 'text-yellow-400 fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            </button>
                        @endfor
                    </div>
                </div>
                @if(!empty($myDetailedRatings))
                <div class="bg-gray-50 p-6 rounded-2xl mb-6">
                    <h4 class="text-sm font-bold text-gray-900 mb-4">Detaylı Puanlama</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($myDetailedRatings as $criteria => $score)
                            <div>
                                <div class="flex justify-between text-xs font-bold text-gray-600 mb-1">
                                    <span>{{ $criteria }}</span>
                                    <span class="text-primary-500">{{ $myDetailedRatings[$criteria] }}/5</span>
                                </div>
                                <input type="range" min="1" max="5" step="1" wire:model.live="myDetailedRatings.{{ $criteria }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary-500">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Yorumunuz</label>
                    <textarea wire:model="myContent" rows="4" placeholder="Deneyimlerinizi detaylıca anlatın..." class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:border-primary-500 text-gray-900"></textarea>
                </div>
                <button type="submit" class="w-full bg-primary-500 text-white font-bold py-4 rounded-xl hover:bg-primary-600 transition shadow-lg shadow-primary-500/30">
                    <span wire:loading.remove>Yorumu Gönder</span><span wire:loading>Gönderiliyor...</span>
                </button>
            </form>
        </div>
    </div>
    @endif

    @if($venue->latitude && $venue->longitude)
    <script>
        document.addEventListener('livewire:initialized', () => {
            var map = L.map('venueDetailMap', { zoomControl: false }).setView([{{ $venue->latitude }}, {{ $venue->longitude }}], 16);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '' }).addTo(map);
            L.marker([{{ $venue->latitude }}, {{ $venue->longitude }}]).addTo(map);
        });
    </script>
    @endif

</div> 