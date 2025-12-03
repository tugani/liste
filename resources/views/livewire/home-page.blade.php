<div class="bg-white">

    <section class="relative bg-primary-50 py-24 px-4 border-b border-gray-100">
        <div class="container mx-auto max-w-5xl text-center">
            
            <h1 class="text-4xl md:text-6xl font-heading font-bold text-gray-900 mb-6 tracking-tight leading-tight">
                Şehrin Nabzını Tut,<br>
                <span class="text-primary-500">En İyileri</span> Keşfet.
            </h1>
            <p class="text-gray-500 text-lg mb-12 max-w-2xl mx-auto font-sans leading-relaxed">
                Azerbaycan'ın en güncel rehberi. Restoranlar, oteller ve etkinlikler hakkında gerçek deneyimler.
            </p>

            <div class="bg-white p-3 border border-gray-200 flex flex-col md:flex-row items-center gap-0 max-w-4xl mx-auto shadow-sm">
                
                <div class="flex-1 w-full px-4 py-3 border-b md:border-b-0 md:border-r border-gray-100 flex items-center gap-4">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <div class="text-left w-full">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Ne Arıyorsun?</label>
                        <input type="text" placeholder="Kebap, Sushi, Otel..." 
                               class="w-full text-gray-900 font-bold outline-none placeholder-gray-300 text-base bg-transparent">
                    </div>
                </div>

                <div class="flex-1 w-full px-4 py-3 flex items-center gap-4">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <div class="text-left w-full">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nerede?</label>
                        <input type="text" placeholder="Tüm Şehir..." 
                               class="w-full text-gray-900 font-bold outline-none placeholder-gray-300 text-base bg-transparent">
                    </div>
                </div>

                <button class="w-full md:w-auto bg-primary-500 hover:bg-primary-600 text-white px-10 py-5 font-bold text-lg transition duration-200">
                    Ara
                </button>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3 text-sm text-gray-500">
                <span class="font-bold text-gray-900">Popüler:</span>
                <a href="#" class="hover:text-primary-500 transition border-b border-transparent hover:border-primary-500">Şah Plov</a>
                <span class="text-gray-300">•</span>
                <a href="#" class="hover:text-primary-500 transition border-b border-transparent hover:border-primary-500">Kahvaltı</a>
                <span class="text-gray-300">•</span>
                <a href="#" class="hover:text-primary-500 transition border-b border-transparent hover:border-primary-500">Teras</a>
            </div>
        </div>
    </section>

    <section class="py-20 container mx-auto px-4">
        <div class="flex justify-between items-end mb-10">
            <div>
                <span class="text-primary-500 font-bold tracking-widest uppercase text-xs mb-2 block">Keşfet</span>
                <h2 class="text-2xl md:text-4xl font-heading font-bold text-gray-900">Kategoriler</h2>
            </div>
            <a href="#" class="text-sm font-bold text-gray-500 hover:text-primary-500 transition border-b border-gray-200 pb-1 hover:border-primary-500">Tümünü Gör</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
                <a href="#" class="group block h-full">
                    <div class="border border-gray-100 bg-white p-8 h-full flex flex-col items-center justify-center text-center hover:border-primary-500 hover:bg-primary-50/10 transition duration-300 cursor-pointer relative overflow-hidden">
                        <div class="w-16 h-16 mb-6 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center group-hover:bg-primary-500 group-hover:text-white transition duration-300">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </div>
                        <span class="font-bold text-lg text-gray-900 group-hover:text-primary-500 transition">{{ $category->name }}</span>
                        <span class="text-xs font-medium text-gray-400 mt-2 bg-gray-50 px-2 py-1 rounded">{{ rand(10, 150) }} Mekan</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="py-24 bg-gray-50 border-y border-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">Gerçek Deneyimler</h2>
                <p class="text-gray-500 max-w-xl mx-auto">Sadece onaylı kullanıcıların yorumlarını yayınlıyoruz. Şeffaf ve güvenilir.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach(\App\Models\Review::with(['user', 'venue'])->latest()->take(3)->get() as $review)
                    <div class="relative bg-white p-8 rounded-none border border-gray-200 hover:border-primary-500 transition duration-300 group">
                        <div class="absolute top-6 right-8 text-gray-100 group-hover:text-primary-50 transition duration-300">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"></path></svg>
                        </div>

                        <div class="flex items-center gap-1 text-yellow-400 mb-6">
                            @for($i=0; $i<$review->rating; $i++)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>

                        <p class="text-gray-600 italic leading-relaxed mb-6 relative z-10 font-medium">
                            "{{ Str::limit($review->content, 120) }}"
                        </p>

                        <div class="flex items-center gap-4 border-t border-gray-100 pt-6">
                            @if($review->user->avatar)
                                <img src="{{ Storage::url($review->user->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-lg">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                            @endif
                            
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $review->user->name }}</h4>
                                <a href="#" class="text-xs font-bold text-primary-500 uppercase hover:underline">{{ $review->venue->name }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-12 container mx-auto px-4">
        <div class="bg-primary-50 w-full p-8 md:p-16 flex flex-col md:flex-row items-center justify-between relative overflow-hidden border border-primary-100">
            
            <div class="relative z-10 max-w-xl">
                <div class="inline-block bg-primary-500 text-white px-3 py-1 text-xs font-bold tracking-wide uppercase mb-4">
                    Özel Fırsat
                </div>
                <h2 class="text-4xl md:text-5xl font-heading font-black text-gray-900 mb-6 leading-none">
                    Üyelere Özel <br> Ayrıcalıklar
                </h2>
                <p class="text-lg text-gray-600 font-medium mb-8">
                    Listee'ye ücretsiz üye ol, Bakü'nün en seçkin mekanlarında geçerli indirimleri anında yakala.
                </p>
                <button x-data wire:click="$dispatch('open-auth-modal')" class="inline-block bg-gray-900 text-white px-8 py-4 font-bold hover:bg-primary-500 transition duration-300">
                    Hemen Üye Ol
                </button>
            </div>

            <div class="absolute right-0 top-0 bottom-0 w-1/2 opacity-5 bg-[radial-gradient(#FF5A5F_1px,transparent_1px)] [background-size:16px_16px]"></div>
            
            <div class="relative z-10 mt-10 md:mt-0 hidden md:block">
                 <div class="w-64 h-96 bg-gray-900 rounded-3xl border-8 border-gray-900 shadow-2xl rotate-[-6deg] hover:rotate-0 transition duration-500 flex items-center justify-center overflow-hidden">
                    <span class="text-primary-500 font-bold text-2xl">Listee App</span>
                 </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900 mb-8">Haftanın Seçkileri</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                @if($collections->first())
                <div class="relative h-[400px] bg-gray-100 group overflow-hidden cursor-pointer border border-gray-200">
                    <img src="{{ $collections->first()->image ? Storage::url($collections->first()->image) : '' }}" 
                         class="w-full h-full object-cover transition duration-700 group-hover:scale-105 filter grayscale group-hover:grayscale-0">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition duration-500"></div>
                    <div class="absolute bottom-8 left-8">
                        <span class="bg-white text-gray-900 px-3 py-1 text-xs font-bold uppercase mb-2 inline-block">Editörün Seçimi</span>
                        <h3 class="text-3xl font-bold text-white">{{ $collections->first()->title }}</h3>
                        <p class="text-white/80 mt-2">{{ $collections->first()->venues_count ?? 0 }} Mekan</p>
                    </div>
                </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    @foreach($collections->skip(1) as $collection)
                        <div class="relative h-[190px] bg-gray-100 group overflow-hidden cursor-pointer border border-gray-200">
                            <img src="{{ $collection->image ? Storage::url($collection->image) : '' }}" 
                                 class="w-full h-full object-cover transition duration-700 group-hover:scale-105 filter grayscale group-hover:grayscale-0">
                            <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition duration-500"></div>
                            <div class="absolute bottom-4 left-4">
                                <h3 class="text-lg font-bold text-white leading-tight">{{ $collection->title }}</h3>
                                <p class="text-white/80 text-xs mt-1">{{ $collection->venues_count ?? 0 }} Mekan</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-900 text-white border-t border-gray-800">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="flex-1">
                <span class="text-primary-500 font-bold tracking-widest uppercase text-sm">Listee for Business</span>
                <h2 class="text-4xl md:text-5xl font-heading font-bold mt-4 mb-6">Mekan Sahibi misiniz?</h2>
                <p class="text-gray-400 text-lg mb-8 max-w-lg font-sans">
                    İşletmenizi Listee'ye ekleyin, milyonlarca kullanıcıya ulaşın. Rezervasyonları yönetin, yorumları yanıtlayın.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/isletme" class="bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 font-bold text-center transition duration-300">
                        Ücretsiz İlan Ver
                    </a>

                    <button x-data wire:click="$dispatch('open-auth-modal', { role: 'business' })" class="border border-gray-700 hover:border-primary-500 hover:text-primary-500 text-gray-300 px-8 py-4 font-bold text-center transition duration-300">
                        Hemen Kaydol
                    </button>
                </div>
            </div>
            
            <div class="flex-1 grid grid-cols-2 gap-4">
                <div class="bg-gray-800 p-6 border-l-4 border-primary-500 hover:bg-gray-700 transition duration-300">
                    <span class="block text-4xl font-bold text-white mb-1">5M+</span>
                    <span class="text-sm text-gray-400">Aylık Ziyaretçi</span>
                </div>
                <div class="bg-gray-800 p-6 border-l-4 border-primary-500 hover:bg-gray-700 transition duration-300">
                    <span class="block text-4xl font-bold text-white mb-1">120k</span>
                    <span class="text-sm text-gray-400">Aktif İşletme</span>
                </div>
            </div>
        </div>
    </section>

<section class="py-16 bg-primary-50 border-t border-gray-100">
        <div class="container mx-auto px-4">
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-12 pb-12 border-b border-primary-100">
                <div class="max-w-lg">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Gelişmelerden Haberdar Olun</h3>
                    <p class="text-gray-600">Her hafta en yeni mekanlar ve özel indirimler mail kutunuzda.</p>
                </div>
                <div class="w-full md:w-auto flex-1 max-w-md">
                    <div class="flex">
                        <input type="email" placeholder="E-posta adresiniz" class="w-full px-4 py-3 bg-white border border-primary-100 outline-none focus:border-primary-500 text-gray-900">
                        <button class="bg-gray-900 text-white px-6 py-3 font-bold whitespace-nowrap hover:bg-primary-500 transition duration-300">
                            Abone Ol
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-sm">
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 uppercase text-[10px] tracking-widest">Popüler Bölgeler</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="#" class="hover:text-primary-500 transition">İçeri Şehir</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Nizami Caddesi</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Ganjlik Mall</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Deniz Kenarı (Bulvar)</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Yasamal</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 uppercase text-[10px] tracking-widest">Mutfaklar</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="#" class="hover:text-primary-500 transition">Azerbaycan Mutfağı</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Türk Kebapları</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">İtalyan Pizza</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Uzak Doğu & Sushi</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Gürcü Hinkali</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 uppercase text-[10px] tracking-widest">Trendler</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="#" class="hover:text-primary-500 transition">Yeni Açılanlar</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Canlı Müzik</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Kahvaltı Mekanları</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Romantik Akşam</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 uppercase text-[10px] tracking-widest">Listee Hakkında</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="#" class="hover:text-primary-500 transition">Hakkımızda</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Kariyer</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">İletişim</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition">Gizlilik Politikası</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</div>