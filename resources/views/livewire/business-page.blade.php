<div class="bg-white">
    
    <div class="relative bg-gray-900 text-white py-24 px-4 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center"></div>
        <div class="container mx-auto max-w-4xl text-center relative z-10">
            <span class="text-primary-500 font-bold tracking-widest uppercase mb-4 block">Listee for Business</span>
            <h1 class="text-4xl md:text-6xl font-heading font-bold mb-6 leading-tight">
                Mekanınızı Milyonlara <br> <span class="text-primary-500">Ücretsiz</span> Tanıtın
            </h1>
            <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
                Bakü'nün en büyük mekan rehberine katılın. Menülerinizi paylaşın, yorumları yanıtlayın ve rezervasyonları tek yerden yönetin.
            </p>
            
            <button x-data wire:click="$dispatch('open-auth-modal', { role: 'business' })" 
                    class="bg-primary-500 hover:bg-primary-600 text-white px-10 py-5 rounded-full font-bold text-lg transition shadow-lg shadow-primary-500/30">
                Hemen Başlayın
            </button>
        </div>
    </div>

    <div class="py-20 container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 border border-gray-100 rounded-3xl hover:border-primary-500 transition duration-300 group">
                <div class="w-14 h-14 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center mb-6 group-hover:bg-primary-500 group-hover:text-white transition">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Analiz & Raporlar</h3>
                <p class="text-gray-600">Profilinizi kaç kişi gezdi? Hangi yemekleriniz favorilendi? Detaylı analizlere ulaşın.</p>
            </div>
            <div class="p-8 border border-gray-100 rounded-3xl hover:border-primary-500 transition duration-300 group">
                <div class="w-14 h-14 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center mb-6 group-hover:bg-primary-500 group-hover:text-white transition">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Yorum Yönetimi</h3>
                <p class="text-gray-600">Müşterilerinizle etkileşimde kalın. Gelen yorumları yanıtlayın ve sadık müşteriler kazanın.</p>
            </div>
            <div class="p-8 border border-gray-100 rounded-3xl hover:border-primary-500 transition duration-300 group">
                <div class="w-14 h-14 rounded-full bg-primary-50 text-primary-500 flex items-center justify-center mb-6 group-hover:bg-primary-500 group-hover:text-white transition">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Doğrulanmış Rozet</h3>
                <p class="text-gray-600">İşletme hesabıyla profilinizi doğrulayın, kullanıcıların güvenini kazanın ve daha üst sıralarda çıkın.</p>
            </div>
        </div>
    </div>

</div>