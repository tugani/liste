<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads; // Avatar yüklemek için
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use App\Models\Review;
use App\Models\Favorite;

class UserDashboard extends Component
{
    use WithFileUploads;

    public $activeTab = 'profile'; // Varsayılan sekme

    // Profil Formu
    public $name;
    public $email;
    public $avatar;
    public $new_avatar;

    // Şifre Formu
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->avatar = $user->avatar;
    }

    // Sekme Değiştirme
    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    // Profil Güncelleme
    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'new_avatar' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->new_avatar) {
            // Eski avatarı sil (opsiyonel)
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $this->new_avatar->store('avatars', 'public');
        }

        $user->save();
        
        // Sayfayı yenile ve mesaj ver (Basitçe)
        return redirect()->route('dashboard');
    }

    // Şifre Güncelleme
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();
        $user->password = Hash::make($this->new_password);
        $user->save();

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('password_success', 'Şifreniz başarıyla güncellendi.');
    }

    // Yorum Silme
    public function deleteReview($id)
    {
        $review = Review::where('id', $id)->where('user_id', auth()->id())->first();
        if ($review) {
            $review->delete();
        }
    }

    // Favori Silme
    public function removeFavorite($venueId)
    {
        Favorite::where('venue_id', $venueId)->where('user_id', auth()->id())->delete();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.user-dashboard', [
            'reviews' => auth()->user()->reviews()->with('venue')->latest()->get(),
            'favorites' => auth()->user()->favorites()->get(),
        ]);
    }
}