<?php
use App\Livewire\HomePage;
use App\Livewire\ListingPage;
use App\Livewire\VenueDetailPage;
use App\Livewire\BusinessPage;
use App\Livewire\UserDashboard;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;



Route::get('/', HomePage::class)->name('home');
Route::get('/mekanlar', ListingPage::class)->name('venues.index');
Route::get('/mekan/{slug}', VenueDetailPage::class)->name('venues.show');
Route::get('/isletme', BusinessPage::class)->name('business.index');
Route::get('/dashboard', UserDashboard::class)->middleware('auth')->name('dashboard');



Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');