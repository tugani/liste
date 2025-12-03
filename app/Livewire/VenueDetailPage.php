<?php

namespace App\Livewire;

use App\Models\Venue;
use App\Models\Review;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class VenueDetailPage extends Component
{
    use WithFileUploads;

    public $venue;
    
    // Filtreleme
    public $sortBy = 'newest';
    public $filterBy = '';

    // Modal
    public $showReviewModal = false;
    public $isEditMode = false;
    public $editingReviewId = null;
    public $isFavorited = false;

    // Form
    public $myContent = '';
    public $myPhotos = [];
    public $myDetailedRatings = [];
    public $calculatedRating = 0; // Otomatik hesaplanan

    public function mount($slug)
    {
        $this->venue = Venue::where('slug', $slug)
            ->with(['category', 'user'])
            ->firstOrFail();

        // Kriterleri Hazırla
        $this->resetForm();

        // Favori Durumu
        if (auth()->check()) {
            $this->isFavorited = auth()->user()->favorites()->where('venue_id', $this->venue->id)->exists();
        }
    }

    public function openModal()
    {
        // Kullanıcı daha önce yorum yapmış mı?
        $existingReview = Review::where('user_id', auth()->id())
                                ->where('venue_id', $this->venue->id)
                                ->first();

        if ($existingReview) {
            $this->isEditMode = true;
            $this->editingReviewId = $existingReview->id;
            $this->myContent = $existingReview->content;
            
            $ratings = $existingReview->detailed_ratings;
            if (is_array($ratings)) {
                foreach ($ratings as $r) {
                    $this->myDetailedRatings[$r['name']] = $r['score'];
                }
            }
            $this->calculateOverallRating();
        } else {
            $this->resetForm();
        }

        $this->showReviewModal = true;
    }

    public function updatedMyDetailedRatings()
    {
        $this->calculateOverallRating();
    }

    private function calculateOverallRating()
    {
        $total = 0;
        $count = 0;
        foreach ($this->myDetailedRatings as $score) {
            if ($score > 0) {
                $total += $score;
                $count++;
            }
        }
        $this->calculatedRating = $count > 0 ? round($total / $count) : 0;
    }

    public function submitReview()
    {
        $this->validate([
            'myContent' => 'required|string|min:10',
            'myPhotos.*' => 'image|max:2048',
            'calculatedRating' => 'min:1',
        ]);

        $photoPaths = [];
        // Eski resimleri koruma mantığı eklenebilir, şimdilik yenileri ekliyoruz
        foreach ($this->myPhotos as $photo) {
            $photoPaths[] = $photo->store('reviews', 'public');
        }

        $data = [
            'user_id' => auth()->id(),
            'venue_id' => $this->venue->id,
            'rating' => $this->calculatedRating,
            'content' => $this->myContent,
            'images' => !empty($photoPaths) ? $photoPaths : null, // Eski resimler silinmesin isteniyorsa buraya dikkat
            'detailed_ratings' => $this->formatDetailedRatings(),
        ];

        if ($this->isEditMode) {
            Review::where('id', $this->editingReviewId)->update($data);
        } else {
            Review::create($data);
        }

        $this->reset(['showReviewModal', 'myPhotos']);
        return redirect()->request()->header('Referer');
    }

    public function deleteReview($id)
    {
        $review = Review::where('id', $id)->where('user_id', auth()->id())->first();
        if ($review) $review->delete();
    }

    private function resetForm()
    {
        $this->isEditMode = false;
        $this->editingReviewId = null;
        $this->myContent = '';
        $this->myDetailedRatings = [];
        $this->calculatedRating = 0;

        if ($this->venue->category && $this->venue->category->criteria) {
            $criteria = $this->venue->category->criteria;
            if (is_string($criteria)) {
                $decoded = json_decode($criteria, true);
                $criteria = is_array($decoded) ? $decoded : explode(',', $criteria);
            }
            if (is_array($criteria)) {
                foreach ($criteria as $c) {
                    $this->myDetailedRatings[trim($c)] = 0;
                }
            }
        }
    }

    private function formatDetailedRatings()
    {
        $formatted = [];
        foreach ($this->myDetailedRatings as $name => $score) {
            if ($score > 0) $formatted[] = ['name' => $name, 'score' => (int)$score];
        }
        return $formatted;
    }

    public function toggleFavorite()
    {
        if (!auth()->check()) {
            $this->dispatch('open-auth-modal');
            return;
        }
        auth()->user()->favorites()->toggle($this->venue->id);
        $this->isFavorited = !$this->isFavorited;
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        $reviewsQuery = $this->venue->reviews()->with('user');

        if ($this->filterBy === 'photo') {
            $reviewsQuery->whereNotNull('images');
        } elseif ($this->filterBy === 'comment') {
            $reviewsQuery->whereNotNull('content')->where('content', '!=', '');
        }

        if ($this->sortBy === 'highest') {
            $reviewsQuery->orderBy('rating', 'desc');
        } elseif ($this->sortBy === 'lowest') {
            $reviewsQuery->orderBy('rating', 'asc');
        } else {
            $reviewsQuery->latest();
        }

        $reviews = $reviewsQuery->get();

        // İstatistikler (Eski kodunun aynısı)
        $avgRating = $this->venue->reviews->avg('rating') ?? 0;
        $criteriaStats = [];
        $totalReviewCount = $this->venue->reviews->count();
        if ($totalReviewCount > 0) {
            foreach ($this->venue->reviews as $review) {
                $ratings = $review->detailed_ratings; 
                if (is_array($ratings)) {
                    foreach ($ratings as $rating) {
                        $name = $rating['name'] ?? null;
                        $score = $rating['score'] ?? 0;
                        if ($name) {
                            if (!isset($criteriaStats[$name])) $criteriaStats[$name] = ['total' => 0, 'count' => 0];
                            $criteriaStats[$name]['total'] += $score;
                            $criteriaStats[$name]['count']++;
                        }
                    }
                }
            }
        }
        $finalCriteria = [];
        foreach ($criteriaStats as $name => $stat) {
            if ($stat['count'] > 0) $finalCriteria[$name] = number_format($stat['total'] / $stat['count'], 1);
        }

        return view('livewire.venue-detail-page', [
            'avgRating' => $avgRating,
            'reviewCount' => $totalReviewCount,
            'detailedStats' => $finalCriteria,
            'reviews' => $reviews,
        ]);
    }
}