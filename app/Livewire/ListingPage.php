<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Venue;
use Livewire\Component;
use Livewire\Attributes\Url; // URL'de filtreleri tutmak için
use Livewire\WithPagination;

class ListingPage extends Component
{
    use WithPagination;

    // URL'de görünecek parametreler (Örn: ?q=kebap&cat=restoran)
    #[Url(as: 'q')] 
    public $search = '';

    #[Url(as: 'cat')]
    public $category_slug = '';

    #[Url]
    public $features = []; // Wifi, Otopark vb.

    public function render()
    {
        // 1. Sorguyu Hazırla
        $query = Venue::query()->with(['category', 'user']);

        // 2. Arama Filtresi
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        // 3. Kategori Filtresi
        if ($this->category_slug) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->category_slug);
            });
        }

        // 4. Özellik Filtresi (JSON içinde arama)
        if (!empty($this->features)) {
            foreach ($this->features as $feature) {
                // JSON içinde "Wifi" var mı diye bakar
                $query->whereJsonContains('amenities', $feature);
            }
        }

        // Verileri Çek
        $venues = $query->latest()->paginate(10);
        
        // Harita İçin Tüm Veriyi (Pagination olmadan) Hazırla
        // Sadece gerekli alanları çekiyoruz ki sistem yorulmasın
        $mapVenues = $query->get()->map(function ($venue) {
            return [
                'id' => $venue->id,
                'name' => $venue->name,
                'lat' => $venue->latitude,
                'lng' => $venue->longitude,
                'category' => $venue->category->name ?? '',
                'image' => $venue->images[0] ?? null, // İlk resmi al
            ];
        });

        // Haritaya veri gönder (Event fırlat)
        $this->dispatch('update-map', markers: $mapVenues);

        return view('livewire.listing-page', [
            'venues' => $venues,
            'categories' => Category::whereNull('parent_id')->get(),
        ]);
    }

    // Filtre değişince sayfalama başa dönsün
    public function updatedSearch() { $this->resetPage(); }
    public function updatedCategorySlug() { $this->resetPage(); }
}