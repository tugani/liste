<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Collection;
use Livewire\Component;
use Livewire\Attributes\Layout;

class HomePage extends Component
{
    #[Layout('components.layouts.app')] // Ana şablonu kullan
    public function render()
    {
        return view('livewire.home-page', [
            'categories' => Category::whereNull('parent_id')->take(6)->get(), // Ana kategoriler
            'collections' => Collection::where('is_active', true)->take(4)->get(), // Koleksiyonlar
        ]);
    }
}