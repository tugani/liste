<div class="bg-gray-50 min-h-screen pb-20">
    
    <div class="bg-white border-b border-gray-200 pt-10 pb-10">
        <div class="container mx-auto px-4 flex items-center gap-6">
            <div class="w-24 h-24 rounded-full bg-primary-50 border-4 border-white shadow-sm flex items-center justify-center overflow-hidden">
                @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-3xl font-bold text-primary-500">{{ substr(auth()->user()->name, 0, 1) }}</span>
                @endif
            </div>
            <div>
                <h1 class="text-3xl font-heading font-bold text-gray-900">Hoş geldin, {{ auth()->user()->name }} 👋</h1>
                <p class="text-gray-500 mt-1">Profilini yönet, değerlendirmelerini ve favorilerini kontrol et.</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden sticky top-24">
                    <nav class="flex flex-col p-2">
                        <button wire:click="setTab('profile')" 
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm transition {{ $activeTab === 'profile' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Profil Ayarları
                        </button>
                        
                        <button wire:click="setTab('reviews')" 
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm transition {{ $activeTab === 'reviews' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            Değerlendirmelerim
                        </button>

                        <button wire:click="setTab('favorites')" 
                                class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm transition {{ $activeTab === 'favorites' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Favorilerim
                        </button>

                        <div class="h-px bg-gray-100 my-2"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm text-red-500 hover:bg-red-50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Çıkış Yap
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <div class="lg:col-span-3">
                
                @if($activeTab === 'profile')
                <div class="bg-white border border-gray-200 rounded-2xl p-8 animate-fade-in-up">
                    <h2 class="text-xl font-heading font-bold text-gray-900 mb-6">Profil Bilgileri</h2>
                    
                    <form wire:submit.prevent="updateProfile" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ad Soyad</label>
                                <input type="text" wire:model="name" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none transition text-gray-900">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">E-posta</label>
                                <input type="email" wire:model="email" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none transition text-gray-900">
                                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Profil Fotoğrafı</label>
                            <div class="flex items-center gap-4">
                                <div class="relative w-16 h-16 rounded-full overflow-hidden border border-gray-200 bg-gray-50">
                                    @if($new_avatar)
                                        <img src="{{ $new_avatar->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($avatar)
                                        <img src="{{ Storage::url($avatar) }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <input type="file" wire:model="new_avatar" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100 transition">
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded-lg font-bold hover:bg-primary-500 transition">
                                Bilgileri Güncelle
                            </button>
                        </div>
                    </form>

                    <hr class="my-10 border-gray-100">

                    <h2 class="text-xl font-heading font-bold text-gray-900 mb-6">Şifre Değiştir</h2>
                    <form wire:submit.prevent="updatePassword" class="space-y-6 max-w-md">
                        @if (session()->has('password_success'))
                            <div class="bg-green-50 text-green-600 px-4 py-3 rounded-lg text-sm font-bold">
                                {{ session('password_success') }}
                            </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Mevcut Şifre</label>
                            <input type="password" wire:model="current_password" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 outline-none">
                            @error('current_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Yeni Şifre</label>
                            <input type="password" wire:model="new_password" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 outline-none">
                            @error('new_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Yeni Şifre (Tekrar)</label>
                            <input type="password" wire:model="new_password_confirmation" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary-500 outline-none">
                        </div>
                        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded-lg font-bold hover:bg-primary-500 transition">
                            Şifreyi Güncelle
                        </button>
                    </form>
                </div>
                @endif

                @if($activeTab === 'reviews')
                <div class="space-y-6 animate-fade-in-up">
                    <h2 class="text-2xl font-heading font-bold text-gray-900">Yaptığın Yorumlar ({{ $reviews->count() }})</h2>
                    
                    @forelse($reviews as $review)
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 relative group">
                            <button wire:click="deleteReview({{ $review->id }})" 
                                    wire:confirm="Bu yorumu silmek istediğine emin misin?"
                                    class="absolute top-4 right-4 text-gray-300 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>

                            <div class="flex items-center gap-3 mb-3">
                                <span class="bg-primary-50 text-primary-600 font-bold px-2 py-1 text-xs rounded">{{ $review->rating }}.0</span>
                                <a href="{{ route('venues.show', $review->venue->slug) }}" class="font-bold text-gray-900 hover:text-primary-500 transition">
                                    {{ $review->venue->name }}
                                </a>
                                <span class="text-gray-400 text-xs">&bull; {{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ $review->content }}
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-10 bg-white border border-dashed border-gray-200 rounded-2xl">
                            <p class="text-gray-500">Henüz hiç yorum yapmadın.</p>
                            <a href="/mekanlar" class="text-primary-500 font-bold hover:underline mt-2 inline-block">Hemen Keşfet</a>
                        </div>
                    @endforelse
                </div>
                @endif

@if($activeTab === 'favorites')
                <div class="space-y-6 animate-fade-in-up">
                    <h2 class="text-2xl font-heading font-bold text-gray-900">Favori Mekanların ({{ $favorites->count() }})</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($favorites as $venue) {{-- $fav yerine direkt $venue dedik --}}
                            
                            <div class="bg-white border border-gray-200 rounded-2xl p-4 flex gap-4 hover:border-primary-500 transition group relative">
                                
                                <button wire:click="removeFavorite({{ $venue->id }})" class="absolute top-2 right-2 bg-white/90 rounded-full p-1 text-gray-400 hover:text-red-500 transition z-10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>

                                <div class="w-24 h-24 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                    @if(!empty($venue->images))
                                        <img src="{{ Storage::url($venue->images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-gray-400 tracking-wider">
                                        {{ $venue->category->name ?? 'Kategori Yok' }}
                                    </span>
                                    
                                    <a href="{{ route('venues.show', $venue->slug) }}" class="block font-bold text-gray-900 text-lg hover:text-primary-500 transition leading-tight mb-1">
                                        {{ $venue->name }}
                                    </a>
                                    
                                    <div class="flex items-center gap-1 text-xs text-gray-500">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <p class="line-clamp-1">{{ $venue->address ?? 'Adres yok' }}</p>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <div class="col-span-2 text-center py-10 bg-white border border-dashed border-gray-200 rounded-2xl">
                                <p class="text-gray-500">Henüz favori mekanın yok.</p>
                                <a href="/mekanlar" class="text-primary-500 font-bold hover:underline mt-2 inline-block">Hemen Keşfet</a>
                            </div>
                        @endforelse
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>