<div>
    @if($isOpen)
    <div class="fixed inset-0 z-[999] flex items-center justify-center px-4">
        
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="close"></div>

        <div class="relative bg-white w-full max-w-md rounded-xl shadow-2xl p-6 md:p-8 animate-fade-in-up">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-heading font-bold text-gray-800">
                    @if($isLoginMode)
                        Giriş Yap
                    @else
                        {{ $registerRole === 'business' ? 'İşletme Hesabı Oluştur' : 'Kaydol' }}
                    @endif
                </h2>
                <button wire:click="close" class="text-gray-400 hover:text-gray-900 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form wire:submit.prevent="submit" class="space-y-4">
                
                @if(!$isLoginMode)
                <div>
                    <input type="text" wire:model="name" placeholder="Ad Soyad" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none transition text-gray-900 placeholder-gray-400">
                    @error('name') <span class="text-red-500 text-xs font-bold mt-1">{{ $message }}</span> @enderror
                </div>
                @endif

                <div>
                    <input type="email" wire:model="email" placeholder="E-posta" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none transition text-gray-900 placeholder-gray-400">
                    @error('email') <span class="text-red-500 text-xs font-bold mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <input type="password" wire:model="password" placeholder="Şifre" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none transition text-gray-900 placeholder-gray-400">
                    @error('password') <span class="text-red-500 text-xs font-bold mt-1">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white font-bold py-3 rounded-lg transition shadow-lg shadow-primary-500/20">
                    <span wire:loading.remove>{{ $isLoginMode ? 'Giriş Yap' : 'Hesap Oluştur' }}</span>
                    <span wire:loading>İşleniyor...</span>
                </button>
            </form>

            <div class="flex items-center gap-4 my-6">
                <div class="h-px bg-gray-200 flex-1"></div>
                <span class="text-gray-400 text-sm font-medium">ya da</span>
                <div class="h-px bg-gray-200 flex-1"></div>
            </div>

            <button class="w-full border border-gray-300 bg-white text-gray-700 font-medium py-3 rounded-lg hover:bg-gray-50 transition flex items-center justify-center gap-3">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">
                Google ile devam et
            </button>

            <div class="mt-8 text-center text-sm text-gray-500">
                @if($isLoginMode)
                    Hesabın yok mu? 
                    <button wire:click="toggleMode" class="text-primary-500 font-bold hover:underline">Kaydol</button>
                @else
                    Zaten hesabın var mı? 
                    <button wire:click="toggleMode" class="text-primary-500 font-bold hover:underline">Giriş Yap</button>
                @endif
            </div>

        </div>
    </div>
    @endif
</div>